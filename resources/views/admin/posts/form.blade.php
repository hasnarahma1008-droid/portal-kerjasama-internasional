@extends('layouts.admin')

@php $isEdit = $post->exists; @endphp

@section('title', $isEdit ? 'Edit Publikasi' : 'Tambah Publikasi')
@section('header', $isEdit ? 'Edit Berita / Pengumuman' : 'Tambah Berita / Pengumuman')

@section('content')
<form action="{{ $isEdit ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-4xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul *</label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kategori *</label>
            <select name="category" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="berita" @selected(old('category', $post->category) === 'berita')>Berita</option>
                <option value="pengumuman" @selected(old('category', $post->category) === 'pengumuman')>Pengumuman</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="published" @selected(old('status', $post->status) === 'published')>Terbit</option>
                <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Terbit</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan *</label>
        <input type="text" name="excerpt" value="{{ old('excerpt', $post->excerpt) }}" required maxlength="400" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Isi Konten *</label>
        <textarea name="body" rows="8" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('body', $post->body) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Thumbnail (opsional, maks 2 MB)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
            @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="Pratinjau" class="mt-2 h-20 rounded-lg border border-slate-200 object-cover">
            @endif
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-700 mt-4 md:mt-0">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $post->is_featured)) class="rounded border-slate-300 text-royal-700">
            Tampilkan sebagai unggulan
        </label>
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">
            {{ $isEdit ? 'Simpan Perubahan' : 'Terbitkan / Simpan' }}
        </button>
        <a href="{{ route('admin.posts.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium">Batal</a>
    </div>
</form>
@endsection
