@extends('layouts.app')

@section('page-title', 'Dashboard Ringkasan')
@section('page-subtitle', 'Ringkasan inventaris dan sirkulasi perpustakaan.')

@section('content')
    @php
        $kpiCards = [
            [
                'label' => 'Total Judul & Eksemplar',
                'value' => '9',
                'description' => '6 judul terdaftar, total 9 buku fisik',
                'icon' => 'books',
                'iconClass' => 'bg-indigo-50 text-indigo-600',
            ],
            [
                'label' => 'Tersedia di Rak',
                'value' => '5',
                'description' => 'Siap dipinjam siswa & guru',
                'icon' => 'available',
                'iconClass' => 'bg-emerald-50 text-emerald-600',
            ],
            [
                'label' => 'Sedang Dipinjam',
                'value' => '3',
                'description' => '1 mendekati tenggat pengembalian',
                'icon' => 'borrowed',
                'iconClass' => 'bg-amber-50 text-amber-600',
            ],
            [
                'label' => 'Rusak / Hilang',
                'value' => '2',
                'description' => 'Perlu perhatian untuk penggantian',
                'icon' => 'damaged',
                'iconClass' => 'bg-red-50 text-red-600',
            ],
        ];

        $kondisiFisik = [
            ['label' => 'Kondisi Baik', 'count' => 7, 'percentage' => 77.8, 'barClass' => 'bg-emerald-500', 'dotClass' => 'bg-emerald-500', 'textClass' => 'text-emerald-700'],
            ['label' => 'Rusak Ringan', 'count' => 1, 'percentage' => 11.1, 'barClass' => 'bg-amber-400', 'dotClass' => 'bg-amber-400', 'textClass' => 'text-amber-700'],
            ['label' => 'Rusak Berat', 'count' => 1, 'percentage' => 11.1, 'barClass' => 'bg-red-500', 'dotClass' => 'bg-red-500', 'textClass' => 'text-red-700'],
        ];

        $peminjamanAktif = [
            [
                'nama' => 'Ricky Ramadhan',
                'tipe' => 'Siswa',
                'kelas' => 'X IPS 1',
                'kode' => 'INV-E-BOS-2026-0013',
                'judul' => 'Manajemen Pemasaran',
                'jatuh_tempo' => '17 Nov 2026',
                'status' => 'Terlambat 20 hari',
                'statusClass' => 'bg-red-50 text-red-700 ring-red-100',
                'tanggalClass' => 'text-red-600',
                'avatarClass' => 'bg-indigo-100 text-indigo-700',
            ],
            [
                'nama' => 'Nayla Putri Maulida',
                'tipe' => 'Siswa',
                'kelas' => 'X IPS 2',
                'kode' => 'INV-E-BOS-2026-0015',
                'judul' => 'Manajemen Pemasaran',
                'jatuh_tempo' => '03 Des 2026',
                'status' => 'Terlambat 4 hari',
                'statusClass' => 'bg-red-50 text-red-700 ring-red-100',
                'tanggalClass' => 'text-red-600',
                'avatarClass' => 'bg-fuchsia-100 text-fuchsia-700',
            ],
            [
                'nama' => 'Budi Santoso, S.Pd.',
                'tipe' => 'Guru',
                'kelas' => 'Manajemen',
                'kode' => 'INV-E-BOS-2026-0017',
                'judul' => 'Buku Panduan Guru',
                'jatuh_tempo' => '14 Des 2026',
                'status' => 'Aktif',
                'statusClass' => 'bg-amber-50 text-amber-700 ring-amber-100',
                'tanggalClass' => 'text-slate-700',
                'avatarClass' => 'bg-sky-100 text-sky-700',
            ],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpiCards as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-[10px] font-bold uppercase leading-tight tracking-[0.1em] text-slate-500">{{ $card['label'] }}</p>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $card['iconClass'] }}">
                        @switch($card['icon'])
                            @case('books')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                </svg>
                                @break
                            @case('available')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                @break
                            @case('borrowed')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                @break
                            @default
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                        @endswitch
                    </span>
                </div>
                <p class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900">{{ $card['value'] }}</p>
                <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">{{ $card['description'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,380px)_minmax(0,1fr)]">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Kondisi Fisik Aset Buku</h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">Ringkasan kondisi seluruh eksemplar.</p>
                </div>
                <span class="rounded-lg bg-slate-50 px-2 py-1 text-[10px] font-semibold text-slate-500 ring-1 ring-inset ring-slate-200">9 eksemplar</span>
            </div>

            <div class="mt-5 flex h-2.5 overflow-hidden rounded-full bg-slate-100">
                @foreach ($kondisiFisik as $kondisi)
                    <div class="{{ $kondisi['barClass'] }} first:rounded-l-full last:rounded-r-full" style="width: {{ $kondisi['percentage'] }}%"></div>
                @endforeach
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @foreach ($kondisiFisik as $kondisi)
                    <div class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center gap-2.5">
                            <span class="h-2 w-2 rounded-full {{ $kondisi['dotClass'] }}"></span>
                            <span class="text-xs font-medium text-slate-600">{{ $kondisi['label'] }}</span>
                        </div>
                        <span class="text-xs font-bold {{ $kondisi['textClass'] }}">
                            {{ $kondisi['count'] }}
                            <span class="font-medium text-slate-400">({{ number_format($kondisi['percentage'], 1, ',', '.') }}%)</span>
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-amber-100 bg-amber-50/70 px-3 py-2.5">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
                <p class="text-[11px] leading-relaxed text-amber-800">
                    <span class="font-semibold">2 eksemplar perlu perhatian.</span>
                    Segera periksa dan lakukan penggantian agar sirkulasi tetap berjalan.
                </p>
            </div>

            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                <span class="text-[11px] text-slate-400">Cek detail per buku</span>
                <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-600 transition hover:text-indigo-700">
                    Kelola Master
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Sirkulasi Peminjaman Aktif</h2>
                    <p class="mt-0.5 text-[11px] text-slate-500">Peminjaman yang sedang berjalan dan perlu dipantau.</p>
                </div>
                <span title="Modul segera hadir" class="inline-flex shrink-0 cursor-not-allowed items-center justify-center gap-1.5 rounded-lg border border-indigo-100 bg-indigo-50/60 px-3 py-1.5 text-[11px] font-semibold text-indigo-700">
                    Lihat Semua Sirkulasi
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-wider text-slate-500">
                            <th scope="col" class="px-5 py-2.5 font-bold">Peminjam</th>
                            <th scope="col" class="px-5 py-2.5 font-bold">Kode &amp; Judul Buku</th>
                            <th scope="col" class="px-5 py-2.5 font-bold">Jatuh Tempo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($peminjamanAktif as $peminjaman)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[11px] font-bold {{ $peminjaman['avatarClass'] }}">
                                            {{ strtoupper(substr($peminjaman['nama'], 0, 1)) }}
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block truncate text-xs font-semibold text-slate-900">{{ $peminjaman['nama'] }}</span>
                                            <span class="mt-0.5 block truncate text-[10px] text-slate-500">{{ $peminjaman['tipe'] }} &middot; {{ $peminjaman['kelas'] }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="block font-mono text-[10px] font-medium text-indigo-600">{{ $peminjaman['kode'] }}</span>
                                    <span class="mt-0.5 block max-w-[220px] truncate text-xs text-slate-600">{{ $peminjaman['judul'] }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="block text-xs font-semibold {{ $peminjaman['tanggalClass'] }}">{{ $peminjaman['jatuh_tempo'] }}</span>
                                    <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 ring-inset {{ $peminjaman['statusClass'] }}">
                                        {{ $peminjaman['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-3 text-[11px] text-slate-500">
                Menampilkan 3 dari 3 peminjaman aktif.
            </div>
        </section>
    </div>
@endsection
