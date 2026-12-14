@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('page-title', 'Dashboard') — SI-ASET BUKU</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">
    <div id="app-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-navy-950 px-4 pb-4 pt-5 transition-transform duration-200 ease-out lg:translate-x-0">
        <div class="flex items-center justify-between px-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 shadow-lg shadow-indigo-600/25">
                    <svg class="h-5.5 w-5.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-extrabold tracking-tight text-white">SI-ASET BUKU</span>
                    <span class="block text-[10px] font-medium text-slate-400">Inventaris KIB E Sekolah</span>
                </span>
            </a>
            <button type="button" data-sidebar-toggle aria-label="Tutup menu" class="rounded-lg p-2 text-slate-400 transition hover:bg-navy-800 hover:text-white lg:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <nav class="mt-7 flex-1 space-y-6 overflow-y-auto pr-0.5">
            <div>
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Menu Utama</p>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('dashboard') }}" @class([
                        'group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-semibold transition',
                        'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('dashboard'),
                        'text-slate-400 hover:bg-navy-800/70 hover:text-white' => ! request()->routeIs('dashboard'),
                    ])>
                        <span @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition',
                            'bg-white/15 text-white' => request()->routeIs('dashboard'),
                            'bg-navy-800 text-slate-400 group-hover:text-white' => ! request()->routeIs('dashboard'),
                        ])>
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 8.25 20.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                        </span>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>

            @if ($isAdmin)
                <div>
                    <p class="px-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Data</p>
                    <div class="mt-2 space-y-1">
                        <a href="{{ route('buku.index') }}" @class([
                            'group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-semibold transition',
                            'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('buku.*'),
                            'text-slate-400 hover:bg-navy-800/70 hover:text-white' => ! request()->routeIs('buku.*'),
                        ])>
                            <span @class([
                                'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition',
                                'bg-white/15 text-white' => request()->routeIs('buku.*'),
                                'bg-navy-800 text-slate-400 group-hover:text-white' => ! request()->routeIs('buku.*'),
                            ])>
                                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                            </span>
                            <span>Data Master Buku</span>
                        </a>
                        <span title="Modul segera hadir" class="group flex cursor-not-allowed items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-navy-800/50">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-navy-800 text-slate-400">
                                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                            </span>
                            <span>Data Peminjam</span>
                        </span>
                    </div>
                </div>

                <div>
                    <p class="px-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Sirkulasi</p>
                    <div class="mt-2 space-y-1">
                        <span title="Modul segera hadir" class="group flex cursor-not-allowed items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-navy-800/50">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-navy-800 text-slate-400">
                                <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                </svg>
                            </span>
                            <span>Pinjam / Kembali</span>
                        </span>
                    </div>
                </div>
            @endif

            <div>
                <p class="px-2 text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Informasi</p>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('buku.index') }}" @class([
                        'group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-semibold transition',
                        'bg-indigo-600 text-white shadow-lg shadow-indigo-950/40' => request()->routeIs('buku.*') && ! $isAdmin,
                        'text-slate-400 hover:bg-navy-800/70 hover:text-white' => ! (request()->routeIs('buku.*') && ! $isAdmin),
                    ])>
                        <span @class([
                            'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition',
                            'bg-white/15 text-white' => request()->routeIs('buku.*') && ! $isAdmin,
                            'bg-navy-800 text-slate-400 group-hover:text-white' => ! (request()->routeIs('buku.*') && ! $isAdmin),
                        ])>
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </span>
                        <span>Katalog &amp; Pencarian</span>
                    </a>
                    <span title="Modul segera hadir" class="group flex cursor-not-allowed items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-navy-800/50">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-navy-800 text-slate-400">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </span>
                        <span>Pelaporan &amp; Rekap</span>
                    </span>
                </div>
            </div>
        </nav>

        <div class="mt-4 space-y-3">
            <div class="rounded-xl border border-white/5 bg-navy-800/70 p-3.5">
                <div class="flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400">Batasan Sistem</span>
                </div>
                <ul class="mt-2 space-y-1 text-[10px] leading-relaxed text-slate-400">
                    <li class="flex gap-1.5"><span class="text-slate-500">•</span><span>Standalone internal sekolah (Non-BPKAD/Dinas).</span></li>
                    <li class="flex gap-1.5"><span class="text-slate-500">•</span><span>Pencatatan sanksi manual (Non-e-wallet).</span></li>
                </ul>
            </div>

            <div class="flex items-center gap-2.5 rounded-xl border border-white/5 bg-navy-800/50 p-2.5">
                <span class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500/20 text-xs font-bold text-indigo-200 ring-1 ring-indigo-400/20">
                    {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                    <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-navy-950 bg-emerald-400"></span>
                </span>
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-xs font-semibold text-white">{{ $user->nama_lengkap }}</span>
                    <span class="block truncate text-[10px] text-slate-400">{{ $user->roleLabel() }}</span>
                </span>
            </div>
        </div>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" data-sidebar-toggle aria-label="Buka menu" class="-ml-1 rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <div class="min-w-0 flex-1">
                <h1 class="truncate text-base font-bold tracking-tight text-slate-900 sm:text-lg">@yield('page-title', 'Dashboard')</h1>
                <p class="hidden truncate text-[11px] text-slate-500 sm:block">@yield('page-subtitle', 'Ringkasan inventaris dan sirkulasi perpustakaan.')</p>
            </div>

            <div class="flex shrink-0 items-center gap-2.5">
                <span class="hidden items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-1 text-[11px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-100 sm:inline-flex">
                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                    {{ $user->roleLabel() }}
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @if (session('status'))
                <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
