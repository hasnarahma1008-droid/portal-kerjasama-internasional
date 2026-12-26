@extends('layouts.app')

@section('title', '403 — Akses Ditolak')

@section('content')
<section class="max-w-2xl mx-auto px-4 py-20 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-rose-100 text-rose-700 font-display font-extrabold text-2xl mb-6">
        403
    </div>
    <h1 class="font-display font-bold text-3xl text-navy-900 mb-3">Akses Ditolak</h1>
    <p class="text-slate-600 mb-8">
        {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki hak akses untuk membuka halaman atau menjalankan tindakan ini.' }}
    </p>
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        @auth
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-lg bg-navy-900 text-white text-sm font-semibold hover:bg-royal-700 transition">
                Kembali ke Dashboard
            </a>
        @endauth
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-navy-900 text-sm font-semibold hover:bg-slate-100 transition">
            Ke Beranda Portal
        </a>
    </div>
</section>
@endsection
