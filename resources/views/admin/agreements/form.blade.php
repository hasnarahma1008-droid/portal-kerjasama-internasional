@extends('layouts.admin')

@php $isEdit = $agreement->exists; @endphp

@section('title', $isEdit ? 'Edit MoU' : 'Tambah MoU')
@section('header', $isEdit ? 'Edit Perjanjian MoU / MoA / IA' : 'Tambah Perjanjian Baru')

@section('content')
<form action="{{ $isEdit ? route('admin.agreements.update', $agreement) : route('admin.agreements.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-4xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Dokumen *</label>
            <input type="text" name="document_number" value="{{ old('document_number', $agreement->document_number) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-mono" placeholder="KUI/MOU/INT/2026/001">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mitra Institusi *</label>
            <input type="text" name="partner_name" value="{{ old('partner_name', $agreement->partner_name) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Perjanjian *</label>
        <input type="text" name="title" value="{{ old('title', $agreement->title) }}" required
               class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Jenis *</label>
            <select name="document_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                @foreach (['MoU', 'MoA', 'IA'] as $t)
                    <option value="{{ $t }}" @selected(old('document_type', $agreement->document_type) === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Cakupan *</label>
            <select name="scope" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="internasional" @selected(old('scope', $agreement->scope) === 'internasional')>Internasional</option>
                <option value="nasional" @selected(old('scope', $agreement->scope) === 'nasional')>Nasional</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Negara *</label>
            <input type="text" name="country" value="{{ old('country', $agreement->country) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="aktif" @selected(old('status', $agreement->status) === 'aktif')>Aktif</option>
                <option value="akan_berakhir" @selected(old('status', $agreement->status) === 'akan_berakhir')>Akan Berakhir</option>
                <option value="berakhir" @selected(old('status', $agreement->status) === 'berakhir')>Berakhir</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="md:col-span-1">
            <label class="block text-sm font-medium text-slate-700 mb-1">Bidang Kerja Sama *</label>
            <input type="text" name="focus_area" value="{{ old('focus_area', $agreement->focus_area) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="Riset Bersama">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Tanda Tangan</label>
            <input type="date" name="signed_date" value="{{ old('signed_date', $agreement->signed_date?->format('Y-m-d')) }}"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai *</label>
            <input type="date" name="start_date" value="{{ old('start_date', $agreement->start_date?->format('Y-m-d')) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Berakhir *</label>
            <input type="date" name="end_date" value="{{ old('end_date', $agreement->end_date?->format('Y-m-d')) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Kerja Sama *</label>
        <textarea name="summary" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('summary', $agreement->summary) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tautan Dokumen PDF / Eksternal</label>
            <input type="url" name="document_url" value="{{ old('document_url', $agreement->document_url) }}"
                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="https://...">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar / Logo Mitra (opsional, maks 2 MB)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-navy-900 file:font-semibold">
            @if ($agreement->image_url)
                <img src="{{ $agreement->image_url }}" alt="Pratinjau" class="mt-2 h-20 rounded-lg border border-slate-200 object-cover">
            @endif
        </div>
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Perjanjian' }}
        </button>
        <a href="{{ route('admin.agreements.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
