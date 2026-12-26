<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('location', 'like', '%'.$search.'%'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility(['sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateFacility($request);
        $validated['slug'] = SlugHelper::unique(Facility::class, $validated['name']);

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'facilities');
        }
        unset($validated['image']);

        Facility::query()->create($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validateFacility($request);
        if ($validated['name'] !== $facility->name) {
            $validated['slug'] = SlugHelper::unique(Facility::class, $validated['name'], $facility->id);
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image_path);
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'facilities');
        }
        unset($validated['image']);

        $facility->update($validated);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    private function validateFacility(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'location' => ['required', 'string', 'max:150'],
            'capacity' => ['nullable', 'string', 'max:80'],
            'description' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'category.required' => 'Kategori fasilitas wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
        ]);
    }
}
