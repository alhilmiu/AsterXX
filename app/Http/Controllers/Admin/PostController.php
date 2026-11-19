<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\User;
use App\Models\Media;
use App\Enums\ContentStatus;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view posts'), 403);

        $query = Post::with(['category', 'author', 'featuredMedia', 'tags']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%")
                  ->orWhere('excerpt', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('author_id')) {
            $query->where('author_id', $request->author_id);
        }

        $posts = $query->latest('published_at')->latest('id')->paginate(15)->withQueryString();
        $categories = BlogCategory::withCount('posts')->orderBy('name')->get();
        $tags = BlogTag::withCount('posts')->orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        $statuses = ContentStatus::cases();

        return view('admin.posts.index', compact('posts', 'categories', 'tags', 'authors', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create posts'), 403);

        $categories = BlogCategory::orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::where('is_active', true)->orderBy('name')->get();
        $statuses = ContentStatus::cases();

        return view('admin.posts.create', compact('categories', 'tags', 'authors', 'statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create posts'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'title'           => 'required|string|max:220',
            'slug'            => 'required|string|max:240|unique:posts,slug',
            'category_id'     => 'nullable|exists:blog_categories,id',
            'author_id'       => 'nullable|exists:users,id',
            'excerpt'         => 'nullable|string|max:1000',
            'body'            => 'required|string',
            'status'          => 'required|in:draft,published',
            'published_at'    => 'nullable|date',
            'seo_title'       => 'nullable|string|max:190',
            'seo_description' => 'nullable|string|max:320',
            'canonical_url'   => 'nullable|url|max:500',
            'featured_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'tag_ids'         => 'nullable|array',
            'tag_ids.*'       => 'exists:blog_tags,id',
            'new_tags'        => 'nullable|string',
        ]);

        $featuredMediaId = null;
        if ($request->hasFile('featured_file')) {
            $media = Media::uploadFile($request->file('featured_file'), 'posts', 'post_featured', $validated['title']);
            $featuredMediaId = $media->id;
        }

        $status = $validated['status'];
        if ($status === 'published' && !$request->user()->can('publish posts')) {
            $status = 'draft';
        }

        $publishedAt = $validated['published_at'] ?? ($status === 'published' ? now() : null);

        $post = Post::create([
            'title'             => $validated['title'],
            'slug'              => $validated['slug'],
            'category_id'       => $validated['category_id'] ?? null,
            'author_id'         => $validated['author_id'] ?? Auth::id(),
            'featured_media_id' => $featuredMediaId,
            'excerpt'           => $validated['excerpt'] ?? null,
            'body'              => $validated['body'],
            'status'            => $status,
            'published_at'      => $publishedAt,
            'seo_title'         => $validated['seo_title'] ?? null,
            'seo_description'   => $validated['seo_description'] ?? null,
            'canonical_url'     => $validated['canonical_url'] ?? null,
        ]);

        $this->syncPostTags($post, $request->input('tag_ids', []), $request->input('new_tags'));

        ActivityLogger::log('post.created', "Artikel blog '{$post->title}' dibuat", $post, null, $post->toArray());

        return redirect()->route('admin.posts.index')->with('success', "Artikel '{$post->title}' berhasil disimpan.");
    }

    public function show(Request $request, Post $post)
    {
        return redirect()->route('admin.posts.edit', $post);
    }

    public function edit(Request $request, Post $post)
    {
        abort_unless($request->user()->can('edit posts'), 403);

        $post->load(['category', 'author', 'featuredMedia', 'tags']);
        $categories = BlogCategory::orderBy('name')->get();
        $tags = BlogTag::orderBy('name')->get();
        $authors = User::orderBy('name')->get();
        $statuses = ContentStatus::cases();

        return view('admin.posts.edit', compact('post', 'categories', 'tags', 'authors', 'statuses'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless($request->user()->can('edit posts'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'title'           => 'required|string|max:220',
            'slug'            => ['required', 'string', 'max:240', Rule::unique('posts', 'slug')->ignore($post->id)],
            'category_id'     => 'nullable|exists:blog_categories,id',
            'author_id'       => 'nullable|exists:users,id',
            'excerpt'         => 'nullable|string|max:1000',
            'body'            => 'required|string',
            'status'          => 'required|in:draft,published',
            'published_at'    => 'nullable|date',
            'seo_title'       => 'nullable|string|max:190',
            'seo_description' => 'nullable|string|max:320',
            'canonical_url'   => 'nullable|url|max:500',
            'featured_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'tag_ids'         => 'nullable|array',
            'tag_ids.*'       => 'exists:blog_tags,id',
            'new_tags'        => 'nullable|string',
        ]);

        $old = $post->toArray();

        $featuredMediaId = $post->featured_media_id;
        if ($request->hasFile('featured_file')) {
            $media = Media::uploadFile($request->file('featured_file'), 'posts', 'post_featured', $validated['title'], $post);
            $featuredMediaId = $media->id;
        }

        $status = $validated['status'];
        if ($status === 'published' && !$request->user()->can('publish posts')) {
            $status = $post->status->value;
        }

        $publishedAt = $validated['published_at'] ?: $post->published_at;
        if ($status === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $post->update([
            'title'             => $validated['title'],
            'slug'              => $validated['slug'],
            'category_id'       => $validated['category_id'] ?? null,
            'author_id'         => $validated['author_id'] ?? $post->author_id,
            'featured_media_id' => $featuredMediaId,
            'excerpt'           => $validated['excerpt'] ?? null,
            'body'              => $validated['body'],
            'status'            => $status,
            'published_at'      => $publishedAt,
            'seo_title'         => $validated['seo_title'] ?? null,
            'seo_description'   => $validated['seo_description'] ?? null,
            'canonical_url'     => $validated['canonical_url'] ?? null,
        ]);

        $this->syncPostTags($post, $request->input('tag_ids', []), $request->input('new_tags'));

        ActivityLogger::log('post.updated', "Artikel blog '{$post->title}' diperbarui", $post, $old, $post->fresh()->toArray());

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Artikel blog berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post)
    {
        abort_unless($request->user()->can('delete posts'), 403);

        $title = $post->title;
        ActivityLogger::log('post.deleted', "Artikel blog '{$title}' diarsipkan", $post, $post->toArray());
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', "Artikel '{$title}' berhasil diarsipkan.");
    }

    // ─────────────────────────────────────────────
    // Categories & Tags Management
    // ─────────────────────────────────────────────

    public function storeCategory(Request $request)
    {
        abort_unless($request->user()->can('create posts'), 403);

        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'description' => 'nullable|string|max:500',
        ]);

        $slug = Str::slug($validated['name']);
        if (BlogCategory::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-' . rand(10, 99);
        }

        $cat = BlogCategory::create([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'status'      => 'active',
        ]);

        ActivityLogger::log('blog_category.created', "Kategori blog '{$cat->name}' dibuat", $cat);

        return back()->with('success', "Kategori '{$cat->name}' berhasil ditambahkan.");
    }

    public function destroyCategory(Request $request, BlogCategory $category)
    {
        abort_unless($request->user()->can('delete posts'), 403);

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }

    public function storeTag(Request $request)
    {
        abort_unless($request->user()->can('create posts'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:120',
        ]);

        $slug = Str::slug($validated['name']);
        $tag = BlogTag::firstOrCreate(
            ['slug' => $slug],
            ['name' => $validated['name']]
        );

        return back()->with('success', "Tag '{$tag->name}' berhasil ditambahkan.");
    }

    public function destroyTag(Request $request, BlogTag $tag)
    {
        abort_unless($request->user()->can('delete posts'), 403);

        $name = $tag->name;
        $tag->delete();

        return back()->with('success', "Tag '{$name}' berhasil dihapus.");
    }

    private function syncPostTags(Post $post, array $tagIds, ?string $newTags): void
    {
        $ids = array_map('intval', $tagIds);

        if ($newTags) {
            $names = array_filter(array_map('trim', explode(',', $newTags)));
            foreach ($names as $name) {
                $slug = Str::slug($name);
                if ($slug) {
                    $tag = BlogTag::firstOrCreate(['slug' => $slug], ['name' => $name]);
                    $ids[] = $tag->id;
                }
            }
        }

        $post->tags()->sync(array_unique($ids));
    }
}
