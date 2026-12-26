@extends('layouts.app')

@section('title', $agreement->partner_name . ' — Detail MoU')

@section('content')
<x-page-banner
    :title="$agreement->title"
    :subtitle="$agreement->partner_name . ' • ' . $agreement->country"
    :breadcrumbs="[
        ['label' => 'Daftar MoU', 'url' => route('agreements.index')],
        ['label' => $agreement->document_number],
    ]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-2.5 py-0.5 rounded bg-navy-900 text-white text-xs font-bold">{{ $agreement->document_type }}</span>
                    <x-status-badge :status="$agreement->status" />
                    <span class="px-2.5 py-0.5 rounded bg-blue-50 text-royal-700 text-xs font-semibold">{{ $agreement->scope_label }}</span>
                    <span class="px-2.5 py-0.5 rounded bg-amber-50 text-amber-800 text-xs font-semibold">{{ $agreement->focus_area }}</span>
                </div>

                @if ($agreement->image_url)
                    <div class="aspect-[16/9] rounded-xl overflow-hidden bg-slate-100 mb-6">
                        <img src="{{ $agreement->image_url }}" alt="{{ $agreement->partner_name }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <h2 class="font-display font-bold text-xl text-navy-900 mb-3">Ringkasan Kerja Sama</h2>
                <div class="text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">{{ $agreement->summary }}</div>

                @if ($agreement->document_url)
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <a href="{{ $agreement->document_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-royal-700 hover:bg-navy-900 text-white text-sm font-semibold transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                            Lihat Dokumen / Lampiran
                        </a>
                    </div>
                @endif
            </div>

            @if ($agreement->exchangePrograms->count())
                <div>
                    <h2 class="font-display font-bold text-xl text-navy-900 mb-4">Program Pertukaran Terkait</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        @foreach ($agreement->exchangePrograms as $program)
                            <x-exchange-card :program="$program" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-display font-bold text-base text-navy-900 mb-4">Metadata Perjanjian</h3>
                <dl class="space-y-3.5 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Nomor Dokumen</dt>
                        <dd class="font-mono font-semibold text-navy-900 break-all">{{ $agreement->document_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Mitra Institusi</dt>
                        <dd class="font-semibold text-slate-800">{{ $agreement->partner_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Negara</dt>
                        <dd class="font-medium text-slate-800">{{ $agreement->country }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Tanggal Penandatanganan</dt>
                        <dd class="font-medium text-slate-800">{{ $agreement->signed_date ? $agreement->signed_date->format('d M Y') : '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Masa Berlaku</dt>
                        <dd class="font-medium text-slate-800">{{ $agreement->start_date->format('d M Y') }} – {{ $agreement->end_date->format('d M Y') }}</dd>
                    </div>
                </dl>
                <div class="mt-6 pt-4 border-t border-slate-100">
                    <a href="{{ route('agreements.index') }}" class="text-sm font-semibold text-royal-700 hover:underline">&larr; Kembali ke Daftar MoU</a>
                </div>
            </div>
        </aside>
    </div>

    @if ($relatedAgreements->count())
        <div class="mt-14">
            <h2 class="font-display font-bold text-xl text-navy-900 mb-5">Perjanjian Terkait Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($relatedAgreements as $related)
                    <x-agreement-card :agreement="$related" />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
