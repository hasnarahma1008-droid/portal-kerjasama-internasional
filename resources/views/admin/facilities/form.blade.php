@extends('layouts.admin')

@php $isEdit = $facility->exists; @endphp

@section('title', $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('header', $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<form action="{{ $isEdit ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-3xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Fasilitas *</label>
        <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
            <input type="text" name="category" value="{{ old('category', $facility->category) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kapasitas</label>
            <input type="text" name="capacity" value="{{ old('capacity', $facility->capacity) }}" placeholder="40 orang" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Urutan *</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Lokasi *</label>
        <input type="text" name="location" value="{{ old('location', $facility->location) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $facility->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Fasilitas (opsional)</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Simpan</button>
        <a href="{{ route('admin.facilities.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
    </div>
</form>
@endsection
