<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Media;
use App\Enums\ContentStatus;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view testimonials'), 403);

        $query = Testimonial::with('imageMedia');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('client_display_name', 'like', "%{$s}%")
                  ->orWhere('company', 'like', "%{$s}%")
                  ->orWhere('quote', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $testimonials = $query->orderBy('sort_order')->latest('id')->paginate(15)->withQueryString();
        $statuses = ContentStatus::cases();

        return view('admin.testimonials.index', compact('testimonials', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create testimonials'), 403);

        $statuses = ContentStatus::cases();
        return view('admin.testimonials.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create testimonials'), 403);

        $validated = $request->validate([
            'client_display_name' => 'required|string|max:150',
            'role'                => 'nullable|string|max:120',
            'company'             => 'nullable|string|max:160',
            'quote'               => 'required|string|max:2000',
            'rating'              => 'required|integer|min:1|max:5',
            'status'              => 'required|in:draft,published',
            'sort_order'          => 'nullable|integer|min:0',
            'avatar_file'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imageMediaId = null;
        if ($request->hasFile('avatar_file')) {
            $media = Media::uploadFile($request->file('avatar_file'), 'testimonials', 'testimonial_avatar', $validated['client_display_name']);
            $imageMediaId = $media->id;
        }

        $testimonial = Testimonial::create([
            'client_display_name' => $validated['client_display_name'],
            'role'                => $validated['role'] ?? null,
            'company'             => $validated['company'] ?? null,
            'quote'               => $validated['quote'],
            'rating'              => $validated['rating'],
            'image_media_id'      => $imageMediaId,
            'status'              => $validated['status'],
            'sort_order'          => $validated['sort_order'] ?? 0,
            'published_at'        => $validated['status'] === 'published' ? now() : null,
        ]);

        ActivityLogger::log('testimonial.created', "Testimoni dari '{$testimonial->client_display_name}' ditambahkan", $testimonial, null, $testimonial->toArray());

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function show(Request $request, Testimonial $testimonial)
    {
        return redirect()->route('admin.testimonials.edit', $testimonial);
    }

    public function edit(Request $request, Testimonial $testimonial)
    {
        abort_unless($request->user()->can('edit testimonials'), 403);

        $testimonial->load('imageMedia');
        $statuses = ContentStatus::cases();

        return view('admin.testimonials.edit', compact('testimonial', 'statuses'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        abort_unless($request->user()->can('edit testimonials'), 403);

        $validated = $request->validate([
            'client_display_name' => 'required|string|max:150',
            'role'                => 'nullable|string|max:120',
            'company'             => 'nullable|string|max:160',
            'quote'               => 'required|string|max:2000',
            'rating'              => 'required|integer|min:1|max:5',
            'status'              => 'required|in:draft,published',
            'sort_order'          => 'nullable|integer|min:0',
            'avatar_file'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $old = $testimonial->toArray();

        $imageMediaId = $testimonial->image_media_id;
        if ($request->hasFile('avatar_file')) {
            $media = Media::uploadFile($request->file('avatar_file'), 'testimonials', 'testimonial_avatar', $validated['client_display_name'], $testimonial);
            $imageMediaId = $media->id;
        }

        $publishedAt = $testimonial->published_at;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $testimonial->update([
            'client_display_name' => $validated['client_display_name'],
            'role'                => $validated['role'] ?? null,
            'company'             => $validated['company'] ?? null,
            'quote'               => $validated['quote'],
            'rating'              => $validated['rating'],
            'image_media_id'      => $imageMediaId,
            'status'              => $validated['status'],
            'sort_order'          => $validated['sort_order'] ?? 0,
            'published_at'        => $publishedAt,
        ]);

        ActivityLogger::log('testimonial.updated', "Testimoni '{$testimonial->client_display_name}' diperbarui", $testimonial, $old, $testimonial->fresh()->toArray());

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Request $request, Testimonial $testimonial)
    {
        abort_unless($request->user()->can('delete testimonials'), 403);

        $name = $testimonial->client_display_name;
        ActivityLogger::log('testimonial.deleted', "Testimoni '{$name}' diarsipkan", $testimonial, $testimonial->toArray());
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', "Testimoni '{$name}' berhasil diarsipkan.");
    }
}
