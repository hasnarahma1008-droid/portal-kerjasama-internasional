@extends('layouts.app')

@section('title', 'Program Pertukaran Internasional')

@section('content')
<x-page-banner
    title="Program Pertukaran Internasional"
    subtitle="Peluang mobilitas akademik inbound dan outbound bagi mahasiswa serta dosen: student exchange, faculty exchange, short course, dan joint degree."
    :breadcrumbs="[['label' => 'Program Pertukaran']]"
/>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form method="GET" action="{{ route('exchanges.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm mb-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-4">
                <label for="q" class="block text-xs font-semibold text-slate-600 mb-1">Pencarian</label>
                <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Cari judul program, kampus, negara..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-royal-700 focus:ring-2 focus:ring-royal-700/20 outline-none">
            </div>
            <div class="lg:col-span-2">
                <label for="direction" class="block text-xs font-semibold text-slate-600 mb-1">Arah</label>
                <select id="direction" name="direction" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua</option>
                    <option value="outbound" @selected($direction === 'outbound')>Outbound</option>
                    <option value="inbound" @selected($direction === 'inbound')>Inbound</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="program_type" class="block text-xs font-semibold text-slate-600 mb-1">Skema</label>
                <select id="program_type" name="program_type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua</option>
                    <option value="student_exchange" @selected($programType === 'student_exchange')>Student Exchange</option>
                    <option value="faculty_exchange" @selected($programType === 'faculty_exchange')>Faculty Exchange</option>
                    <option value="short_course" @selected($programType === 'short_course')>Short Course</option>
                    <option value="joint_degree" @selected($programType === 'joint_degree')>Joint Degree</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">Semua</option>
                    <option value="dibuka" @selected($status === 'dibuka')>Dibuka</option>
                    <option value="segera" @selected($status === 'segera')>Segera</option>
                    <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold transition">
                    Filter
                </button>
                <a href="{{ route('exchanges.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-sm">Reset</a>
            </div>
        </div>
    </form>

    <p class="text-sm text-slate-600 mb-6">
        Menampilkan <strong class="text-navy-900">{{ $programs->count() }}</strong> dari <strong class="text-navy-900">{{ $programs->total() }}</strong> program pertukaran.
    </p>

    @if ($programs->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($programs as $program)
                <x-exchange-card :program="$program" />
            @endforeach
        </div>
        <div class="mt-8">{{ $programs->links() }}</div>
    @else
        <x-empty-state title="Tidak ada program ditemukan" />
    @endif
</section>
@endsection
