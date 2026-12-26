@props(['title' => 'Data tidak ditemukan', 'description' => 'Coba ubah kata kunci pencarian atau filter yang digunakan.'])

<div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center">
    <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
    </div>
    <h3 class="font-display font-bold text-base text-navy-900 mb-1">{{ $title }}</h3>
    <p class="text-sm text-slate-500">{{ $description }}</p>
</div>
