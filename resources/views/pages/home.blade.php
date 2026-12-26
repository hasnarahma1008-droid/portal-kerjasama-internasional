@extends('layouts.app')

@section('title', 'Beranda — ' . ($settings['site_tagline'] ?? 'Portal Kerja Sama dan Internasional'))

@section('content')
@php
    $heroImage = \App\Support\MediaStorage::url($settings['hero_image_url'] ?? null);
    $leaderPhoto = \App\Support\MediaStorage::url($settings['leader_photo_url'] ?? null);
    $missions = array_values(array_filter(array_map('trim', explode("\n", $settings['mission'] ?? ''))));
@endphp

<!-- Hero Section -->
<section class="relative bg-navy-900 text-white overflow-hidden">
    @if ($heroImage)
        <img src="{{ $heroImage }}" alt="Kolaborasi kampus internasional" class="absolute inset-0 w-full h-full object-cover opacity-25">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-navy-950/95 via-navy-900/90 to-royal-700/65"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-24 sm:pt-20 sm:pb-28 lg:py-24">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-amber-300 text-xs font-semibold mb-5">
                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                {{ $settings['hero_badge'] ?? 'Portal Resmi Unit Kerja Sama & Internasional' }}
            </span>
            <h1 class="font-display font-extrabold text-3xl sm:text-5xl leading-[1.15] tracking-tight text-white">
                {{ $settings['hero_title'] ?? 'Menghubungkan Kampus dengan Jejaring Global' }}
            </h1>
            <p class="mt-5 text-base sm:text-lg text-slate-200 leading-relaxed max-w-2xl">
                {{ $settings['hero_subtitle'] ?? 'Pusat informasi resmi daftar MoU/MoA dan program pertukaran internasional.' }}
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3.5">
                <a href="{{ route('agreements.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm shadow-lg shadow-amber-950/30 transition">
                    Jelajahi Daftar MoU
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
                <a href="{{ route('exchanges.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-white/35 hover:bg-white/10 text-white font-semibold text-sm transition">
                    Program Pertukaran
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Floating Statistics Bar -->
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 sm:-mt-14">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg shadow-slate-900/5 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
        <div class="p-5 sm:p-6 text-center">
            <div class="font-display font-extrabold text-2xl sm:text-3xl text-navy-900 tabular-nums">{{ $stats['active_agreements'] }}</div>
            <div class="mt-1 text-xs sm:text-sm text-slate-600 font-medium">MoU &amp; MoA Aktif</div>
        </div>
        <div class="p-5 sm:p-6 text-center border-l border-slate-200 lg:border-l-0">
            <div class="font-display font-extrabold text-2xl sm:text-3xl text-royal-700 tabular-nums">{{ $stats['partner_countries'] }}</div>
            <div class="mt-1 text-xs sm:text-sm text-slate-600 font-medium">Negara Mitra</div>
        </div>
        <div class="p-5 sm:p-6 text-center">
            <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-600 tabular-nums">{{ $stats['open_programs'] }}</div>
            <div class="mt-1 text-xs sm:text-sm text-slate-600 font-medium">Program Pertukaran</div>
        </div>
        <div class="p-5 sm:p-6 text-center border-l border-slate-200 lg:border-l-0">
            <div class="font-display font-extrabold text-2xl sm:text-3xl text-navy-900 tabular-nums">{{ $stats['study_programs'] }}</div>
            <div class="mt-1 text-xs sm:text-sm text-slate-600 font-medium">Program Studi</div>
        </div>
    </div>
</section>

<!-- Sambutan Pimpinan -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
        <div class="lg:col-span-4 bg-slate-100 h-72 sm:h-80 lg:h-full relative overflow-hidden">
            @if ($leaderPhoto)
                <img src="{{ $leaderPhoto }}" alt="{{ $settings['leader_name'] ?? 'Kepala KUI' }}" class="w-full h-full object-cover object-top">
            @else
                <div class="w-full h-full bg-navy-900 flex items-center justify-center text-white/40 font-display font-bold text-4xl">KUI</div>
            @endif
        </div>
        <div class="lg:col-span-8 p-6 sm:p-10 lg:p-12">
            <div class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-3">Sambutan Pimpinan</div>
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy-900 mb-4">Membangun Jembatan Kolaborasi Pendidikan Tinggi</h2>
            <blockquote class="text-slate-600 text-sm sm:text-base leading-relaxed border-l-4 border-royal-700 pl-4 mb-6">
                &ldquo;{{ $settings['leader_greeting'] ?? '' }}&rdquo;
            </blockquote>
            <div>
                <div class="font-display font-bold text-navy-900">{{ $settings['leader_name'] ?? 'Kepala KUI' }}</div>
                <div class="text-sm text-slate-500">{{ $settings['leader_title'] ?? 'Kepala Kantor Urusan Internasional & Kerja Sama' }}</div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <div class="lg:col-span-5 bg-navy-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <span class="inline-block px-3 py-1 rounded-full bg-amber-600 text-white text-xs font-semibold mb-4">Visi Strategis</span>
                <h2 class="font-display font-bold text-2xl sm:text-3xl mb-4 leading-tight">Arah Internasionalisasi Kampus</h2>
                <p class="text-slate-200 text-sm sm:text-base leading-relaxed">{{ $settings['vision'] ?? '' }}</p>
            </div>
            <div class="mt-8 pt-5 border-t border-white/15">
                <a href="{{ route('profile') }}" class="text-sm font-semibold text-amber-400 hover:text-amber-300 inline-flex items-center gap-1.5">
                    Baca profil lengkap
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <span class="inline-block px-3 py-1 rounded-full bg-blue-50 text-royal-700 text-xs font-semibold mb-4">Misi Utama</span>
            <h2 class="font-display font-bold text-2xl text-navy-900 mb-5">Langkah Nyata Kolaborasi</h2>
            <ol class="space-y-4">
                @foreach ($missions as $idx => $mission)
                    <li class="flex items-start gap-3.5">
                        <span class="w-7 h-7 rounded-lg bg-navy-900 text-white font-display font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                            {{ $idx + 1 }}
                        </span>
                        <span class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $mission }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

<!-- Modul Khusus 1: Daftar MoU Terbaru -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <div class="text-xs font-bold uppercase tracking-widest text-royal-700 mb-2">Modul Khusus &bull; Kemitraan</div>
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy-900">Daftar MoU &amp; Perjanjian Terbaru</h2>
        </div>
        <a href="{{ route('agreements.index') }}" class="text-sm font-semibold text-royal-700 hover:text-navy-900 inline-flex items-center gap-1.5 whitespace-nowrap">
            Lihat Semua MoU
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>

    @if ($latestAgreements->count())
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
            @foreach ($latestAgreements as $agreement)
                <x-agreement-card :agreement="$agreement" />
            @endforeach
        </div>
    @else
        <x-empty-state title="Belum ada data MoU" description="Data kerja sama akan tampil setelah ditambahkan melalui panel admin." />
    @endif
</section>

<!-- Modul Khusus 2: Program Pertukaran Terbuka -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <div class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-2">Modul Khusus &bull; Mobilitas</div>
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy-900">Program Pertukaran Terbuka</h2>
        </div>
        <a href="{{ route('exchanges.index') }}" class="text-sm font-semibold text-royal-700 hover:text-navy-900 inline-flex items-center gap-1.5 whitespace-nowrap">
            Lihat Semua Program
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>

    @if ($featuredExchanges->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($featuredExchanges as $program)
                <x-exchange-card :program="$program" />
            @endforeach
        </div>
    @else
        <x-empty-state title="Belum ada program pertukaran terbuka" description="Nantikan pembukaan batch berikutnya di halaman program pertukaran." />
    @endif
</section>

<!-- Berita & Pengumuman -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7">
            <div class="flex items-end justify-between gap-4 mb-6">
                <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-royal-700 mb-1">Publikasi</div>
                    <h2 class="font-display font-bold text-2xl text-navy-900">Berita Terbaru</h2>
                </div>
                <a href="{{ route('news.index') }}" class="text-sm font-semibold text-royal-700 hover:underline whitespace-nowrap">Semua berita &rarr;</a>
            </div>
            <div class="space-y-4">
                @forelse ($latestNews as $news)
                    <article class="bg-white rounded-xl border border-slate-200 hover:border-royal-700/40 transition overflow-hidden flex flex-col sm:flex-row">
                        <div class="sm:w-44 h-40 sm:h-auto bg-slate-100 shrink-0 overflow-hidden">
                            @if ($news->image_url)
                                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <div class="w-full h-full bg-navy-900/10 flex items-center justify-center text-navy-900/40 text-xs font-bold">BERITA</div>
                            @endif
                        </div>
                        <div class="p-4 sm:p-5 flex flex-col justify-center">
                            <div class="text-xs text-slate-500 mb-1.5">{{ $news->published_at?->translatedFormat('d M Y') ?? $news->created_at->translatedFormat('d M Y') }}</div>
                            <h3 class="font-display font-bold text-base text-navy-900 leading-snug mb-1.5">
                                <a href="{{ route('news.show', $news->slug) }}" class="hover:text-royal-700 transition">{{ $news->title }}</a>
                            </h3>
                            <p class="text-sm text-slate-600 line-clamp-2">{{ $news->excerpt }}</p>
                        </div>
                    </article>
                @empty
                    <x-empty-state title="Belum ada berita" />
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="flex items-end justify-between gap-4 mb-6">
                <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-1">Informasi Resmi</div>
                    <h2 class="font-display font-bold text-2xl text-navy-900">Pengumuman</h2>
                </div>
                <a href="{{ route('announcements.index') }}" class="text-sm font-semibold text-royal-700 hover:underline whitespace-nowrap">Semua &rarr;</a>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100">
                @forelse ($latestAnnouncements as $announcement)
                    <a href="{{ route('announcements.show', $announcement->slug) }}" class="flex items-start gap-4 p-4 sm:p-5 hover:bg-slate-50 transition group">
                        <div class="w-12 rounded-lg bg-navy-900 text-white text-center py-1.5 shrink-0">
                            <div class="font-display font-bold text-base leading-none">{{ ($announcement->published_at ?? $announcement->created_at)->format('d') }}</div>
                            <div class="text-[10px] uppercase tracking-wide text-amber-300 mt-0.5">{{ ($announcement->published_at ?? $announcement->created_at)->format('M') }}</div>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-display font-semibold text-sm text-navy-900 group-hover:text-royal-700 leading-snug mb-1">{{ $announcement->title }}</h3>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $announcement->excerpt }}</p>
                        </div>
                    </a>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Belum ada pengumuman.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<!-- Program Studi & Fasilitas -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <div class="text-xs font-bold uppercase tracking-widest text-royal-700 mb-1">Akademik &amp; Dukungan</div>
            <h2 class="font-display font-bold text-2xl sm:text-3xl text-navy-900">Program Studi &amp; Fasilitas</h2>
        </div>
        <div class="flex gap-4 text-sm font-semibold">
            <a href="{{ route('study-programs.index') }}" class="text-royal-700 hover:underline">Semua Prodi &rarr;</a>
            <a href="{{ route('facilities.index') }}" class="text-navy-900 hover:underline">Semua Fasilitas &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        @foreach ($studyPrograms as $sp)
            <a href="{{ route('study-programs.show', $sp->slug) }}" class="bg-white rounded-xl border border-slate-200 hover:border-royal-700/50 hover:shadow-md transition p-5 flex flex-col">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="px-2 py-0.5 rounded bg-blue-50 text-royal-700 text-xs font-bold">{{ $sp->degree }}</span>
                    <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">{{ $sp->accreditation }}</span>
                </div>
                <h3 class="font-display font-bold text-base text-navy-900 mb-1.5">{{ $sp->name }}</h3>
                <p class="text-xs text-slate-600 line-clamp-2 flex-1">{{ $sp->excerpt }}</p>
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach ($facilities as $facility)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                <div class="aspect-[16/9] bg-slate-100 overflow-hidden">
                    @if ($facility->image_url)
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover" loading="lazy">
                    @endif
                </div>
                <div class="p-4">
                    <div class="text-[11px] font-semibold text-amber-700 mb-1">{{ $facility->category }} &bull; {{ $facility->location }}</div>
                    <h3 class="font-display font-bold text-sm text-navy-900">{{ $facility->name }}</h3>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
