@extends('layouts.admin')

@php $isEdit = $user->exists; @endphp

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('header', $isEdit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')

@section('content')
<form action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
      method="POST" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-5 max-w-2xl">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Peran (Role) *</label>
        <select name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
            <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor (Konten, MoU &amp; Pertukaran)</option>
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (Akses Penuh)</option>
        </select>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi {{ $isEdit ? '(kosongkan jika tetap)' : '*' }}</label>
            <input type="password" name="password" {{ $isEdit ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi {{ $isEdit ? '' : '*' }}</label>
            <input type="password" name="password_confirmation" {{ $isEdit ? '' : 'required' }} class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        </div>
    </div>

    <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-navy-900 hover:bg-royal-700 text-white text-sm font-semibold">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm">Batal</a>
    </div>
</form>
@endsection
