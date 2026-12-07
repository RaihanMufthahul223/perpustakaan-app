<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk') — SI-ASET BUKU</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[45%_55%]">
        <aside class="relative hidden overflow-hidden bg-navy-950 px-10 py-10 lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col xl:px-14">
            <div class="pointer-events-none absolute -left-24 -top-24 h-72 w-72 rounded-full bg-indigo-600/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -right-24 h-80 w-80 rounded-full bg-indigo-500/10 blur-3xl"></div>

            <a href="{{ route('login') }}" class="relative flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 shadow-lg shadow-indigo-600/30">
                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span>
                    <span class="block text-base font-extrabold tracking-tight text-white">SI-ASET BUKU</span>
                    <span class="block text-[11px] font-medium text-slate-400">Inventaris KIB E Sekolah</span>
                </span>
            </a>

            <div class="relative mt-auto mb-auto pt-16">
                <h1 class="max-w-md text-4xl font-extrabold leading-tight tracking-tight text-white xl:text-[2.75rem]">
                    Inventaris Aset Buku Sekolah
                </h1>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-slate-400">
                    Kelola data buku, peminjaman dan pengembalian, serta laporan inventaris KIB E dalam satu tempat.
                </p>

                <ul class="mt-9 space-y-3.5">
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-navy-800 ring-1 ring-white/5">
                            <svg class="h-4.5 w-4.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium text-slate-300">Data Master Buku</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-navy-800 ring-1 ring-white/5">
                            <svg class="h-4.5 w-4.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium text-slate-300">Sirkulasi Pinjam/Kembali</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-navy-800 ring-1 ring-white/5">
                            <svg class="h-4.5 w-4.5 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium text-slate-300">Pelaporan &amp; Rekap</span>
                    </li>
                </ul>
            </div>

            <div class="relative rounded-xl border border-white/5 bg-navy-800/90 p-4">
                <div class="flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Batasan Sistem</span>
                </div>
                <ul class="mt-2.5 space-y-1.5 text-[11px] leading-relaxed text-slate-400">
                    <li class="flex gap-2"><span class="text-slate-500">•</span><span>Standalone internal sekolah (Non-BPKAD/Dinas).</span></li>
                    <li class="flex gap-2"><span class="text-slate-500">•</span><span>Pencatatan sanksi manual (Non-e-wallet).</span></li>
                </ul>
            </div>
        </aside>

        <main class="flex min-h-screen flex-col items-center justify-center px-5 py-10 sm:px-8 lg:py-14">
            <div class="mb-8 flex w-full max-w-md items-center gap-3 lg:hidden">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 shadow-lg shadow-indigo-600/30">
                    <svg class="h-5.5 w-5.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-extrabold tracking-tight text-slate-900">SI-ASET BUKU</span>
                    <span class="block text-[11px] font-medium text-slate-500">Inventaris KIB E Sekolah</span>
                </span>
            </div>

            <div class="w-full max-w-md">
                @yield('content')
            </div>

            <p class="mt-8 text-center text-[11px] text-slate-400">
                &copy; {{ date('Y') }} SI-ASET BUKU &middot; Sistem Inventaris Perpustakaan Sekolah
            </p>
        </main>
    </div>
</body>
</html>
