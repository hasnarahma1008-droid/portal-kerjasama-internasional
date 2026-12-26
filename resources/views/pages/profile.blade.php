@extends('layouts.app')

@section('title', 'Profil, Visi & Misi')

@section('content')
@php
    $leaderPhoto = \App\Support\MediaStorage::url($settings['leader_photo_url'] ?? null);
@endphp

<x-page-banner
    title="Profil, Visi & Misi"
    subtitle="Mengenal peran, kepemimpinan, dan arah strategis Kantor Urusan Internasional & Kerja Sama dalam memperkuat jejaring global."
    :breadcrumbs="[['label' => 'Profil']]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center">
            <div class="font-display font-extrabold text-3xl text-navy-900">{{ $stats['total_agreements'] }}</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Total Perjanjian</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center">
            <div class="font-display font-extrabold text-3xl text-emerald-700">{{ $stats['active_agreements'] }}</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">MoU/MoA Aktif</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center">
            <div class="font-display font-extrabold text-3xl text-royal-700">{{ $stats['partner_countries'] }}</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Negara Mitra</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center">
            <div class="font-display font-extrabold text-3xl text-amber-600">{{ $stats['exchange_programs'] }}</div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1">Program Pertukaran</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-4 bg-slate-100 h-72 lg:h-auto">
            @if ($leaderPhoto)
                <img src="{{ $leaderPhoto }}" alt="{{ $settings['leader_name'] ?? 'Kepala KUI' }}" class="w-full h-full object-cover object-top">
            @endif
        </div>
        <div class="lg:col-span-8 p-6 sm:p-10">
            <div class="text-xs font-bold uppercase tracking-widest text-amber-600 mb-2">Sambutan Pimpinan</div>
            <h2 class="font-display font-bold text-2xl text-navy-900 mb-4">{{ $settings['leader_name'] ?? 'Kepala KUI' }}</h2>
            <p class="text-sm text-royal-700 font-medium mb-4">{{ $settings['leader_title'] ?? '' }}</p>
            <p class="text-slate-600 leading-relaxed">{{ $settings['leader_greeting'] ?? '' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-navy-900 text-white rounded-2xl p-6 sm:p-8">
            <h2 class="font-display font-bold text-2xl mb-4 text-amber-400">Visi</h2>
            <p class="text-slate-100 leading-relaxed">{{ $settings['vision'] ?? '' }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <h2 class="font-display font-bold text-2xl text-navy-900 mb-4">Misi</h2>
            <ol class="space-y-3">
                @foreach ($missions as $idx => $mission)
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-md bg-navy-900 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">{{ $idx + 1 }}</span>
                        <span class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $mission }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
@endsection
