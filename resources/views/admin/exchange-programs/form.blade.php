@extends('layouts.admin')

@php $isEdit = $program->exists; @endphp

@section('title', $isEdit ? 'Edit Program Pertukaran' : 'Tambah Program Pertukaran')
@section('header', $isEdit ? 'Edit Program Pertukaran' : 'Tambah Program Pertukaran Baru')

@section('content')
<form action="{{ $isEdit ? route('admin.exchange-programs.update', $program) : route('admin.exchange-programs.store') }}"
      method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-4xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Program *</label>
        <input type="text" name="title" value="{{ old('title', $program->title) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Universitas / Mitra Tujuan *</label>
            <input type="text" name="partner_university" value="{{ old('partner_university', $program->partner_university) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Negara *</label>
            <input type="text" name="country" value="{{ old('country', $program->country) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Arah *</label>
            <select name="direction" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="outbound" @selected(old('direction', $program->direction) === 'outbound')>Outbound</option>
                <option value="inbound" @selected(old('direction', $program->direction) === 'inbound')>Inbound</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Skema *</label>
            <select name="program_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="student_exchange" @selected(old('program_type', $program->program_type) === 'student_exchange')>Student Exchange</option>
                <option value="faculty_exchange" @selected(old('program_type', $program->program_type) === 'faculty_exchange')>Faculty Exchange</option>
                <option value="short_course" @selected(old('program_type', $program->program_type) === 'short_course')>Short Course</option>
                <option value="joint_degree" @selected(old('program_type', $program->program_type) === 'joint_degree')>Joint Degree</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status *</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="dibuka" @selected(old('status', $program->status) === 'dibuka')>Dibuka</option>
                <option value="segera" @selected(old('status', $program->status) === 'segera')>Segera</option>
                <option value="ditutup" @selected(old('status', $program->status) === 'ditutup')>Ditutup</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kuota *</label>
            <input type="number" name="quota" min="1" max="500" value="{{ old('quota', $program->quota ?: 5) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Periode Semester *</label>
            <input type="text" name="semester_period" value="{{ old('semester_period', $program->semester_period) }}" required placeholder="Semester Genap 2026/2027" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tenggat Pendaftaran</label>
            <input type="date" name="deadline_date" value="{{ old('deadline_date', $program->deadline_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Dasar MoU (opsional)</label>
            <select name="agreement_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                <option value="">-- Tidak terhubung --</option>
                @foreach ($agreements as $ag)
                    <option value="{{ $ag->id }}" @selected((string) old('agreement_id', $program->agreement_id) === (string) $ag->id)>{{ $ag->partner_name }} ({{ $ag->document_number }})</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Ringkasan Singkat *</label>
        <input type="text" name="excerpt" value="{{ old('excerpt', $program->excerpt) }}" required maxlength="400" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Lengkap *</label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $program->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Persyaratan (pisahkan dengan baris baru)</label>
        <textarea name="requirements" rows="4" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="IPK minimal 3,25&#10;TOEFL ITP 500">{{ old('requirements', $program->requirements) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tautan Pendaftaran / Panduan</label>
            <input type="url" name="registration_url" value="{{ old('registration_url', $program->registration_url) }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm" placeholder="https://...">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Poster / Foto Kampus (opsional, maks 2 MB)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-navy-900 file:font-semibold">
            @if ($program->image_url)
                <img src="{{ $program->image_url }}" alt="Pratinjau" class="mt-2 h-20 rounded-lg border border-slate-200 object-cover">
            @endif
        </div>
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Program' }}
        </button>
        <a href="{{ route('admin.exchange-programs.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">Batal</a>
    </div>
</form>
@endsection
