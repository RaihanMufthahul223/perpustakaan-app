@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-8">
        <div class="mb-7">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Buat Akun Pengelola</h2>
            <p class="mt-1.5 text-sm text-slate-500">Daftarkan akun admin perpustakaan atau kepala sekolah.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                <input
                    id="nama_lengkap"
                    name="nama_lengkap"
                    type="text"
                    value="{{ old('nama_lengkap') }}"
                    placeholder="Contoh: Ahmad Fauzi"
                    autocomplete="name"
                    autofocus
                    required
                    @class([
                        'form-input',
                        'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/10' => $errors->has('nama_lengkap'),
                    ])
                >
                @error('nama_lengkap')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="username" class="form-label">Username <span class="text-red-500">*</span></label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    placeholder="Contoh: admin.perpus"
                    autocomplete="username"
                    required
                    @class([
                        'form-input',
                        'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/10' => $errors->has('username'),
                    ])
                >
                <p class="mt-1.5 text-[11px] text-slate-400">Huruf, angka, titik, tanda hubung, dan garis bawah.</p>
                @error('username')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role" class="form-label">Peran Pengguna <span class="text-red-500">*</span></label>
                <div class="relative">
                    <select
                        id="role"
                        name="role"
                        required
                        @class([
                            'form-select pr-10',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/10' => $errors->has('role'),
                        ])
                    >
                        <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin Perpustakaan</option>
                        <option value="kepsek" @selected(old('role') === 'kepsek')>Kepala Sekolah</option>
                    </select>
                    <svg class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </div>
                @error('role')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="form-label">Kata Sandi <span class="text-red-500">*</span></label>
                <div class="relative">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                        @class([
                            'form-input pr-11',
                            'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/10' => $errors->has('password'),
                        ])
                    >
                    <button
                        type="button"
                        data-password-toggle="password"
                        aria-label="Tampilkan kata sandi"
                        class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-slate-400 transition hover:text-slate-600 focus:outline-none focus-visible:text-indigo-600"
                    >
                        <svg data-eye-open class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg data-eye-closed class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </button>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Minimal 8 karakter, mengandung huruf dan angka.</p>
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="text-red-500">*</span></label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Ulangi kata sandi"
                    autocomplete="new-password"
                    required
                    class="form-input"
                >
            </div>

            <button type="submit" class="btn-primary !mt-6">
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                </svg>
                Daftar Sekarang
            </button>
        </form>

        <div class="mt-6 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700">Masuk di sini</a>
        </div>
    </div>
@endsection
