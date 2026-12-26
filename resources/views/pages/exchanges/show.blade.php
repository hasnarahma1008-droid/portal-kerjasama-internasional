@extends('layouts.app')

@section('title', $program->title)

@section('content')
<x-page-banner
    :title="$program->title"
    :subtitle="$program->partner_university . ' • ' . $program->country"
    :breadcrumbs="[
        ['label' => 'Program Pertukaran', 'url' => route('exchanges.index')],
        ['label' => $program->country],
    ]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                @if ($program->image_url)
                    <div class="aspect-[16/9] bg-slate-100">
                        <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $program->direction === 'outbound' ? 'bg-amber-600 text-white' : 'bg-navy-900 text-white' }}">
                            {{ $program->direction_label }}
                        </span>
                        <x-status-badge :status="$program->status" :label="$program->status_label" />
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-royal-700 text-xs font-semibold">{{ $program->program_type_label }}</span>
                    </div>

                    <div>
                        <h2 class="font-display font-bold text-xl text-navy-900 mb-2">Deskripsi Program</h2>
                        <p class="text-slate-700 leading-relaxed whitespace-pre-line text-sm sm:text-base">{{ $program->description }}</p>
                    </div>

                    @if (count($requirementsList))
                        <div>
                            <h2 class="font-display font-bold text-xl text-navy-900 mb-3">Persyaratan Umum</h2>
                            <ul class="space-y-2.5">
                                @foreach ($requirementsList as $req)
                                    <li class="flex items-start gap-2.5 text-sm sm:text-base text-slate-700">
                                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $req }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h3 class="font-display font-bold text-base text-navy-900 mb-4">Informasi Pendaftaran</h3>
                <dl class="space-y-3.5 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Mitra Tujuan</dt>
                        <dd class="font-semibold text-navy-900">{{ $program->partner_university }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Negara</dt>
                        <dd class="font-medium text-slate-800">{{ $program->country }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Periode</dt>
                        <dd class="font-medium text-slate-800">{{ $program->semester_period }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Kuota</dt>
                        <dd class="font-semibold text-slate-800">{{ $program->quota }} peserta</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Batas Pendaftaran</dt>
                        <dd class="font-semibold text-amber-700">{{ $program->deadline_date ? $program->deadline_date->format('d M Y') : 'Akan diumumkan' }}</dd>
                    </div>
                </dl>

                @if ($program->registration_url && $program->status === 'dibuka')
                    <a href="{{ $program->registration_url }}" target="_blank" rel="noopener"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold text-sm transition">
                        Daftar / Panduan Resmi &rarr;
                    </a>
                @endif

                @if ($program->agreement)
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <div class="text-xs text-slate-500 mb-1">Dasar Kerja Sama</div>
                        <a href="{{ route('agreements.show', $program->agreement->slug) }}" class="text-sm font-semibold text-royal-700 hover:underline">
                            {{ $program->agreement->document_number }} — {{ $program->agreement->partner_name }}
                        </a>
                    </div>
                @endif
            </div>
        </aside>
    </div>

    @if ($relatedPrograms->count())
        <div class="mt-14">
            <h2 class="font-display font-bold text-xl text-navy-900 mb-5">Program Pertukaran Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedPrograms as $rel)
                    <x-exchange-card :program="$rel" />
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
