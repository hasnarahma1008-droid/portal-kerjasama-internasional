@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Overview')

@section('content')
<div class="space-y-6">
    <div class="bg-navy-900 text-white rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-amber-400 mb-1">Selamat Datang</p>
            <h2 class="font-display font-bold text-xl sm:text-2xl">{{ auth()->user()->name }}</h2>
            <p class="text-sm text-slate-300 mt-1">
                Peran Anda: <strong class="text-white">{{ auth()->user()->isAdmin() ? 'Administrator (Akses Penuh)' : 'Editor (Konten, MoU & Program Pertukaran)' }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.agreements.create') }}" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold transition">+ Tambah MoU</a>
            <a href="{{ route('admin.exchange-programs.create') }}" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition">+ Program Pertukaran</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold text-slate-500">MoU Aktif</div>
            <div class="font-display font-extrabold text-3xl text-emerald-700 mt-1 tabular-nums">{{ $stats['active_agreements'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold text-slate-500">Akan Berakhir</div>
            <div class="font-display font-extrabold text-3xl text-amber-600 mt-1 tabular-nums">{{ $stats['expiring_agreements'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold text-slate-500">Program Dibuka</div>
            <div class="font-display font-extrabold text-3xl text-royal-700 mt-1 tabular-nums">{{ $stats['open_exchanges'] }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-semibold text-slate-500">Total Publikasi</div>
            <div class="font-display font-extrabold text-3xl text-navy-900 mt-1 tabular-nums">{{ $stats['total_posts'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-display font-bold text-base text-navy-900">Daftar MoU Terbaru</h3>
                <a href="{{ route('admin.agreements.index') }}" class="text-xs font-semibold text-royal-700 hover:underline">Kelola semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                        <tr>
                            <th class="px-5 py-3">Mitra &amp; Nomor</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Negara</th>
                            <th class="px-4 py-3">Berakhir</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentAgreements as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3">
                                    <div class="font-semibold text-navy-900">{{ $item->partner_name }}</div>
                                    <div class="font-mono text-[11px] text-slate-500">{{ $item->document_number }}</div>
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $item->document_type }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->country }}</td>
                                <td class="px-4 py-3 text-slate-600 tabular-nums whitespace-nowrap">{{ $item->end_date->format('d M Y') }}</td>
                                <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-8 text-center text-slate-500">Belum ada data MoU.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="xl:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-display font-bold text-base text-navy-900">Tenggat Pertukaran</h3>
                    <a href="{{ route('admin.exchange-programs.index') }}" class="text-xs font-semibold text-royal-700 hover:underline">Semua</a>
                </div>
                <div class="space-y-3">
                    @forelse ($upcomingExchanges as $ex)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-semibold text-royal-700">{{ $ex->country }}</span>
                                <x-status-badge :status="$ex->status" :label="$ex->status_label" />
                            </div>
                            <div class="text-sm font-semibold text-navy-900 line-clamp-1">{{ $ex->title }}</div>
                            <div class="text-xs text-slate-500 mt-1">Tenggat: {{ $ex->deadline_date ? $ex->deadline_date->format('d M Y') : 'TBA' }} &bull; Kuota {{ $ex->quota }}</div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Tidak ada program aktif.</p>
                    @endforelse
                </div>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="bg-white rounded-2xl border border-slate-200 p-5">
                    <h3 class="font-display font-bold text-base text-navy-900 mb-3">Ringkasan Sistem</h3>
                    <div class="space-y-2 text-sm text-slate-600">
                        <div class="flex justify-between"><span>Program Studi</span><strong class="text-navy-900">{{ $stats['study_programs'] }}</strong></div>
                        <div class="flex justify-between"><span>Fasilitas</span><strong class="text-navy-900">{{ $stats['facilities'] }}</strong></div>
                        <div class="flex justify-between"><span>Pengguna Terdaftar</span><strong class="text-navy-900">{{ $stats['users'] }}</strong></div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
