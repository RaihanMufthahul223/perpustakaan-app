# Product Requirements Document (PRD)
**Nama Produk:** Sistem Informasi Inventaris (KIB E) dan Sirkulasi Perpustakaan Sekolah  
**Versi:** 1.0  
**Stack Teknologi:** Laravel (PHP), MySQL/MariaDB, Blade Template  

---

## 1. Latar Belakang & Tujuan
Perpustakaan sekolah membutuhkan sistem terpusat untuk mengelola aset buku (termasuk pengadaan dana BOS/KIB E) dan mencatat transaksi peminjaman serta pengembalian oleh siswa maupun guru. Pemisahan antara **katalog judul buku (`buku`)** dan **unit fisik (`eksemplar_buku`)** diterapkan agar setiap eksemplar dapat dilacak kondisi fisik dan status sirkulasinya secara akurat.

### Tujuan Utama
1. Menstandarkan pencatatan data master buku beserta pembuatan kode inventaris otomatis untuk setiap eksemplar fisik.
2. Mempercepat proses sirkulasi (peminjaman dan pengembalian) dengan validasi ketersediaan buku dan perhitungan keterlambatan/sanksi otomatis.
3. Menyediakan laporan rekapitulasi inventaris dan laporan riwayat sirkulasi/sanksi yang siap dicetak bagi Admin Perpustakaan dan Kepala Sekolah.

---

## 2. Pengguna & Hak Akses (User Roles)
| Peran (`role`) | Deskripsi | Hak Akses Utama |
| :--- | :--- | :--- |
| **Admin / Petugas Perpustakaan** (`admin`) | Pengelola operasional harian perpustakaan dan sarana prasarana buku. | Login, kelola data master buku & eksemplar, kelola data peminjam (siswa/guru), proses peminjaman & pengembalian, update kondisi fisik buku, cari/filter buku, cetak label inventaris & semua laporan. |
| **Kepala Sekolah** (`kepsek`) | Pimpinan sekolah yang memantau aset dan aktivitas peminjaman. | Login, pencarian & filtering katalog buku (*read-only*), melihat dan mencetak/ekspor Laporan Rekapitulasi Inventaris serta Laporan Riwayat & Sanksi. |

---

## 3. Kebutuhan Fungsional (Functional Requirements)

### FR-01: Autentikasi & Manajemen Sesi
* Pengguna wajib melakukan **Login** menggunakan `username` dan `password`.
* Sistem mengarahkan dan membatasi menu/rute berdasarkan `role` (`admin` atau `kepsek`).

### FR-02: Pengelolaan Data Master Buku & Eksemplar (KIB E)
* **Tambah Katalog & Eksemplar Baru:** Admin mengisi `judul`, `pengarang`, `kategori`, `sumber_dana` (mis. BOS, Hibah, APBD), `lokasi_rak_default`, dan jumlah eksemplar yang masuk.
* **Generate Kode Inventaris Otomatis:** Sistem membuat `kode_inventaris` unik untuk setiap unit di tabel `eksemplar_buku` (format: `INV-[KAT]-[DANA]-[TAHUN]-[URUT]`) dengan kondisi awal `Baik` dan status `Tersedia`.
* **Update Kondisi Fisik:** Admin dapat memperbarui `kondisi_fisik` per eksemplar (`Baik`, `Rusak Ringan`, `Rusak Berat`) serta menyesuaikan `lokasi_rak`.
* **Cetak Label Inventaris:** Admin dapat mencetak label kode inventaris untuk ditempel pada fisik buku.

### FR-03: Pengelolaan Data Peminjam
* Admin dapat mengelola data anggota perpustakaan (`nomor_induk` NIS/NIP, `nama_peminjam`, `status_peminjam` [`Siswa`/`Guru`], `kelas_jabatan`, `no_hp`).

### FR-04: Transaksi Peminjaman Buku
* Admin memasukkan `nomor_induk` peminjam dan `kode_inventaris` eksemplar buku.
* Sistem memvalidasi bahwa eksemplar berstatus `Tersedia` dan `kondisi_fisik` bukan `Rusak Berat`.
* Jika valid, Admin menentukan `tanggal_pinjam` dan `tanggal_jatuh_tempo`, lalu sistem menyimpan transaksi dengan status `Dipinjam` dan mengubah status eksemplar menjadi `Dipinjam`.

### FR-05: Transaksi Pengembalian & Sanksi
* Admin mencari transaksi aktif berdasarkan `kode_inventaris` atau `nomor_induk`, lalu memasukkan `tanggal_kembali` aktual dan memeriksa kondisi fisik buku.
* Sistem menghitung selisih hari keterlambatan dari `tanggal_jatuh_tempo`.
* Jika terlambat, rusak, atau hilang: sistem mencatat `denda` dan `keterangan_sanksi`, memperbarui `kondisi_fisik` atau mengubah `status_sirkulasi` menjadi `Hilang/Ganti`.
* Jika normal: status transaksi menjadi `Dikembalikan` dan status eksemplar kembali menjadi `Tersedia`.

### FR-06: Pencarian & Filtering Data Buku
* Pengguna dapat mencari buku berdasarkan judul, pengarang, kode inventaris, kategori, sumber dana, kondisi fisik, maupun status sirkulasi.

### FR-07: Pelaporan Inventaris & Transaksi
* **Laporan Rekapitulasi Inventaris:** Menampilkan jumlah judul, total eksemplar per kategori/sumber dana, dan rincian kondisi fisik (`Baik`, `Rusak Ringan`, `Rusak Berat`).
* **Laporan Riwayat & Sanksi:** Menampilkan daftar transaksi berdasarkan periode tanggal, status transaksi, keterlambatan, dan total denda.
* Kedua laporan mendukung tampilan pratinjau (*print view*) dan ekspor PDF.

---

## 4. Kebutuhan Non-Fungsional & Batasan (Out-of-Scope)
* **Performa:** Pencarian buku dan kode inventaris harus merespons di bawah 1 detik menggunakan indeks database pada kolom kunci.
* **Integritas Data:** Proses peminjaman dan pengembalian wajib menggunakan *database transaction* (`DB::transaction`).
* **Out-of-Scope (Versi 1.0):** Tidak terintegrasi langsung dengan server BPKAD/Dinas Pendidikan maupun *payment gateway* / *e-wallet* untuk pembayaran denda.