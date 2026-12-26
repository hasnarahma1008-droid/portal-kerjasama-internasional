@extends('layouts.admin')

@php $isEdit = $program->exists; @endphp

@section('title', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')
@section('header', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
<form action="{{ $isEdit ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-3xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kode *</label>
            <input type="text" name="code" value="{{ old('code', $program->code) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Program Studi *</label>
            <input type="text" name="name" value="{{ old('name', $program->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jenjang *</label>
            <select name="degree" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach (['D3', 'D4', 'S1', 'S2'] as $deg)
                    <option value="{{ $deg }}" @selected(old('degree', $program->degree) === $deg)>{{ $deg }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Akreditasi *</label>
            <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil *</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $program->sort_order ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Koordinator</label>
        <input type="text" name="coordinator" value="{{ old('coordinator', $program->coordinator) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan *</label>
        <input type="text" name="excerpt" value="{{ old('excerpt', $program->excerpt) }}" required maxlength="400" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lengkap *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar (opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-700 mt-3 md:mt-0">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->is_featured)) class="rounded border-slate-300 text-royal-700">
            Tampilkan di beranda
        </label>
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Simpan</button>
        <a href="{{ route('admin.study-programs.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
    </div>
</form>
@endsection
