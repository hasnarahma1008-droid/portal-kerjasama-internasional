<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\ExchangeProgram;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExchangeProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $direction = (string) $request->query('direction', '');

        $programs = ExchangeProgram::query()
            ->with('agreement:id,document_number,partner_name')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('partner_university', 'like', $like)
                        ->orWhere('country', 'like', $like);
                });
            })
            ->when(in_array($status, ['dibuka', 'segera', 'ditutup'], true), fn ($q) => $q->where('status', $status))
            ->when(in_array($direction, ['inbound', 'outbound'], true), fn ($q) => $q->where('direction', $direction))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.exchange-programs.index', compact('programs', 'search', 'status', 'direction'));
    }

    public function create(): View
    {
        $agreements = Agreement::query()->orderBy('partner_name')->get(['id', 'document_number', 'partner_name']);

        return view('admin.exchange-programs.form', [
            'program' => new ExchangeProgram(),
            'agreements' => $agreements,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        $validated['slug'] = SlugHelper::unique(ExchangeProgram::class, $validated['title']);
        $validated['created_by'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'exchange-programs');
        }
        unset($validated['image']);

        ExchangeProgram::query()->create($validated);

        return redirect()->route('admin.exchange-programs.index')
            ->with('success', 'Program pertukaran berhasil ditambahkan.');
    }

    public function edit(ExchangeProgram $exchangeProgram): View
    {
        $agreements = Agreement::query()->orderBy('partner_name')->get(['id', 'document_number', 'partner_name']);

        return view('admin.exchange-programs.form', [
            'program' => $exchangeProgram,
            'agreements' => $agreements,
        ]);
    }

    public function update(Request $request, ExchangeProgram $exchangeProgram): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        if ($validated['title'] !== $exchangeProgram->title) {
            $validated['slug'] = SlugHelper::unique(ExchangeProgram::class, $validated['title'], $exchangeProgram->id);
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($exchangeProgram->image_path);
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'exchange-programs');
        }
        unset($validated['image']);

        $exchangeProgram->update($validated);

        return redirect()->route('admin.exchange-programs.index')
            ->with('success', 'Program pertukaran berhasil diperbarui.');
    }

    public function destroy(ExchangeProgram $exchangeProgram): RedirectResponse
    {
        MediaStorage::delete($exchangeProgram->image_path);
        $exchangeProgram->delete();

        return redirect()->route('admin.exchange-programs.index')
            ->with('success', 'Program pertukaran berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        return $request->validate([
            'agreement_id' => ['nullable', 'exists:agreements,id'],
            'title' => ['required', 'string', 'max:255'],
            'partner_university' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'direction' => ['required', Rule::in(['inbound', 'outbound'])],
            'program_type' => ['required', Rule::in(['student_exchange', 'faculty_exchange', 'short_course', 'joint_degree'])],
            'semester_period' => ['required', 'string', 'max:100'],
            'quota' => ['required', 'integer', 'min:1', 'max:500'],
            'deadline_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(['dibuka', 'segera', 'ditutup'])],
            'excerpt' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'registration_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul program wajib diisi.',
            'partner_university.required' => 'Universitas/mitra tujuan wajib diisi.',
            'country.required' => 'Negara tujuan wajib diisi.',
            'semester_period.required' => 'Periode semester wajib diisi.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.min' => 'Kuota minimal 1 peserta.',
            'excerpt.required' => 'Ringkasan singkat wajib diisi.',
            'description.required' => 'Deskripsi lengkap wajib diisi.',
            'registration_url.url' => 'Tautan pendaftaran harus berupa URL yang valid.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
