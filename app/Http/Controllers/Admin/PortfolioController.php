<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Media;
use App\Enums\ContentStatus;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view portfolio'), 403);

        $query = Portfolio::with(['coverMedia'])->withCount('portfolioImages');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                  ->orWhere('client_label', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $portfolios = $query->latest('published_at')->latest('id')->paginate(12)->withQueryString();
        $statuses = ContentStatus::cases();
        $categories = Portfolio::whereNotNull('category')->distinct()->pluck('category');

        return view('admin.portfolios.index', compact('portfolios', 'statuses', 'categories'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create portfolio'), 403);

        $statuses = ContentStatus::cases();
        return view('admin.portfolios.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create portfolio'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'title'             => 'required|string|max:190',
            'slug'              => 'required|string|max:200|unique:portfolios,slug',
            'client_label'      => 'nullable|string|max:190',
            'category'          => 'nullable|string|max:100',
            'summary'           => 'nullable|string',
            'challenge'         => 'nullable|string',
            'solution'          => 'nullable|string',
            'features_text'     => 'nullable|string',
            'technologies_text' => 'nullable|string',
            'project_url'       => 'nullable|url|max:500',
            'project_year'      => 'nullable|integer|min:2000|max:2100',
            'status'            => 'required|in:draft,published',
            'seo_title'         => 'nullable|string|max:190',
            'seo_description'   => 'nullable|string|max:320',
            'cover_file'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'gallery_files.*'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $coverMediaId = null;
        if ($request->hasFile('cover_file')) {
            $media = Media::uploadFile($request->file('cover_file'), 'portfolios', 'portfolio_cover', $validated['title']);
            $coverMediaId = $media->id;
        }

        $portfolio = Portfolio::create([
            'title'           => $validated['title'],
            'slug'            => $validated['slug'],
            'client_label'    => $validated['client_label'] ?? null,
            'category'        => $validated['category'] ?? null,
            'summary'         => $validated['summary'] ?? null,
            'challenge'       => $validated['challenge'] ?? null,
            'solution'        => $validated['solution'] ?? null,
            'features'        => $this->parseLines($request->input('features_text')),
            'technologies'    => $this->parseLines($request->input('technologies_text')),
            'project_url'     => $validated['project_url'] ?? null,
            'project_year'    => $validated['project_year'] ?? date('Y'),
            'cover_media_id'  => $coverMediaId,
            'status'          => $validated['status'],
            'published_at'    => $validated['status'] === 'published' ? now() : null,
            'seo_title'       => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
        ]);

        if ($request->hasFile('gallery_files')) {
            $order = 1;
            foreach ($request->file('gallery_files') as $file) {
                $gMedia = Media::uploadFile($file, 'portfolios/gallery', 'portfolio_gallery', $portfolio->title, $portfolio);
                PortfolioImage::create([
                    'portfolio_id' => $portfolio->id,
                    'media_id'     => $gMedia->id,
                    'caption'      => $portfolio->title . ' — Screenshot #' . $order,
                    'alt_text'     => $portfolio->title,
                    'sort_order'   => $order++,
                ]);
            }
        }

        ActivityLogger::log('portfolio.created', "Portofolio '{$portfolio->title}' dibuat", $portfolio, null, $portfolio->toArray());

        return redirect()->route('admin.portfolios.edit', $portfolio)->with('success', 'Portofolio berhasil dibuat.');
    }

    public function show(Request $request, Portfolio $portfolio)
    {
        return redirect()->route('admin.portfolios.edit', $portfolio);
    }

    public function edit(Request $request, Portfolio $portfolio)
    {
        abort_unless($request->user()->can('edit portfolio'), 403);

        $portfolio->load(['coverMedia', 'portfolioImages.media']);
        $statuses = ContentStatus::cases();

        return view('admin.portfolios.edit', compact('portfolio', 'statuses'));
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        abort_unless($request->user()->can('edit portfolio'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'title'             => 'required|string|max:190',
            'slug'              => ['required', 'string', 'max:200', Rule::unique('portfolios', 'slug')->ignore($portfolio->id)],
            'client_label'      => 'nullable|string|max:190',
            'category'          => 'nullable|string|max:100',
            'summary'           => 'nullable|string',
            'challenge'         => 'nullable|string',
            'solution'          => 'nullable|string',
            'features_text'     => 'nullable|string',
            'technologies_text' => 'nullable|string',
            'project_url'       => 'nullable|url|max:500',
            'project_year'      => 'nullable|integer|min:2000|max:2100',
            'status'            => 'required|in:draft,published',
            'seo_title'         => 'nullable|string|max:190',
            'seo_description'   => 'nullable|string|max:320',
            'cover_file'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $old = $portfolio->toArray();

        $coverMediaId = $portfolio->cover_media_id;
        if ($request->hasFile('cover_file')) {
            $media = Media::uploadFile($request->file('cover_file'), 'portfolios', 'portfolio_cover', $validated['title'], $portfolio);
            $coverMediaId = $media->id;
        }

        $publishedAt = $portfolio->published_at;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $portfolio->update([
            'title'           => $validated['title'],
            'slug'            => $validated['slug'],
            'client_label'    => $validated['client_label'] ?? null,
            'category'        => $validated['category'] ?? null,
            'summary'         => $validated['summary'] ?? null,
            'challenge'       => $validated['challenge'] ?? null,
            'solution'        => $validated['solution'] ?? null,
            'features'        => $this->parseLines($request->input('features_text')),
            'technologies'    => $this->parseLines($request->input('technologies_text')),
            'project_url'     => $validated['project_url'] ?? null,
            'project_year'    => $validated['project_year'] ?? $portfolio->project_year,
            'cover_media_id'  => $coverMediaId,
            'status'          => $validated['status'],
            'published_at'    => $publishedAt,
            'seo_title'       => $validated['seo_title'] ?? null,
            'seo_description' => $validated['seo_description'] ?? null,
        ]);

        ActivityLogger::log('portfolio.updated', "Portofolio '{$portfolio->title}' diperbarui", $portfolio, $old, $portfolio->fresh()->toArray());

        return redirect()->route('admin.portfolios.edit', $portfolio)->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Request $request, Portfolio $portfolio)
    {
        abort_unless($request->user()->can('delete portfolio'), 403);

        $title = $portfolio->title;
        ActivityLogger::log('portfolio.deleted', "Portofolio '{$title}' diarsipkan", $portfolio, $portfolio->toArray());
        $portfolio->delete();

        return redirect()->route('admin.portfolios.index')->with('success', "Portofolio '{$title}' berhasil diarsipkan.");
    }

    // ─────────────────────────────────────────────
    // Portfolio Gallery Management
    // ─────────────────────────────────────────────

    public function storeGallery(Request $request, Portfolio $portfolio)
    {
        abort_unless($request->user()->can('edit portfolio'), 403);

        $request->validate([
            'gallery_files'   => 'required|array|min:1',
            'gallery_files.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'caption'         => 'nullable|string|max:300',
            'alt_text'        => 'nullable|string|max:300',
        ]);

        $maxOrder = (int) $portfolio->portfolioImages()->max('sort_order');

        foreach ($request->file('gallery_files') as $file) {
            $maxOrder++;
            $media = Media::uploadFile($file, 'portfolios/gallery', 'portfolio_gallery', $request->input('alt_text') ?: $portfolio->title, $portfolio);
            PortfolioImage::create([
                'portfolio_id' => $portfolio->id,
                'media_id'     => $media->id,
                'caption'      => $request->input('caption') ?: ($portfolio->title . ' — #' . $maxOrder),
                'alt_text'     => $request->input('alt_text') ?: $portfolio->title,
                'sort_order'   => $maxOrder,
            ]);
        }

        ActivityLogger::log('portfolio_gallery.added', "Gambar galeri ditambahkan ke portofolio '{$portfolio->title}'", $portfolio);

        return redirect()->route('admin.portfolios.edit', $portfolio)->with('success', 'Gambar galeri berhasil diunggah.');
    }

    public function updateGalleryImage(Request $request, Portfolio $portfolio, PortfolioImage $image)
    {
        abort_unless($request->user()->can('edit portfolio'), 403);
        abort_unless($image->portfolio_id === $portfolio->id, 404);

        $validated = $request->validate([
            'caption'    => 'nullable|string|max:300',
            'alt_text'   => 'nullable|string|max:300',
            'sort_order' => 'required|integer|min:0',
        ]);

        $image->update($validated);

        return redirect()->route('admin.portfolios.edit', $portfolio)->with('success', 'Urutan / keterangan gambar galeri diperbarui.');
    }

    public function destroyGalleryImage(Request $request, Portfolio $portfolio, PortfolioImage $image)
    {
        abort_unless($request->user()->can('edit portfolio'), 403);
        abort_unless($image->portfolio_id === $portfolio->id, 404);

        $image->delete();
        ActivityLogger::log('portfolio_gallery.deleted', "Gambar galeri dihapus dari portofolio '{$portfolio->title}'", $portfolio);

        return redirect()->route('admin.portfolios.edit', $portfolio)->with('success', 'Gambar galeri berhasil dihapus.');
    }

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
