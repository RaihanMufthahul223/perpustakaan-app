@php
    $buku = $buku ?? null;
    $kategoriSaran = ['Fiksi', 'Non Fiksi', 'Pelajaran', 'Referensi', 'Umum'];
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
        <p class="font-semibold">Periksa kembali data berikut:</p>
        <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900">Identitas Katalog</h2>
        <p class="mt-0.5 text-[11px] text-slate-500">Data judul berlaku untuk seluruh unit eksemplar di bawahnya.</p>

        <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label for="judul" class="form-label">Judul Buku <span class="text-red-500">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $buku?->judul) }}" placeholder="Contoh: Matematika Kelas X" class="form-input" required maxlength="200">
            </div>

            <div>
                <label for="pengarang" class="form-label">Pengarang <span class="text-red-500">*</span></label>
                <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku?->pengarang) }}" placeholder="Nama pengarang / tim penulis" class="form-input" required maxlength="100">
            </div>

            <div>
                <label for="kategori" class="form-label">Kategori <span class="text-red-500">*</span></label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $buku?->kategori) }}" placeholder="Contoh: Pelajaran" class="form-input" list="kategori-saran" required maxlength="50">
                <datalist id="kategori-saran">
                    @foreach ($kategoriSaran as $kategori)
                        <option value="{{ $kategori }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="sumber_dana" class="form-label">Sumber Dana <span class="text-red-500">*</span></label>
                <select id="sumber_dana" name="sumber_dana" class="form-select" required>
                    <option value="" disabled @selected(! old('sumber_dana', $buku?->sumber_dana))>Pilih sumber dana</option>
                    @foreach ($sumberDanaOptions as $dana)
                        <option value="{{ $dana }}" @selected(old('sumber_dana', $buku?->sumber_dana) === $dana)>{{ $dana }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="lokasi_rak_default" class="form-label">Lokasi Rak Default <span class="text-red-500">*</span></label>
                <input type="text" id="lokasi_rak_default" name="lokasi_rak_default" value="{{ old('lokasi_rak_default', $buku?->lokasi_rak_default) }}" placeholder="Contoh: R-01" class="form-input font-mono" required maxlength="30">
            </div>
        </div>
    </section>

    <div class="space-y-4">
        @if ($buku === null)
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-bold text-slate-900">Pengadaan Eksemplar</h2>
                <p class="mt-0.5 text-[11px] text-slate-500">Sistem membuat kode inventaris unik per unit.</p>

                <div class="mt-5">
                    <label for="jumlah_eksemplar" class="form-label">Jumlah Eksemplar <span class="text-red-500">*</span></label>
                    <input type="number" id="jumlah_eksemplar" name="jumlah_eksemplar" value="{{ old('jumlah_eksemplar', 1) }}" min="1" max="100" class="form-input font-mono" required>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">Minimal 1 dan maksimal 100 unit per pengadaan.</p>
                </div>

                <div class="mt-4 rounded-lg border border-indigo-100 bg-indigo-50/70 px-3 py-2.5">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-indigo-700">Format Kode Inventaris</p>
                    <p class="mt-1 font-mono text-[11px] font-semibold text-indigo-800">INV-[KAT]-[DANA]-[TAHUN]-[URUT]</p>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-indigo-700/80">Contoh: INV-PEL-BOS-2026-0001. Urutan melanjutkan kode terakhir dengan kategori, dana, dan tahun yang sama.</p>
                </div>
            </section>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-2">
                <button type="submit" class="btn-primary">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    {{ $buku === null ? 'Simpan Buku' : 'Perbarui Katalog' }}
                </button>
                <a href="{{ $buku === null ? route('buku.index') : route('buku.show', $buku) }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </section>
    </div>
</div>
