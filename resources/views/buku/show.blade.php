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
        ['label' => 'Total Eksemplar', 'value' => $ringkasan['total'], 'class' => 'text-slate-900'],
        ['label' => 'Siap Dipinjam', 'value' => $ringkasan['tersedia'], 'class' => 'text-emerald-700'],
        ['label' => 'Sedang Dipinjam', 'value' => $ringkasan['dipinjam'], 'class' => 'text-amber-700'],
        ['label' => 'Rusak Berat', 'value' => $ringkasan['rusak'], 'class' => 'text-red-700'],
    ];
@endphp

@section('page-title', 'Kelola Eksemplar Buku')
@section('page-subtitle', 'Detail katalog dan pengelolaan unit fisik inventaris KIB E.')

@section('content')
    <div class="mb-5">
        <a href="{{ route('buku.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-indigo-600">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Data Master Buku
        </a>
    </div>

    @php($bukuError = $errors->get('buku'))
    @if (! empty($bukuError))
        <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ implode(' ', $bukuError) }}</span>
        </div>
    @endif

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-indigo-700 ring-1 ring-inset ring-indigo-100">{{ $buku->kategori }}</span>
                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">{{ $buku->sumber_dana }}</span>
                </div>
                <h2 class="mt-3 text-xl font-extrabold tracking-tight text-slate-900">{{ $buku->judul }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $buku->pengarang }}</p>
                <p class="mt-3 inline-flex items-center gap-1.5 text-[11px] text-slate-500">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                    Rak default: <span class="font-mono font-semibold text-slate-700">{{ $buku->lokasi_rak_default }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('buku.label', $buku) }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Z" />
                    </svg>
                    Cetak Label
                </a>
                @if ($isAdmin)
                    <a href="{{ route('buku.edit', $buku) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" />
                        </svg>
                        Edit Katalog
                    </a>
                    <form action="{{ route('buku.destroy', $buku) }}" method="POST" onsubmit="return confirm('Hapus katalog ini beserta seluruh eksemplar tanpa riwayat transaksi?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-5 grid gap-3 border-t border-slate-100 pt-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($ringkasanCards as $card)
                <div class="rounded-lg bg-slate-50 px-3.5 py-3 ring-1 ring-inset ring-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ $card['label'] }}</p>
                    <p class="mt-1 text-xl font-extrabold {{ $card['class'] }}">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    @if ($isAdmin)
        <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Tambah Eksemplar Baru</h3>
                    <p class="mt-0.5 text-[11px] text-slate-500">Kode inventaris dibuat otomatis mengikuti urutan terakhir.</p>
                </div>
                <form action="{{ route('buku.eksemplar.store', $buku) }}" method="POST" class="flex flex-wrap items-end gap-2">
                    @csrf
                    <div class="w-28">
                        <label for="jumlah_eksemplar" class="form-label">Jumlah</label>
                        <input type="number" id="jumlah_eksemplar" name="jumlah_eksemplar" value="{{ old('jumlah_eksemplar', 1) }}" min="1" max="100" class="form-input py-2 font-mono" required>
                    </div>
                    <div class="w-40">
                        <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                        <input type="text" id="lokasi_rak" name="lokasi_rak" value="{{ old('lokasi_rak', $buku->lokasi_rak_default) }}" class="form-input py-2 font-mono" maxlength="30" placeholder="{{ $buku->lokasi_rak_default }}">
                    </div>
                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2.5 text-xs font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah
                    </button>
                </form>
            </div>
        </section>
    @endif

    <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Eksemplar</h3>
                <p class="mt-0.5 text-[11px] text-slate-500">Perbarui kondisi fisik dan lokasi rak per unit buku.</p>
            </div>

            <form action="{{ route('buku.show', $buku) }}" method="GET" class="flex flex-wrap items-end gap-2">
                <div class="w-48">
                    <input type="search" name="cari" value="{{ $filters['cari'] ?? '' }}" placeholder="Cari kode / rak" class="form-input py-2">
                </div>
                <div class="w-36">
                    <select name="kondisi_fisik" class="form-select py-2">
                        <option value="">Semua kondisi</option>
                        @foreach (array_keys($kondisiBadge) as $kondisi)
                            <option value="{{ $kondisi }}" @selected(($filters['kondisi_fisik'] ?? '') === $kondisi)>{{ $kondisi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-36">
                    <select name="status_sirkulasi" class="form-select py-2">
                        <option value="">Semua status</option>
                        @foreach (array_keys($statusBadge) as $status)
                            <option value="{{ $status }}" @selected(($filters['status_sirkulasi'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">Filter</button>
                <a href="{{ route('buku.show', $buku) }}" class="rounded-lg px-2 py-2 text-xs font-semibold text-slate-500 transition hover:text-slate-800">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] uppercase tracking-wider text-slate-500">
                        <th scope="col" class="px-5 py-2.5 font-bold">Kode Inventaris</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Status</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Kondisi Fisik</th>
                        <th scope="col" class="px-5 py-2.5 font-bold">Lokasi Rak</th>
                        @if ($isAdmin)
                            <th scope="col" class="px-5 py-2.5 text-right font-bold">Simpan Perubahan</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($eksemplar as $unit)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-3.5">
                                <span class="font-mono text-[11px] font-semibold text-indigo-600">{{ $unit->kode_inventaris }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $statusBadge[$unit->status_sirkulasi] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $unit->status_sirkulasi }}
                                </span>
                            </td>
                            @if ($isAdmin)
                                <td class="px-5 py-3.5">
                                    <select name="kondisi_fisik" form="eksemplar-form-{{ $unit->id_eksemplar }}" class="form-select max-w-[150px] py-1.5 text-[11px]">
                                        @foreach (array_keys($kondisiBadge) as $kondisi)
                                            <option value="{{ $kondisi }}" @selected($unit->kondisi_fisik === $kondisi)>{{ $kondisi }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-5 py-3.5">
                                    <input type="text" name="lokasi_rak" form="eksemplar-form-{{ $unit->id_eksemplar }}" value="{{ $unit->lokasi_rak }}" class="form-input max-w-[110px] py-1.5 font-mono text-[11px]" maxlength="30" required>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <form id="eksemplar-form-{{ $unit->id_eksemplar }}" action="{{ route('buku.eksemplar.update', [$buku, $unit]) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-[10px] font-semibold text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 9 17.25 19.5 6.75" />
                                            </svg>
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            @else
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $kondisiBadge[$unit->kondisi_fisik] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $unit->kondisi_fisik }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-[11px] text-slate-600">{{ $unit->lokasi_rak }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 5 : 4 }}" class="px-5 py-12 text-center">
                                <p class="text-xs font-semibold text-slate-700">Belum ada eksemplar yang sesuai.</p>
                                <p class="mt-1 text-[11px] text-slate-500">Ubah filter atau tambahkan eksemplar baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($eksemplar->hasPages())
            <div class="border-t border-slate-100 px-5 py-3">
                {{ $eksemplar->links() }}
            </div>
        @endif
    </section>
@endsection
