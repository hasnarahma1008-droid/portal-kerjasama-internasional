@extends('layouts.app')

@section('title', $program->name)

@section('content')
<x-page-banner
    :title="$program->name"
    :subtitle="$program->degree . ' • Kode ' . $program->code . ' • Akreditasi ' . $program->accreditation"
    :breadcrumbs="[['label' => 'Program Studi', 'url' => route('study-programs.index')], ['label' => $program->code]]"
/>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        @if ($program->image_url)
            <div class="aspect-[16/8] bg-slate-100">
                <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
            </div>
        @endif
        <div class="p-6 sm:p-10 space-y-5">
            @if ($program->coordinator)
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 text-sm text-slate-700">
                    <span class="font-semibold text-navy-900">Koordinator:</span> {{ $program->coordinator }}
                </div>
            @endif
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $program->description }}</p>
            <div class="pt-4 border-t border-slate-100">
                <a href="{{ route('study-programs.index') }}" class="text-sm font-semibold text-royal-700 hover:underline">&larr; Kembali ke Program Studi</a>
            </div>
        </div>
    </div>
</section>
@endsection
