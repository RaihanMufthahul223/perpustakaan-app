@extends('layouts.app')

@php
    $isAdmin = auth()->user()->isAdmin();

    $kondisiBadge = [
        'Baik' => 'bg-emerald-100 text-emerald-800',
        'Rusak Ringan' => 'bg-amber-100 text-amber-800',
        'Rusak Berat' => 'bg-red-100 text-red-800',
    ];

    $statusBadge = [
        'Tersedia' => 'bg-emerald-100 text-emerald-800',
        'Dipinjam' => 'bg-amber-100 text-amber-800',
        'Hilang/Ganti' => 'bg-red-100 text-red-800',
    ];

    $ringkasanCards = [
        ['label' => 'Total Judul', 'value' => $ringkasan['total_judul'], 'icon' => 'bg-indigo-50 text-indigo-600'],
        ['label' => 'Total Eksemplar', 'value' => $ringkasan['total_eksemplar'], 'icon' => 'bg-sky-50 text-sky-600'],
        ['label' => 'Siap Dipinjam', 'value' => $ringkasan['tersedia'], 'icon' => 'bg-emerald-50 text-emerald-600'],
        ['label' => 'Perlu Perhatian', 'value' => $ringkasan['perlu_perhatian'], 'icon' => 'bg-red-50 text-red-600'],
    ];
@endphp

@section('page-title', 'Data Master Buku')
@section('page-subtitle', 'Katalog judul dan unit fisik eksemplar inventaris KIB E.')

@section('content')
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-lg font-bold tracking-tight text-slate-900">Katalog Buku &amp; Eksemplar</h2>
            <p class="mt-0.5 text-xs text-slate-500">Setiap pengadaan menghasilkan kode inventaris otomatis per unit buku.</p>
        </div>
        @if ($isAdmin)
            <a href="{{ route('buku.create') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Buku
            </a>
        @endif
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($ringkasanCards as $card)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">{{ $card['label'] }}</p>
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $card['icon'] }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">{{ number_format($card['value'], 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-sm">
        <form action="{{ route('buku.index') }}" method="GET" class="border-b border-slate-100 px-5 py-4">
            <div class="grid gap-3 lg:grid-cols-[minmax(0,2fr)_repeat(4,minmax(0,1fr))_auto]">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input type="search" name="cari" value="{{ $filters['cari'] ?? '' }}" placeholder="Judul, pengarang, kategori, kode inventaris" class="form-input pl-9">
                </div>

                <select name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriOptions as $kategori)
                        <option value="{{ $kategori }}" @selected(($filters['kategori'] ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>

                <select name="sumber_dana" class="form-select">
                    <option value="">Semua dana</option>
                    @foreach ($sumberDanaOptions as $dana)
                        <option value="{{ $dana }}" @selected(($filters['sumber_dana'] ?? '') === $dana)>{{ $dana }}</option>
                    @endforeach
                </select>

                <select name="kondisi_fisik" class="form-select">
                    <option value="">Semua kondisi</option>
                    @foreach (array_keys($kondisiBadge) as $kondisi)
                        <option value="{{ $kondisi }}" @selected(($filters['kondisi_fisik'] ?? '') === $kondisi)>{{ $kondisi }}</option>
                    @endforeach
                </select>

                <select name="status_sirkulasi" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (array_keys($statusBadge) as $status)
                        <option value="{{ $status }}" @selected(($filters['status_sirkulasi'] ?? '') === $status)>{{ $status }}</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2.5 text-xs font-semibold text-white transition hover:bg-indigo-700 lg:flex-none">
                        Filter
                    </button>
                    <a href="{{ route('buku.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3.5 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-left">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-wider text-slate-500">
                        <th scope="col" class="px-5 py-2.5 font-bold">Judul &amp; Pengarang</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Kategori</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Sumber Dana</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Rak Default</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Eksemplar</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Ketersediaan</th>
                        <th scope="col" class="px-5 py-2.5 text-right font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($buku as $item)
                        <tr class="align-top transition hover:bg-slate-50/70">
                            <td class="px-5 py-4">
                                <a href="{{ route('buku.show', $item) }}" class="block max-w-[280px] text-xs font-semibold text-slate-900 transition hover:text-indigo-600">
                                    {{ $item->judul }}
                                </a>
                                <span class="mt-0.5 block text-[11px] text-slate-500">{{ $item->pengarang }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-indigo-50 px-2 py-0.5 text-[10px] font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-100">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                    {{ $item->sumber_dana }}
                                </span>
                            </td>
                            <td class="px-5 py-4 font-mono text-[11px] text-slate-600">{{ $item->lokasi_rak_default }}</td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-bold text-slate-900">{{ $item->total_eksemplar }}</span>
                                <span class="text-[10px] text-slate-400"> unit</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $item->eksemplar_tersedia }} tersedia
                                    </span>
                                    @if ($item->total_eksemplar > $item->eksemplar_tersedia)
                                        <span class="text-[10px] text-slate-400">{{ $item->total_eksemplar - $item->eksemplar_tersedia }} lain</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('buku.show', $item) }}" title="Kelola eksemplar" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-[10px] font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                        Kelola Eksemplar
                                    </a>
                                    <a href="{{ route('buku.label', $item) }}" target="_blank" title="Cetak label KIB E" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 p-1.5 text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Z" />
                                        </svg>
                                        Label
                                    </a>
                                    @if ($isAdmin)
                                        <a href="{{ route('buku.edit', $item) }}" title="Edit katalog" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 p-1.5 text-slate-500 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                                            </svg>
                                            Edit
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-xs font-semibold text-slate-700">Belum ada data buku yang sesuai.</p>
                                <p class="mt-1 text-[11px] text-slate-500">Ubah filter pencarian atau tambahkan katalog baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($buku->hasPages())
            <div class="border-t border-slate-100 px-5 py-3">
                {{ $buku->links() }}
            </div>
        @endif
    </section>
@endsection
