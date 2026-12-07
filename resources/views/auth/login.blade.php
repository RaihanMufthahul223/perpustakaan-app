@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white p-7 shadow-xl shadow-slate-900/5 sm:p-8">
        <div class="mb-7">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Masuk ke Akun</h2>
            <p class="mt-1.5 text-sm text-slate-500">Khusus pengelola perpustakaan dan sarpras.</p>
        </div>

        @if (session('status'))
            <div class="mb-5 flex items-start gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-sm text-emerald-800">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="form-label">Username <span class="text-red-500">*</span></label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    autocomplete="username"
                    autofocus
                    required
                    @class([
                        'form-input',
                        'border-red-300 bg-red-50/40 focus:border-red-500 focus:ring-red-500/10' => $errors->has('username'),
                    ])
                >
                @error('username')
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
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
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
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between gap-3">
                <label for="remember" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    >
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn-primary">
                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                </svg>
                Masuk
            </button>
        </form>

        <div class="mt-6 space-y-2 border-t border-slate-100 pt-5 text-center text-xs text-slate-500">
            <p>Lupa kata sandi? <span class="font-semibold text-slate-700">Hubungi admin sekolah.</span></p>
            <p>
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700">Daftar di sini</a>
            </p>
        </div>
    </div>

    @if (app()->environment('local'))
        <div class="mt-5 rounded-xl border border-slate-200 bg-white/70 px-4 py-3 text-center text-[11px] leading-relaxed text-slate-500 shadow-sm">
            <span class="font-semibold text-slate-700">Akun demo:</span>
            <span class="font-mono text-slate-700">admin</span> / <span class="font-mono text-slate-700">password</span>
            &middot;
            <span class="font-mono text-slate-700">kepsek</span> / <span class="font-mono text-slate-700">password</span>
        </div>
    @endif
@endsection
