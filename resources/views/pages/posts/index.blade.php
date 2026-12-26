@extends('layouts.app')

@php
    $isNews = $category === 'berita';
    $title = $isNews ? 'Berita Terkini' : 'Pengumuman Resmi';
    $indexRoute = $isNews ? 'news.index' : 'announcements.index';
    $showRoute = $isNews ? 'news.show' : 'announcements.show';
@endphp

@section('title', $title)

@section('content')
<x-page-banner
    :title="$title"
    :subtitle="$isNews ? 'Liputan kegiatan kemitraan, kunjungan delegasi, dan kisah mobilitas internasional.' : 'Informasi resmi jadwal pendaftaran, perpanjangan MoU, dan layanan KUI.'"
    :breadcrumbs="[['label' => $title]]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="GET" action="{{ route($indexRoute) }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari {{ strtolower($title) }}..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:border-royal-700 outline-none">
        <button type="submit" class="px-5 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">Cari</button>
    </form>

    @if ($posts->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="bg-white rounded-xl border border-slate-200 hover:shadow-md transition overflow-hidden flex flex-col">
                    @if ($post->image_url)
                        <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                            <span class="px-2 py-0.5 rounded bg-slate-100 font-semibold {{ $isNews ? 'text-royal-700' : 'text-amber-700' }}">{{ $post->category_label }}</span>
                            <span>{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-display font-bold text-base text-navy-900 leading-snug mb-2">
                            <a href="{{ route($showRoute, $post->slug) }}" class="hover:text-royal-700 transition">{{ $post->title }}</a>
                        </h3>
                        <p class="text-sm text-slate-600 line-clamp-3 flex-1">{{ $post->excerpt }}</p>
                        <a href="{{ route($showRoute, $post->slug) }}" class="mt-4 text-sm font-semibold text-royal-700 hover:underline">Baca selengkapnya &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
    @else
        <x-empty-state title="Belum ada publikasi ditemukan" />
    @endif
</section>
@endsection
