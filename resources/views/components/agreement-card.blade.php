@props(['agreement'])

<article class="group bg-white rounded-xl border border-slate-200 hover:border-royal-700/50 hover:shadow-md transition p-5 flex flex-col h-full">
    <div class="flex items-start justify-between gap-2 mb-3">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-navy-900 text-white text-[11px] font-bold tracking-wide">
            {{ $agreement->document_type }}
        </span>
        <x-status-badge :status="$agreement->status" />
    </div>

    <div class="font-mono text-[11px] text-slate-500 tabular-nums mb-1.5 truncate" title="{{ $agreement->document_number }}">
        {{ $agreement->document_number }}
    </div>

    <h3 class="font-display font-bold text-base text-navy-900 group-hover:text-royal-700 transition leading-snug mb-2">
        <a href="{{ route('agreements.show', $agreement->slug) }}">{{ $agreement->partner_name }}</a>
    </h3>

    <p class="text-sm text-slate-600 line-clamp-2 mb-4 flex-1">{{ $agreement->title }}</p>

    <div class="flex flex-wrap gap-1.5 mb-4">
        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium">{{ $agreement->country }}</span>
        <span class="px-2 py-0.5 rounded bg-blue-50 text-royal-700 text-xs font-medium">{{ $agreement->scope_label }}</span>
        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-xs font-medium">{{ $agreement->focus_area }}</span>
    </div>

    <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
        <span class="text-slate-500 tabular-nums">
            {{ $agreement->start_date->format('Y') }} – {{ $agreement->end_date->format('d M Y') }}
        </span>
        <a href="{{ route('agreements.show', $agreement->slug) }}" class="font-semibold text-royal-700 hover:text-navy-900 inline-flex items-center gap-1 whitespace-nowrap">
            Lihat Detail
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</article>
