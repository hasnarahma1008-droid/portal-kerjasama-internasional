@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('header', 'Manajemen Berita & Pengumuman')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Kelola publikasi berita kegiatan dan pengumuman resmi KUI.</p>
        <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
            + Tambah Publikasi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.posts.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul publikasi..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Kategori</option>
            <option value="berita" @selected($category === 'berita')>Berita</option>
            <option value="pengumuman" @selected($category === 'pengumuman')>Pengumuman</option>
        </select>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Terbit</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Judul</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3.5 font-semibold text-navy-900">{{ $post->title }}</td>
                            <td class="px-4 py-3.5 text-xs font-semibold">{{ $post->category_label }}</td>
                            <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ ($post->published_at ?? $post->created_at)->format('d M Y') }}</td>
                            <td class="px-4 py-3.5"><x-status-badge :status="$post->status" /></td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs font-semibold text-royal-700 hover:underline mr-2">Edit</a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus publikasi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada publikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $posts->links() }}
</div>
@endsection
