<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Services\KodeInventarisService;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $kodeInventarisService = app(KodeInventarisService::class);

        $daftarBuku = [
            ['judul' => 'Matematika Kelas X', 'pengarang' => 'Tim Penyusun Kurikulum', 'kategori' => 'Pelajaran', 'sumber_dana' => 'BOS Reguler', 'lokasi_rak_default' => 'R-01', 'jumlah' => 4],
            ['judul' => 'Bahasa Indonesia: Teks dan Konteks', 'pengarang' => 'Sari Puspita', 'kategori' => 'Pelajaran', 'sumber_dana' => 'BOS Reguler', 'lokasi_rak_default' => 'R-02', 'jumlah' => 3],
            ['judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'kategori' => 'Fiksi', 'sumber_dana' => 'Hibah', 'lokasi_rak_default' => 'R-05', 'jumlah' => 2],
            ['judul' => 'Buku Panduan Guru: Manajemen Sekolah', 'pengarang' => 'Direktorat Sekolah', 'kategori' => 'Referensi', 'sumber_dana' => 'BOS Kinerja', 'lokasi_rak_default' => 'R-03', 'jumlah' => 2],
        ];

        foreach ($daftarBuku as $data) {
            $buku = Buku::firstOrCreate(
                ['judul' => $data['judul']],
                [
                    'pengarang' => $data['pengarang'],
                    'kategori' => $data['kategori'],
                    'sumber_dana' => $data['sumber_dana'],
                    'lokasi_rak_default' => $data['lokasi_rak_default'],
                ],
            );

            if ($buku->eksemplar()->doesntExist()) {
                $kodeInventarisService->generateForBuku($buku, $data['jumlah'], $data['lokasi_rak_default']);
            }
        }
    }
}
