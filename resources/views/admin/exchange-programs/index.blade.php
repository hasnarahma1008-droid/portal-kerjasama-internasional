@extends('layouts.admin')

@section('title', 'Kelola Program Pertukaran')
@section('header', 'Manajemen Program Pertukaran')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Kelola peluang mobilitas inbound dan outbound mahasiswa serta dosen.</p>
        <a href="{{ route('admin.exchange-programs.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
            + Tambah Program
        </a>
    </div>

    <form method="GET" action="{{ route('admin.exchange-programs.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari program, kampus, negara..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none">
        <select name="direction" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Arah</option>
            <option value="outbound" @selected($direction === 'outbound')>Outbound</option>
            <option value="inbound" @selected($direction === 'inbound')>Inbound</option>
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="dibuka" @selected($status === 'dibuka')>Dibuka</option>
            <option value="segera" @selected($status === 'segera')>Segera</option>
            <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Program &amp; Mitra</th>
                        <th class="px-4 py-3">Arah</th>
                        <th class="px-4 py-3">Kuota</th>
                        <th class="px-4 py-3">Tenggat</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($programs as $program)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-navy-900">{{ $program->title }}</div>
                                <div class="text-xs text-slate-500">{{ $program->partner_university }} &bull; {{ $program->country }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-xs font-semibold">{{ $program->direction_label }}</td>
                            <td class="px-4 py-3.5 tabular-nums">{{ $program->quota }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 tabular-nums whitespace-nowrap">{{ $program->deadline_date ? $program->deadline_date->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$program->status" :label="$program->status_label" /></td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('exchanges.show', $program->slug) }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-navy-900 mr-2">Lihat</a>
                                <a href="{{ route('admin.exchange-programs.edit', $program) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                <form action="{{ route('admin.exchange-programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program pertukaran ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada program pertukaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $programs->links() }}
</div>
@endsection
