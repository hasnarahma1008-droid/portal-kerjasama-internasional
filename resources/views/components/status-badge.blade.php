@props(['status', 'label' => null])

@php
    $styles = match ($status) {
        'aktif', 'dibuka', 'published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'akan_berakhir', 'segera', 'draft' => 'bg-amber-50 text-amber-800 border-amber-200',
        'berakhir', 'ditutup' => 'bg-rose-50 text-rose-700 border-rose-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $text = $label ?? match ($status) {
        'aktif' => 'Aktif',
        'akan_berakhir' => 'Akan Berakhir',
        'berakhir' => 'Berakhir',
        'dibuka' => 'Dibuka',
        'segera' => 'Segera',
        'ditutup' => 'Ditutup',
        'published' => 'Terbit',
        'draft' => 'Draft',
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border whitespace-nowrap $styles"]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $text }}
</span>
