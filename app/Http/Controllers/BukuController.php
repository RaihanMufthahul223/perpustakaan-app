<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\StoreEksemplarRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Http\Requests\UpdateEksemplarRequest;
use App\Models\Buku;
use App\Models\EksemplarBuku;
use App\Services\KodeInventarisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function __construct(private readonly KodeInventarisService $kodeInventarisService) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'sumber_dana' => ['nullable', 'string', Rule::in(Buku::SUMBER_DANA)],
            'kondisi_fisik' => ['nullable', 'string', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'status_sirkulasi' => ['nullable', 'string', Rule::in(['Tersedia', 'Dipinjam', 'Hilang/Ganti'])],
        ]);

        $buku = Buku::query()
            ->withCount([
                'eksemplar as total_eksemplar',
                'eksemplar as eksemplar_tersedia' => fn ($query) => $query
                    ->where('status_sirkulasi', 'Tersedia')
                    ->where('kondisi_fisik', '!=', 'Rusak Berat'),
            ])
            ->when($filters['cari'] ?? null, function ($query, string $cari): void {
                $query->where(function ($query) use ($cari): void {
                    $query->where('judul', 'like', "%{$cari}%")
                        ->orWhere('pengarang', 'like', "%{$cari}%")
                        ->orWhere('kategori', 'like', "%{$cari}%")
                        ->orWhereHas('eksemplar', fn ($query) => $query->where('kode_inventaris', 'like', "%{$cari}%"));
                });
            })
            ->when($filters['kategori'] ?? null, fn ($query, string $kategori) => $query->where('kategori', $kategori))
            ->when($filters['sumber_dana'] ?? null, fn ($query, string $dana) => $query->where('sumber_dana', $dana))
            ->when($filters['kondisi_fisik'] ?? null, fn ($query, string $kondisi) => $query
                ->whereHas('eksemplar', fn ($query) => $query->where('kondisi_fisik', $kondisi)))
            ->when($filters['status_sirkulasi'] ?? null, fn ($query, string $status) => $query
                ->whereHas('eksemplar', fn ($query) => $query->where('status_sirkulasi', $status)))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', [
            'buku' => $buku,
            'filters' => $filters,
            'kategoriOptions' => Buku::query()->distinct()->orderBy('kategori')->pluck('kategori'),
            'sumberDanaOptions' => Buku::SUMBER_DANA,
            'ringkasan' => [
                'total_judul' => Buku::query()->count(),
                'total_eksemplar' => EksemplarBuku::query()->count(),
                'tersedia' => EksemplarBuku::query()
                    ->where('status_sirkulasi', 'Tersedia')
                    ->where('kondisi_fisik', '!=', 'Rusak Berat')
                    ->count(),
                'perlu_perhatian' => EksemplarBuku::query()
                    ->where(fn ($query) => $query
                        ->where('kondisi_fisik', '!=', 'Baik')
                        ->orWhere('status_sirkulasi', 'Hilang/Ganti'))
                    ->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('buku.create', [
            'sumberDanaOptions' => Buku::SUMBER_DANA,
        ]);
    }

    public function store(StoreBukuRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $buku = DB::transaction(function () use ($data): Buku {
            $buku = Buku::create([
                'judul' => $data['judul'],
                'pengarang' => $data['pengarang'],
                'kategori' => $data['kategori'],
                'sumber_dana' => $data['sumber_dana'],
                'lokasi_rak_default' => $data['lokasi_rak_default'],
            ]);

            $this->kodeInventarisService->generateForBuku(
                $buku,
                (int) $data['jumlah_eksemplar'],
                $data['lokasi_rak_default'],
            );

            return $buku;
        });

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', "Buku \"{$buku->judul}\" berhasil ditambahkan dengan {$data['jumlah_eksemplar']} eksemplar.");
    }

    public function show(Request $request, Buku $buku): View
    {
        $filters = $request->validate([
            'cari' => ['nullable', 'string', 'max:100'],
            'kondisi_fisik' => ['nullable', 'string', Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
            'status_sirkulasi' => ['nullable', 'string', Rule::in(['Tersedia', 'Dipinjam', 'Hilang/Ganti'])],
        ]);

        $eksemplar = $buku->eksemplar()
            ->when($filters['cari'] ?? null, fn ($query, string $cari) => $query
                ->where(fn ($query) => $query
                    ->where('kode_inventaris', 'like', "%{$cari}%")
                    ->orWhere('lokasi_rak', 'like', "%{$cari}%")))
            ->when($filters['kondisi_fisik'] ?? null, fn ($query, string $kondisi) => $query->where('kondisi_fisik', $kondisi))
            ->when($filters['status_sirkulasi'] ?? null, fn ($query, string $status) => $query->where('status_sirkulasi', $status))
            ->orderBy('kode_inventaris')
            ->paginate(15)
            ->withQueryString();

        $semuaEksemplar = $buku->eksemplar()->get();

        return view('buku.show', [
            'buku' => $buku,
            'eksemplar' => $eksemplar,
            'filters' => $filters,
            'ringkasan' => [
                'total' => $semuaEksemplar->count(),
                'tersedia' => $semuaEksemplar->where('status_sirkulasi', 'Tersedia')->where('kondisi_fisik', '!=', 'Rusak Berat')->count(),
                'dipinjam' => $semuaEksemplar->where('status_sirkulasi', 'Dipinjam')->count(),
                'rusak' => $semuaEksemplar->where('kondisi_fisik', 'Rusak Berat')->count(),
            ],
        ]);
    }

    public function edit(Buku $buku): View
    {
        return view('buku.edit', [
            'buku' => $buku,
            'sumberDanaOptions' => Buku::SUMBER_DANA,
        ]);
    }

    public function update(UpdateBukuRequest $request, Buku $buku): RedirectResponse
    {
        $buku->update($request->validated());

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', "Katalog buku \"{$buku->judul}\" berhasil diperbarui.");
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        if ($buku->eksemplar()->where('status_sirkulasi', 'Dipinjam')->exists()) {
            return back()->withErrors([
                'buku' => 'Buku tidak dapat dihapus karena masih ada eksemplar yang dipinjam.',
            ]);
        }

        if ($buku->eksemplar()->whereHas('transaksi')->exists()) {
            return back()->withErrors([
                'buku' => 'Buku tidak dapat dihapus karena eksemplar memiliki riwayat transaksi.',
            ]);
        }

        $judul = $buku->judul;
        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('status', "Katalog buku \"{$judul}\" beserta seluruh eksemplarnya berhasil dihapus.");
    }

    public function storeEksemplar(StoreEksemplarRequest $request, Buku $buku): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($buku, $data): void {
            $this->kodeInventarisService->generateForBuku(
                $buku,
                (int) $data['jumlah_eksemplar'],
                $data['lokasi_rak'] ?? null,
            );
        });

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', "{$data['jumlah_eksemplar']} eksemplar baru berhasil ditambahkan.");
    }

    public function updateEksemplar(UpdateEksemplarRequest $request, Buku $buku, EksemplarBuku $eksemplar): RedirectResponse
    {
        abort_unless($eksemplar->id_buku === $buku->id_buku, 404);

        $eksemplar->update($request->validated());

        return redirect()
            ->route('buku.show', $buku)
            ->with('status', "Data eksemplar {$eksemplar->kode_inventaris} berhasil diperbarui.");
    }

    public function label(Buku $buku): View
    {
        return view('buku.label-print', [
            'buku' => $buku,
            'eksemplar' => $buku->eksemplar()->orderBy('kode_inventaris')->get(),
        ]);
    }
}
