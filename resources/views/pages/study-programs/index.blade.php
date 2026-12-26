@extends('layouts.app')

@section('title', 'Program Studi')

@section('content')
<x-page-banner
    title="Program Studi"
    subtitle="Daftar program studi yang aktif berpartisipasi dalam kemitraan industri, riset bersama, dan pertukaran mahasiswa internasional."
    :breadcrumbs="[['label' => 'Program Studi']]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="GET" action="{{ route('study-programs.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau kode program studi..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm outline-none focus:border-royal-700">
        <select name="degree" class="rounded-lg border border-slate-300 px-3.5 py-2 text-sm bg-white">
            <option value="">Semua Jenjang</option>
            @foreach (['D3', 'D4', 'S1', 'S2'] as $deg)
                <option value="{{ $deg }}" @selected($degree === $deg)>{{ $deg }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Terapkan</button>
    </form>

    @if ($programs->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($programs as $program)
                <article class="bg-white rounded-xl border border-slate-200 hover:shadow-md transition overflow-hidden flex flex-col">
                    @if ($program->image_url)
                        <div class="aspect-[16/9] bg-slate-100">
                            <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    @endif
                    <div class="p-5 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2 py-0.5 rounded bg-navy-900 text-white text-xs font-bold">{{ $program->degree }} &bull; {{ $program->code }}</span>
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-xs font-semibold">{{ $program->accreditation }}</span>
                        </div>
                        <h3 class="font-display font-bold text-lg text-navy-900 mb-2">
                            <a href="{{ route('study-programs.show', $program->slug) }}" class="hover:text-royal-700">{{ $program->name }}</a>
                        </h3>
                        <p class="text-sm text-slate-600 line-clamp-3 flex-1">{{ $program->excerpt }}</p>
                        <a href="{{ route('study-programs.show', $program->slug) }}" class="mt-4 text-sm font-semibold text-royal-700 hover:underline">Lihat detail &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $programs->links() }}</div>
    @else
        <x-empty-state title="Program studi tidak ditemukan" />
    @endif
</section>
@endsection
