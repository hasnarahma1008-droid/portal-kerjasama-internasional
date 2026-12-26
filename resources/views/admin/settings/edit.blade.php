@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('header', 'Pengaturan Portal (Khusus Admin)')

@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-8 max-w-4xl">
    @csrf
    @method('PUT')

    <div class="space-y-4">
        <h2 class="font-display font-bold text-base text-navy-900 pb-2 border-b border-slate-100">Identitas Portal</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Singkatan *</label>
                <input type="text" name="site_short_name" value="{{ old('site_short_name', $settings['site_short_name'] ?? 'KUI') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Unit / Institusi *</label>
                <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tagline Portal *</label>
            <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="font-display font-bold text-base text-navy-900 pb-2 border-b border-slate-100">Hero Beranda</h2>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Badge Hero</label>
            <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul Hero *</label>
            <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Subjudul Hero *</label>
            <textarea name="hero_subtitle" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Latar Hero (opsional, maks 3 MB)</label>
            <input type="file" name="hero_image" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="font-display font-bold text-base text-navy-900 pb-2 border-b border-slate-100">Sambutan Pimpinan &amp; Visi-Misi</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pimpinan *</label>
                <input type="text" name="leader_name" value="{{ old('leader_name', $settings['leader_name'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan *</label>
                <input type="text" name="leader_title" value="{{ old('leader_title', $settings['leader_title'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Teks Sambutan *</label>
            <textarea name="leader_greeting" rows="3" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('leader_greeting', $settings['leader_greeting'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Foto Pimpinan (opsional, maks 2 MB)</label>
            <input type="file" name="leader_photo" accept="image/*" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:font-semibold">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Visi *</label>
            <textarea name="vision" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('vision', $settings['vision'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Misi (satu poin per baris) *</label>
            <textarea name="mission" rows="5" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('mission', $settings['mission'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="font-display font-bold text-base text-navy-900 pb-2 border-b border-slate-100">Kontak &amp; Footer</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Telepon *</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat *</label>
                <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jam Layanan *</label>
                <input type="text" name="service_hours" value="{{ old('service_hours', $settings['service_hours'] ?? '') }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Footer *</label>
            <textarea name="footer_about" rows="2" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="pt-4 border-t border-slate-100">
        <button type="submit" class="px-6 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Simpan Pengaturan</button>
    </div>
</form>
@endsection
