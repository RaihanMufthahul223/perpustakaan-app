<?php

namespace App\Services;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class KodeInventarisService
{
    /**
     * @var array<string, string>
     */
    private const KODE_SUMBER_DANA = [
        'BOS Reguler' => 'BOS',
        'BOS Kinerja' => 'BOSK',
        'APBD' => 'APBD',
        'Hibah' => 'HIB',
    ];

    /**
     * Generate the inventory codes and physical copies for a book acquisition.
     *
     * @return Collection<int, EksemplarBuku>
     */
    public function generateForBuku(Buku $buku, int $jumlah, ?string $lokasiRak = null, ?int $tahun = null): Collection
    {
        $tahun ??= (int) now()->year;
        $prefix = $this->prefix($buku, $tahun);
        $nomorUrut = $this->nextSequence($prefix);

        $eksemplar = new Collection;

        for ($i = 0; $i < $jumlah; $i++) {
            $eksemplar->push(EksemplarBuku::create([
                'id_buku' => $buku->id_buku,
                'kode_inventaris' => $prefix.str_pad((string) ($nomorUrut + $i), 4, '0', STR_PAD_LEFT),
                'lokasi_rak' => $lokasiRak ?? $buku->lokasi_rak_default,
                'kondisi_fisik' => 'Baik',
                'status_sirkulasi' => 'Tersedia',
            ]));
        }

        return $eksemplar;
    }

    /**
     * Build the inventory code prefix: INV-[KAT]-[DANA]-[TAHUN]-.
     */
    public function prefix(Buku $buku, ?int $tahun = null): string
    {
        $tahun ??= (int) now()->year;

        return sprintf(
            'INV-%s-%s-%d-',
            $this->abbreviation($buku->kategori, 3),
            self::KODE_SUMBER_DANA[$buku->sumber_dana] ?? $this->abbreviation($buku->sumber_dana, 5),
            $tahun,
        );
    }

    /**
     * Count the next sequence number for the given code prefix.
     */
    protected function nextSequence(string $prefix): int
    {
        $lastCode = EksemplarBuku::query()
            ->where('kode_inventaris', 'like', $prefix.'%')
            ->orderByDesc('kode_inventaris')
            ->lockForUpdate()
            ->value('kode_inventaris');

        if ($lastCode === null) {
            return 1;
        }

        return (int) substr($lastCode, strlen($prefix)) + 1;
    }

    /**
     * Turn a label into a compact uppercase code, e.g. "Ilmu Pengetahuan Alam" => "IPA".
     */
    protected function abbreviation(string $label, int $maxLength): string
    {
        $words = preg_split('/[^A-Za-z0-9]+/', Str::ascii($label), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($words === []) {
            return 'UMUM';
        }

        if (count($words) === 1) {
            return substr(strtoupper($words[0]), 0, $maxLength);
        }

        $code = '';

        foreach ($words as $word) {
            $code .= strtoupper($word[0]);
        }

        return substr($code, 0, $maxLength);
    }
}
