@extends('layouts.admin')

@section('title', 'Kelola Program Studi')
@section('header', 'Manajemen Program Studi')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Modul khusus Admin — kelola daftar program studi pada portal.</p>
        <a href="{{ route('admin.study-programs.create') }}" class="px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">+ Tambah Program Studi</a>
    </div>

    <form method="GET" action="{{ route('admin.study-programs.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kode prodi..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Cari</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Program Studi</th>
                        <th class="px-4 py-3">Jenjang</th>
                        <th class="px-4 py-3">Akreditasi</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($programs as $sp)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-mono text-xs">{{ $sp->code }}</td>
                            <td class="px-4 py-3.5 font-semibold text-navy-900">{{ $sp->name }}</td>
                            <td class="px-4 py-3.5">{{ $sp->degree }}</td>
                            <td class="px-4 py-3.5">{{ $sp->accreditation }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.study-programs.edit', $sp) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                <form action="{{ route('admin.study-programs.destroy', $sp) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $programs->links() }}
</div>
@endsection
