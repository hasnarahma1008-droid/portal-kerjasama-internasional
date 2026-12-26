@extends('layouts.admin')

@section('title', 'Kelola Fasilitas')
@section('header', 'Manajemen Fasilitas')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Modul khusus Admin — kelola fasilitas pendukung layanan internasional.</p>
        <a href="{{ route('admin.facilities.create') }}" class="px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">+ Tambah Fasilitas</a>
    </div>

    <form method="GET" action="{{ route('admin.facilities.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau lokasi..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Cari</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama Fasilitas</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Kapasitas</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($facilities as $facility)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-navy-900">{{ $facility->name }}</td>
                            <td class="px-4 py-3.5 text-xs">{{ $facility->category }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $facility->location }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $facility->capacity ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada fasilitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $facilities->links() }}
</div>
@endsection
