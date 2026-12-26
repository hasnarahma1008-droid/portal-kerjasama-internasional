<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — {{ $siteSettings['site_tagline'] ?? 'Portal Kerja Sama dan Internasional' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-navy-900 text-white font-display font-extrabold text-base flex items-center justify-center shadow">
                    {{ $siteSettings['site_short_name'] ?? 'KUI' }}
                </div>
                <div class="text-left leading-tight">
                    <div class="font-display font-bold text-lg text-navy-900">Kerja Sama &amp; Internasional</div>
                    <div class="text-xs text-slate-500">Panel Pengelolaan Konten &amp; MoU</div>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h1 class="font-display font-bold text-xl text-navy-900 mb-1">Masuk ke Panel Admin</h1>
            <p class="text-sm text-slate-500 mb-6">Gunakan akun Admin atau Editor yang terdaftar.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-royal-700 focus:ring-2 focus:ring-royal-700/20 outline-none"
                           placeholder="nama@kui.ac.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-royal-700 focus:ring-2 focus:ring-royal-700/20 outline-none"
                           placeholder="••••••••">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-royal-700 focus:ring-royal-700">
                    Ingat sesi login saya
                </label>

                <button type="submit" class="w-full py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white font-semibold text-sm transition shadow-sm">
                    Masuk
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <a href="{{ route('home') }}" class="text-sm font-medium text-royal-700 hover:underline">&larr; Kembali ke Beranda Portal</a>
            </div>
        </div>
    </div>
</body>
</html>
