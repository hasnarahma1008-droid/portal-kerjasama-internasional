@extends('layouts.app')

@php
    $isNews = $category === 'berita';
    $indexRoute = $isNews ? 'news.index' : 'announcements.index';
    $showRoute = $isNews ? 'news.show' : 'announcements.show';
    $label = $isNews ? 'Berita' : 'Pengumuman';
@endphp

@section('title', $post->title)

@section('content')
<x-page-banner
    :title="$post->title"
    :subtitle="($post->published_at ?? $post->created_at)->format('d M Y') . ($post->author ? ' • Oleh ' . $post->author->name : '')"
    :breadcrumbs="[['label' => $label, 'url' => route($indexRoute)], ['label' => 'Detail']]"
/>

<section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        @if ($post->image_url)
            <div class="aspect-[16/9] bg-slate-100">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif
        <div class="p-6 sm:p-10">
            <p class="text-base sm:text-lg font-medium text-slate-700 mb-6 pb-6 border-b border-slate-100">{{ $post->excerpt }}</p>
            <div class="text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">{{ $post->body }}</div>
            <div class="mt-8 pt-6 border-t border-slate-100">
                <a href="{{ route($indexRoute) }}" class="text-sm font-semibold text-royal-700 hover:underline">&larr; Kembali ke daftar {{ strtolower($label) }}</a>
            </div>
        </div>
    </article>

    @if ($related->count())
        <div class="mt-12">
            <h2 class="font-display font-bold text-xl text-navy-900 mb-4">{{ $label }} Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($related as $item)
                    <a href="{{ route($showRoute, $item->slug) }}" class="bg-white rounded-xl border border-slate-200 p-4 hover:border-royal-700/50 transition">
                        <div class="text-xs text-slate-500 mb-1">{{ ($item->published_at ?? $item->created_at)->format('d M Y') }}</div>
                        <div class="font-display font-semibold text-sm text-navy-900 leading-snug">{{ $item->title }}</div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
