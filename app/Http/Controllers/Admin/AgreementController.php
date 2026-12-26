<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AgreementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $type = (string) $request->query('type', '');

        $agreements = Agreement::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('partner_name', 'like', $like)
                        ->orWhere('document_number', 'like', $like)
                        ->orWhere('country', 'like', $like);
                });
            })
            ->when(in_array($status, ['aktif', 'akan_berakhir', 'berakhir'], true), fn ($q) => $q->where('status', $status))
            ->when(in_array($type, ['MoU', 'MoA', 'IA'], true), fn ($q) => $q->where('document_type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.agreements.index', compact('agreements', 'search', 'status', 'type'));
    }

    public function create(): View
    {
        return view('admin.agreements.form', ['agreement' => new Agreement()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAgreement($request);
        $validated['slug'] = SlugHelper::unique(Agreement::class, $validated['title']);
        $validated['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'agreements');
        }
        unset($validated['image']);

        Agreement::query()->create($validated);

        return redirect()->route('admin.agreements.index')
            ->with('success', 'Data perjanjian MoU/MoA berhasil ditambahkan.');
    }

    public function edit(Agreement $agreement): View
    {
        return view('admin.agreements.form', compact('agreement'));
    }

    public function update(Request $request, Agreement $agreement): RedirectResponse
    {
        $validated = $this->validateAgreement($request, $agreement->id);
        if ($validated['title'] !== $agreement->title) {
            $validated['slug'] = SlugHelper::unique(Agreement::class, $validated['title'], $agreement->id);
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($agreement->image_path);
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'agreements');
        }
        unset($validated['image']);

        $agreement->update($validated);

        return redirect()->route('admin.agreements.index')
            ->with('success', 'Data perjanjian berhasil diperbarui.');
    }

    public function destroy(Agreement $agreement): RedirectResponse
    {
        MediaStorage::delete($agreement->image_path);
        $agreement->delete();

        return redirect()->route('admin.agreements.index')
            ->with('success', 'Data perjanjian berhasil dihapus.');
    }

    private function validateAgreement(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'document_number' => [
                'required', 'string', 'max:100',
                Rule::unique('agreements', 'document_number')->ignore($ignoreId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'partner_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'scope' => ['required', Rule::in(['nasional', 'internasional'])],
            'document_type' => ['required', Rule::in(['MoU', 'MoA', 'IA'])],
            'focus_area' => ['required', 'string', 'max:120'],
            'signed_date' => ['nullable', 'date'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['aktif', 'akan_berakhir', 'berakhir'])],
            'summary' => ['required', 'string'],
            'document_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'document_number.required' => 'Nomor dokumen wajib diisi.',
            'document_number.unique' => 'Nomor dokumen sudah terdaftar.',
            'title.required' => 'Judul perjanjian wajib diisi.',
            'partner_name.required' => 'Nama mitra wajib diisi.',
            'country.required' => 'Negara mitra wajib diisi.',
            'focus_area.required' => 'Bidang kerja sama wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.required' => 'Tanggal berakhir wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal berakhir harus sama atau setelah tanggal mulai.',
            'summary.required' => 'Ringkasan kerja sama wajib diisi.',
            'document_url.url' => 'Tautan dokumen harus berupa URL yang valid.',
            'image.image' => 'Berkas harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
