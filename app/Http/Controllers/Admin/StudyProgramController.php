<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\MediaStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('code', 'like', '%'.$search.'%'))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'search'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram(['degree' => 'D4', 'accreditation' => 'Baik Sekali', 'is_featured' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        $validated['slug'] = SlugHelper::unique(StudyProgram::class, $validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'study-programs');
        }
        unset($validated['image']);

        StudyProgram::query()->create($validated);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $this->validateProgram($request, $studyProgram->id);
        if ($validated['name'] !== $studyProgram->name) {
            $validated['slug'] = SlugHelper::unique(StudyProgram::class, $validated['name'], $studyProgram->id);
        }
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            MediaStorage::delete($studyProgram->image_path);
            $validated['image_path'] = MediaStorage::store($request->file('image'), 'study-programs');
        }
        unset($validated['image']);

        $studyProgram->update($validated);

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        MediaStorage::delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function validateProgram(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('study_programs', 'code')->ignore($ignoreId)],
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'accreditation' => ['required', 'string', 'max:50'],
            'coordinator' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['required', 'string', 'max:400'],
            'description' => ['required', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'code.required' => 'Kode program studi wajib diisi.',
            'code.unique' => 'Kode program studi sudah digunakan.',
            'name.required' => 'Nama program studi wajib diisi.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
        ]);
    }
}
