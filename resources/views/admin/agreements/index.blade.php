@extends('layouts.admin')

@section('title', 'Kelola Daftar MoU')
@section('header', 'Manajemen Daftar MoU / MoA / IA')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Kelola arsip nota kesepahaman dan perjanjian kerja sama institusi.</p>
        <a href="{{ route('admin.agreements.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
            + Tambah MoU
        </a>
    </div>

    <form method="GET" action="{{ route('admin.agreements.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor, mitra, judul, negara..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-royal-700">
        <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Jenis</option>
            @foreach (['MoU', 'MoA', 'IA'] as $t)
                <option value="{{ $t }}" @selected($type === $t)>{{ $t }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="akan_berakhir" @selected($status === 'akan_berakhir')>Akan Berakhir</option>
            <option value="berakhir" @selected($status === 'berakhir')>Berakhir</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Dokumen &amp; Mitra</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Negara</th>
                        <th class="px-4 py-3">Masa Berlaku</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($agreements as $agreement)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-navy-900">{{ $agreement->partner_name }}</div>
                                <div class="font-mono text-xs text-slate-500">{{ $agreement->document_number }}</div>
                            </td>
                            <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded bg-slate-100 font-semibold text-xs">{{ $agreement->document_type }}</span></td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $agreement->country }}</td>
                            <td class="px-4 py-3.5 text-slate-600 text-xs tabular-nums whitespace-nowrap">{{ $agreement->start_date->format('d M Y') }} – {{ $agreement->end_date->format('d M Y') }}</td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$agreement->status" /></td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('agreements.show', $agreement->slug) }}" target="_blank" class="text-xs font-semibold text-slate-600 hover:text-navy-900 mr-2">Lihat</a>
                                <a href="{{ route('admin.agreements.edit', $agreement) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                <form action="{{ route('admin.agreements.destroy', $agreement) }}" method="POST" class="inline" onsubmit="return confirm('Hapus perjanjian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data perjanjian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $agreements->links() }}
</div>
@endsection
