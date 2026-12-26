@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
<x-page-banner
    title="Fasilitas Layanan Internasional"
    subtitle="Sarana pendukung delegasi mitra, konsultasi mobilitas luar negeri, uji kompetensi bahasa, dan hunian mahasiswa pertukaran."
    :breadcrumbs="[['label' => 'Fasilitas']]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="GET" action="{{ route('facilities.index') }}" class="bg-white rounded-xl border border-slate-200 p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama fasilitas, kategori, atau lokasi..."
               class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm outline-none focus:border-royal-700">
        <button type="submit" class="px-5 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Cari</button>
    </form>

    @if ($facilities->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($facilities as $facility)
                <article class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col">
                    @if ($facility->image_url)
                        <div class="aspect-[16/10] bg-slate-100">
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-full h-full object-cover" loading="lazy">
                        </div>
                    @endif
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs font-semibold text-amber-700 mb-1">{{ $facility->category }}</div>
                        <h3 class="font-display font-bold text-lg text-navy-900 mb-2">{{ $facility->name }}</h3>
                        <p class="text-sm text-slate-600 mb-4 flex-1">{{ $facility->description }}</p>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ $facility->location }}</span>
                            <span class="font-semibold text-navy-900">{{ $facility->capacity ?: '-' }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-8">{{ $facilities->links() }}</div>
    @else
        <x-empty-state title="Fasilitas tidak ditemukan" />
    @endif
</section>
@endsection
