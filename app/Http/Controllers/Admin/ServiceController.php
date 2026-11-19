<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Media;
use App\Enums\ServiceStatus;
use App\Enums\PricingType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view services'), 403);

        $query = Service::with(['imageMedia'])->withCount('packages');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('slug', 'like', "%{$s}%")
                  ->orWhere('short_description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->get('sort', 'sort_order');
        if ($sort === 'name') {
            $query->orderBy('name');
        } elseif ($sort === 'latest') {
            $query->latest();
        } else {
            $query->orderBy('sort_order')->orderBy('name');
        }

        $services = $query->paginate(15)->withQueryString();
        $statuses = ServiceStatus::cases();

        return view('admin.services.index', compact('services', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create services'), 403);

        $statuses = ServiceStatus::cases();
        return view('admin.services.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create services'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'name'              => 'required|string|max:160',
            'slug'              => 'required|string|max:180|unique:services,slug',
            'short_description' => 'nullable|string|max:300',
            'description'       => 'nullable|string',
            'features_text'     => 'nullable|string',
            'status'            => 'required|in:draft,published',
            'sort_order'        => 'nullable|integer|min:0',
            'seo_title'         => 'nullable|string|max:190',
            'seo_description'   => 'nullable|string|max:320',
            'image_file'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $features = $this->parseLines($request->input('features_text'));

        $imageMediaId = null;
        if ($request->hasFile('image_file')) {
            $media = Media::uploadFile($request->file('image_file'), 'services', 'service_image', $validated['name']);
            $imageMediaId = $media->id;
        }

        $service = Service::create([
            'name'              => $validated['name'],
            'slug'              => $validated['slug'],
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'] ?? null,
            'features'          => $features,
            'image_media_id'    => $imageMediaId,
            'status'            => $validated['status'],
            'sort_order'        => $validated['sort_order'] ?? 0,
            'seo_title'         => $validated['seo_title'] ?? null,
            'seo_description'   => $validated['seo_description'] ?? null,
        ]);

        ActivityLogger::log('service.created', "Layanan '{$service->name}' dibuat", $service, null, $service->toArray());

        return redirect()->route('admin.services.edit', $service)->with('success', 'Layanan berhasil ditambahkan. Anda dapat menambahkan paket harga di bawah ini.');
    }

    public function show(Request $request, Service $service)
    {
        return redirect()->route('admin.services.edit', $service);
    }

    public function edit(Request $request, Service $service)
    {
        abort_unless($request->user()->can('edit services'), 403);

        $service->load(['imageMedia', 'packages']);
        $statuses = ServiceStatus::cases();
        $pricingTypes = PricingType::cases();

        return view('admin.services.edit', compact('service', 'statuses', 'pricingTypes'));
    }

    public function update(Request $request, Service $service)
    {
        abort_unless($request->user()->can('edit services'), 403);

        $slug = Str::slug($request->input('slug') ?: $request->input('name'));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'name'              => 'required|string|max:160',
            'slug'              => ['required', 'string', 'max:180', Rule::unique('services', 'slug')->ignore($service->id)],
            'short_description' => 'nullable|string|max:300',
            'description'       => 'nullable|string',
            'features_text'     => 'nullable|string',
            'status'            => 'required|in:draft,published',
            'sort_order'        => 'nullable|integer|min:0',
            'seo_title'         => 'nullable|string|max:190',
            'seo_description'   => 'nullable|string|max:320',
            'image_file'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $old = $service->toArray();
        $features = $this->parseLines($request->input('features_text'));

        $imageMediaId = $service->image_media_id;
        if ($request->hasFile('image_file')) {
            $media = Media::uploadFile($request->file('image_file'), 'services', 'service_image', $validated['name'], $service);
            $imageMediaId = $media->id;
        }

        $service->update([
            'name'              => $validated['name'],
            'slug'              => $validated['slug'],
            'short_description' => $validated['short_description'] ?? null,
            'description'       => $validated['description'] ?? null,
            'features'          => $features,
            'image_media_id'    => $imageMediaId,
            'status'            => $validated['status'],
            'sort_order'        => $validated['sort_order'] ?? 0,
            'seo_title'         => $validated['seo_title'] ?? null,
            'seo_description'   => $validated['seo_description'] ?? null,
        ]);

        ActivityLogger::log('service.updated', "Layanan '{$service->name}' diperbarui", $service, $old, $service->fresh()->toArray());

        return redirect()->route('admin.services.edit', $service)->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Request $request, Service $service)
    {
        abort_unless($request->user()->can('delete services'), 403);

        $name = $service->name;
        ActivityLogger::log('service.deleted', "Layanan '{$name}' diarsipkan (soft delete)", $service, $service->toArray());
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', "Layanan '{$name}' berhasil diarsipkan.");
    }

    // ─────────────────────────────────────────────
    // Service Packages Management
    // ─────────────────────────────────────────────

    public function storePackage(Request $request, Service $service)
    {
        abort_unless($request->user()->can('edit services'), 403);

        $validated = $request->validate([
            'name'          => 'required|string|max:160',
            'description'   => 'nullable|string',
            'pricing_type'  => 'required|in:fixed,from,custom',
            'price'         => 'nullable|numeric|min:0|max:999999999999.99',
            'features_text' => 'nullable|string',
            'is_active'     => 'nullable|boolean',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (ServicePackage::where('service_id', $service->id)->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . (++$counter);
        }

        $package = ServicePackage::create([
            'service_id'   => $service->id,
            'name'         => $validated['name'],
            'slug'         => $slug,
            'description'  => $validated['description'] ?? null,
            'pricing_type' => $validated['pricing_type'],
            'price'        => $validated['pricing_type'] === 'custom' ? null : ($validated['price'] ?? 0),
            'features'     => $this->parseLines($request->input('features_text')),
            'is_active'    => $request->boolean('is_active', true),
            'sort_order'   => $validated['sort_order'] ?? ($service->packages()->count() + 1),
        ]);

        ActivityLogger::log('service_package.created', "Paket '{$package->name}' ditambahkan pada layanan '{$service->name}'", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', "Paket '{$package->name}' berhasil ditambahkan.");
    }

    public function updatePackage(Request $request, Service $service, ServicePackage $package)
    {
        abort_unless($request->user()->can('edit services'), 403);
        abort_unless($package->service_id === $service->id, 404);

        $validated = $request->validate([
            'name'          => 'required|string|max:160',
            'description'   => 'nullable|string',
            'pricing_type'  => 'required|in:fixed,from,custom',
            'price'         => 'nullable|numeric|min:0|max:999999999999.99',
            'features_text' => 'nullable|string',
            'is_active'     => 'nullable|boolean',
            'sort_order'    => 'nullable|integer|min:0',
        ]);

        $package->update([
            'name'         => $validated['name'],
            'description'  => $validated['description'] ?? null,
            'pricing_type' => $validated['pricing_type'],
            'price'        => $validated['pricing_type'] === 'custom' ? null : ($validated['price'] ?? 0),
            'features'     => $this->parseLines($request->input('features_text')),
            'is_active'    => $request->boolean('is_active', false),
            'sort_order'   => $validated['sort_order'] ?? $package->sort_order,
        ]);

        ActivityLogger::log('service_package.updated', "Paket '{$package->name}' pada layanan '{$service->name}' diperbarui", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', "Paket '{$package->name}' berhasil diperbarui.");
    }

    public function destroyPackage(Request $request, Service $service, ServicePackage $package)
    {
        abort_unless($request->user()->can('edit services'), 403);
        abort_unless($package->service_id === $service->id, 404);

        $pkgName = $package->name;
        $package->delete();

        ActivityLogger::log('service_package.deleted', "Paket '{$pkgName}' dihapus dari layanan '{$service->name}'", $service);

        return redirect()->route('admin.services.edit', $service)->with('success', "Paket '{$pkgName}' berhasil dihapus.");
    }

    private function parseLines(?string $text): array
    {
        if (!$text) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
