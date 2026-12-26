@extends('layouts.app')

@section('title', 'Daftar MoU & Perjanjian Kerja Sama')

@section('content')
<x-page-banner
    title="Daftar MoU & Perjanjian Kerja Sama"
    subtitle="Direktori resmi nota kesepahaman (MoU), perjanjian kerja sama (MoA), dan implementation arrangement (IA) dengan mitra nasional maupun internasional."
    :breadcrumbs="[['label' => 'Daftar MoU']]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Filter Bar -->
    <form method="GET" action="{{ route('agreements.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-4">
                <label for="q" class="block text-xs font-semibold text-slate-600 mb-1">Pencarian</label>
                <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Cari mitra, nomor dokumen, bidang..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal-700 focus:ring-2 focus:ring-royal-700/20 outline-none">
            </div>
            <div class="lg:col-span-2">
                <label for="type" class="block text-xs font-semibold text-slate-600 mb-1">Jenis</label>
                <select id="type" name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal-700 outline-none bg-white">
                    <option value="">Semua</option>
                    @foreach (['MoU', 'MoA', 'IA'] as $opt)
                        <option value="{{ $opt }}" @selected($type === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal-700 outline-none bg-white">
                    <option value="">Semua</option>
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="akan_berakhir" @selected($status === 'akan_berakhir')>Akan Berakhir</option>
                    <option value="berakhir" @selected($status === 'berakhir')>Berakhir</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="country" class="block text-xs font-semibold text-slate-600 mb-1">Negara</label>
                <select id="country" name="country" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal-700 outline-none bg-white">
                    <option value="">Semua Negara</option>
                    @foreach ($countries as $c)
                        <option value="{{ $c }}" @selected($country === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
                    Terapkan
                </button>
                <a href="{{ route('agreements.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm font-medium">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Legend & Result Count -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <p class="text-sm text-slate-600">
            Menampilkan <strong class="text-navy-900">{{ $agreements->count() }}</strong> dari <strong class="text-navy-900">{{ $agreements->total() }}</strong> perjanjian.
        </p>
        <div class="flex flex-wrap items-center gap-2 text-xs">
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-semibold">Aktif: {{ $counts['aktif'] }}</span>
            <span class="px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 font-semibold">Akan Berakhir: {{ $counts['akan_berakhir'] }}</span>
            <span class="px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 font-semibold">Berakhir: {{ $counts['berakhir'] }}</span>
        </div>
    </div>

    @if ($agreements->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($agreements as $agreement)
                <x-agreement-card :agreement="$agreement" />
            @endforeach
        </div>
        <div class="mt-8">
            {{ $agreements->links() }}
        </div>
    @else
        <x-empty-state title="Tidak ada perjanjian yang cocok" description="Coba hapus beberapa filter atau gunakan kata kunci lain." />
    @endif
</section>
@endsection
