<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label Inventaris — {{ $buku->judul }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .label-card { break-inside: avoid; }
            @page { size: A4; margin: 10mm; }
        }
    </style>
</head>
<body class="min-h-full bg-slate-100 font-sans text-slate-900 antialiased">
    <div class="mx-auto max-w-4xl px-4 py-6 print:max-w-none print:px-0 print:py-0">
        <div class="no-print mb-5 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-sm font-bold text-slate-900">Label KIB E — {{ $buku->judul }}</h1>
                <p class="mt-0.5 text-[11px] text-slate-500">{{ $eksemplar->count() }} label siap cetak. Gunakan ukuran A4 tanpa margin tambahan.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('buku.show', $buku) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50">
                    Kembali
                </a>
                <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Z" />
                    </svg>
                    Cetak Label
                </button>
            </div>
        </div>

        <div class="mb-4 flex items-center justify-between border-b border-slate-300 pb-2 print:mb-3">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-slate-800">SI-ASET BUKU</p>
                <p class="text-[9px] text-slate-500">Inventaris KIB E Sekolah</p>
            </div>
            <p class="font-mono text-[9px] text-slate-500">Rak: {{ $buku->lokasi_rak_default }} · {{ $buku->kategori }} · {{ $buku->sumber_dana }}</p>
        </div>

        @if ($eksemplar->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum ada eksemplar untuk dicetak.</p>
                <p class="mt-1 text-xs text-slate-500">Tambahkan eksemplar pada halaman kelola buku.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @foreach ($eksemplar as $unit)
                    <div class="label-card rounded-lg border border-dashed border-slate-400 bg-white p-3.5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="text-[8px] font-bold uppercase tracking-[0.14em] text-slate-500">Kode Inventaris</span>
                            <span class="font-mono text-[8px] font-semibold text-slate-500">{{ $unit->status_sirkulasi }}</span>
                        </div>
                        <p class="mt-1 font-mono text-base font-extrabold tracking-tight text-slate-900">{{ $unit->kode_inventaris }}</p>
                        <p class="mt-1.5 line-clamp-2 text-[11px] font-semibold leading-snug text-slate-800">{{ $buku->judul }}</p>
                        <div class="mt-2 flex items-end justify-between gap-2 border-t border-slate-200 pt-1.5">
                            <span class="text-[8px] text-slate-500">{{ $buku->pengarang }}</span>
                            <span class="font-mono text-[9px] font-bold text-slate-700">{{ $unit->lokasi_rak }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>
