<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', ($siteSettings['site_tagline'] ?? 'Portal Kerja Sama dan Internasional')) — {{ $siteSettings['site_short_name'] ?? 'KUI' }}</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['hero_subtitle'] ?? 'Portal resmi kerja sama, daftar MoU, dan program pertukaran internasional.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-slate-900 overflow-x-clip">
    <header x-data="{ open: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-[72px] gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-navy-900 text-white flex items-center justify-center font-display font-extrabold text-sm tracking-tight shadow-sm group-hover:bg-royal-700 transition">
                        {{ $siteSettings['site_short_name'] ?? 'KUI' }}
                    </div>
                    <div class="min-w-0 leading-tight">
                        <div class="font-display font-bold text-sm sm:text-base text-navy-900 truncate">Kerja Sama & Internasional</div>
                        <div class="text-[11px] text-slate-500 hidden sm:block truncate">{{ $siteSettings['site_name'] ?? 'Kantor Urusan Internasional' }}</div>
                    </div>
                </a>

                <nav class="hidden xl:flex items-center gap-1 text-sm font-medium">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                            ['label' => 'Profil', 'route' => 'profile', 'active' => request()->routeIs('profile')],
                            ['label' => 'Daftar MoU', 'route' => 'agreements.index', 'active' => request()->routeIs('agreements.*')],
                            ['label' => 'Pertukaran', 'route' => 'exchanges.index', 'active' => request()->routeIs('exchanges.*')],
                            ['label' => 'Berita', 'route' => 'news.index', 'active' => request()->routeIs('news.*')],
                            ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => request()->routeIs('announcements.*')],
                            ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => request()->routeIs('study-programs.*')],
                            ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => request()->routeIs('facilities.*')],
                        ];
                    @endphp
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-lg transition whitespace-nowrap {{ $item['active'] ? 'bg-navy-900/5 text-royal-700 font-semibold' : 'text-slate-600 hover:text-navy-900 hover:bg-slate-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 text-navy-900 text-sm font-semibold hover:border-navy-900 hover:bg-slate-50 transition">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                            Login Admin
                        </a>
                    @endauth

                    <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Buka menu navigasi"
                            class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-slate-200 text-navy-900 hover:bg-slate-100 transition">
                        <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        <svg x-show="open" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="open" x-cloak x-transition class="xl:hidden border-t border-slate-200 bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 py-4 space-y-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ $item['active'] ? 'bg-blue-50 text-royal-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="pt-3 mt-3 border-t border-slate-200">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold">
                            Buka Panel Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4" x-data="{ show: true }" x-show="show">
            <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span>{{ session('success') }}</span>
                <button type="button" @click="show = false" class="text-emerald-700 hover:text-emerald-900 font-semibold">&times;</button>
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-navy-900 text-slate-200 mt-16 border-t border-navy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-600 text-white flex items-center justify-center font-display font-extrabold text-sm">
                            {{ $siteSettings['site_short_name'] ?? 'KUI' }}
                        </div>
                        <div>
                            <div class="font-display font-bold text-white text-base">{{ $siteSettings['site_name'] ?? 'Kantor Urusan Internasional & Kerja Sama' }}</div>
                            <div class="text-xs text-slate-400">{{ $siteSettings['site_tagline'] ?? 'Portal Kerja Sama dan Internasional' }}</div>
                        </div>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed max-w-lg">
                        {{ $siteSettings['footer_about'] ?? 'Mengelola kemitraan institusional, implementasi MoU/MoA/IA, serta mobilitas akademik internasional.' }}
                    </p>
                </div>

                <div>
                    <h3 class="font-display font-semibold text-white text-sm uppercase tracking-wider mb-4">Navigasi Cepat</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="{{ route('agreements.index') }}" class="hover:text-amber-400 transition">Daftar MoU &amp; MoA</a></li>
                        <li><a href="{{ route('exchanges.index') }}" class="hover:text-amber-400 transition">Program Pertukaran</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-amber-400 transition">Berita Terkini</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="hover:text-amber-400 transition">Pengumuman</a></li>
                        <li><a href="{{ route('study-programs.index') }}" class="hover:text-amber-400 transition">Program Studi</a></li>
                        <li><a href="{{ route('facilities.index') }}" class="hover:text-amber-400 transition">Fasilitas Kampus</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-display font-semibold text-white text-sm uppercase tracking-wider mb-4">Kontak &amp; Layanan</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 mt-0.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            <span>{{ $siteSettings['contact_address'] ?? 'Gedung Rektorat Lt. 2' }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            <span>{{ $siteSettings['contact_email'] ?? 'kui@kampus.ac.id' }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                            <span>{{ $siteSettings['contact_phone'] ?? '+62 511 3305 018' }}</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $siteSettings['service_hours'] ?? 'Senin – Jumat, 08.00 – 16.00 WITA' }}</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'Kantor Urusan Internasional & Kerja Sama' }}. Seluruh hak cipta dilindungi.</p>
                <p>Project 29 — Praktik Web (Hasna Rahma / C030325123)</p>
            </div>
        </div>
    </footer>
</body>
</html>
