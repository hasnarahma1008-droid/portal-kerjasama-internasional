@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna (Khusus Admin)')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Kelola akun dan peran (<code class="text-xs bg-slate-200 px-1.5 py-0.5 rounded">admin</code> / <code class="text-xs bg-slate-200 px-1.5 py-0.5 rounded">editor</code>). Editor akan ditolak (403) pada halaman ini.</p>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">+ Tambah Pengguna</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Role</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
            <option value="editor" @selected($role === 'editor')>Editor</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Peran</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-navy-900">{{ $user->name }}</td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $user->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $users->links() }}
</div>
@endsection
