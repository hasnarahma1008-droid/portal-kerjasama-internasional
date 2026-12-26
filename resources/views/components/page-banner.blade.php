@props(['title', 'subtitle' => null, 'breadcrumbs' => []])

<section class="bg-navy-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,#60a5fa,transparent_50%),radial-gradient(circle_at_bottom_left,#d97706,transparent_45%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        @if (count($breadcrumbs))
            <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-300 mb-4" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-amber-400 transition">Beranda</a>
                @foreach ($breadcrumbs as $crumb)
                    <span class="text-slate-500">/</span>
                    @if (!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-amber-400 transition">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-white font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1 class="font-display font-extrabold text-2xl sm:text-4xl tracking-tight text-white max-w-3xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-3 text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">{{ $subtitle }}</p>
        @endif
    </div>
</section>
