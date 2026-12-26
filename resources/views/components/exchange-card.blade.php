@props(['program'])

<article class="group bg-white rounded-xl border border-slate-200 hover:border-royal-700/50 hover:shadow-md transition overflow-hidden flex flex-col h-full">
    <div class="relative aspect-[16/10] bg-navy-900 overflow-hidden">
        @if ($program->image_url)
            <img src="{{ $program->image_url }}" alt="{{ $program->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
        @else
            <div class="w-full h-full bg-gradient-to-br from-navy-900 to-royal-700 flex items-center justify-center text-white/60 font-display font-bold text-lg">
                {{ $program->country }}
            </div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/60 via-transparent to-transparent"></div>
        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $program->direction === 'outbound' ? 'bg-amber-600 text-white' : 'bg-white text-navy-900' }}">
                {{ $program->direction_label }}
            </span>
        </div>
        <div class="absolute top-3 right-3">
            <x-status-badge :status="$program->status" :label="$program->status_label" />
        </div>
        <div class="absolute bottom-2.5 left-3 right-3 text-xs font-medium text-white/95 truncate">
            {{ $program->program_type_label }} &bull; {{ $program->country }}
        </div>
    </div>

    <div class="p-5 flex flex-col flex-1">
        <div class="text-xs font-semibold text-royal-700 mb-1 truncate">{{ $program->partner_university }}</div>
        <h3 class="font-display font-bold text-base text-navy-900 group-hover:text-royal-700 transition leading-snug mb-2">
            <a href="{{ route('exchanges.show', $program->slug) }}">{{ $program->title }}</a>
        </h3>
        <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $program->excerpt }}</p>

        <div class="grid grid-cols-2 gap-2 p-3 rounded-lg bg-slate-50 border border-slate-100 text-xs mb-4">
            <div>
                <div class="text-slate-500">Kuota</div>
                <div class="font-semibold text-navy-900">{{ $program->quota }} peserta</div>
            </div>
            <div>
                <div class="text-slate-500">Tenggat</div>
                <div class="font-semibold text-navy-900 tabular-nums">{{ $program->deadline_date ? $program->deadline_date->format('d M Y') : 'TBA' }}</div>
            </div>
        </div>

        <a href="{{ route('exchanges.show', $program->slug) }}" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
            Lihat Program
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
