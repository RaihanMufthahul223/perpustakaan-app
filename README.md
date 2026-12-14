# SI-ASET BUKU — Sistem Inventaris (KIB E) & Sirkulasi Perpustakaan Sekolah

**SI-ASET BUKU** adalah aplikasi web internal sekolah berbasis **Laravel** untuk mengelola data inventaris aset buku (termasuk pengadaan dana BOS / KIB E) serta pencatatan transaksi peminjaman dan pengembalian buku oleh siswa maupun guru.

Sistem ini menggunakan pendekatan **normalisasi katalog dan eksemplar (Opsi B)**, memisahkan data judul utama (`buku`) dengan unit fisik ber-kode inventaris unik (`eksemplar_buku`), sehingga kondisi fisik dan status sirkulasi setiap eksemplar dapat dilacak secara akurat.

---

## Fitur Utama (Rencana Sistem)

1. **Autentikasi & Hak Akses (RBAC):** Login berbasis `username` dan pembatasan akses peran antara **Admin Perpustakaan (`admin`)** dan **Kepala Sekolah (`kepsek`)**.
2. **Data Master Buku & Eksemplar (KIB E):** Pencatatan judul, pengarang, kategori, sumber dana (BOS, Hibah, APBD), lokasi rak, pembuatan `kode_inventaris` otomatis per eksemplar, pembaruan kondisi fisik (`Baik`, `Rusak Ringan`, `Rusak Berat`), dan cetak label inventaris.
3. **Data Peminjam:** Pengelolaan data anggota perpustakaan (Siswa & Guru) berdasarkan nomor induk (NIS/NIP).
4. **Sirkulasi Peminjaman & Pengembalian:** Validasi ketersediaan eksemplar, pencatatan jatuh tempo, perhitungan keterlambatan/denda otomatis, dan pembaruan status sirkulasi (`Tersedia`, `Dipinjam`, `Hilang/Ganti`).
5. **Pelaporan & Rekapitulasi:** Laporan rekapitulasi inventaris KIB E serta laporan riwayat transaksi dan sanksi dengan dukungan pratinjau cetak dan ekspor PDF.

---

## Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel Framework
* **Database:** MySQL / MariaDB
* **Frontend:** Laravel Blade, Tailwind CSS, Vite
* **Testing:** PHPUnit / Pest (`php artisan test`)

---

## Struktur Database (Skema Opsi B)

* `users` — Akun pengelola sistem (`admin` dan `kepsek`).
* `peminjam` — Data anggota perpustakaan (`Siswa` dan `Guru`).
* `buku` — Data katalog utama judul buku, pengarang, kategori, sumber dana, dan rak default.
* `eksemplar_buku` — Unit fisik buku yang terhubung ke `buku`, menyimpan `kode_inventaris` unik, `lokasi_rak`, `kondisi_fisik`, dan `status_sirkulasi`.
* `transaksi` — Riwayat peminjaman, pengembalian, jatuh tempo, denda, dan keterangan sanksi yang merujuk ke `id_eksemplar`, `id_peminjam`, dan `id_user`.

---

## Panduan Instalasi & Menjalankan Proyek

1. **Clone repositori dan masuk ke direktori proyek:**
   ```bash
   git clone <url-repositori-anda>
   cd perpustakaan-app
   ```

2. **Install dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di dalam file `.env`.

4. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

5. **Build asset frontend dan jalankan server lokal:**
   ```bash
   npm run build
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.

---

## Progres Pengembangan (Yang Sudah Dikerjakan)

### 1. Autentikasi & Keamanan Akses
* Login berbasis `username` + `password`, fitur **Ingat saya**, dan **Logout**.
* Registrasi akun baru dengan pilihan peran (**Admin Perpustakaan** / **Kepala Sekolah**).
* Validasi input berbahasa Indonesia: konfirmasi password, password minimal 8 karakter (kombinasi huruf + angka), dan validasi keunikan `username`.
* *Rate limiting* pada halaman login: maksimal **5 percobaan** gagal untuk mencegah *brute-force*.
* Fitur *toggle show/hide password* pada kolom kata sandi.
* `RoleMiddleware` telah disiapkan untuk pembatasan akses rute berdasarkan `role`.

### 2. Antarmuka Pengguna (UI/UX)
* **Halaman Login Split-Screen:** Panel informasi gelap (`#0F1629` Dark Navy) di sisi kiri dengan ringkasan fitur & batasan sistem, serta kartu form login terang di sisi kanan sesuai `design.md`.
* **Halaman Registrasi:** Menggunakan gaya visual *split-screen* yang selaras dengan halaman login.
* **Layout Utama Aplikasi:** Sidebar gelap navy, indikator menu aktif indigo (`#4F46E5`), topbar dengan judul halaman, badge peran pengguna, serta tombol **Keluar**.
* **Dashboard:** Menampilkan 4 kartu KPI, ringkasan kondisi fisik buku, dan tabel sirkulasi peminjaman aktif *(saat ini masih menggunakan data statis sesuai rencana bertahap; modul operasional lainnya ditandai belum tersedia)*.
* **Responsif:** Mendukung tampilan perangkat seluler (*mobile*), termasuk navigasi *sidebar off-canvas*.

### 3. Akun Demo
| Username | Password | Role |
| :--- | :--- | :--- |
| `admin` | `password` | Admin Perpustakaan |
| `kepsek` | `password` | Kepala Sekolah |

### 4. File Utama yang Telah Dibuat / Diperbarui
* `app/Http/Controllers/Auth/LoginController.php`
* `app/Http/Controllers/Auth/RegisterController.php`
* `app/Http/Requests/Auth/`
* `app/Models/User.php`
* `routes/web.php`
* `resources/views/auth/login.blade.php`
* `resources/views/auth/register.blade.php`
* `resources/views/layouts/app.blade.php`
* `resources/views/layouts/auth.blade.php`
* `resources/views/dashboard/index.blade.php`
* `database/seeders/UserSeeder.php`

### 5. Modul Data Master Buku & Eksemplar
* CRUD katalog `buku` untuk Admin, serta akses baca katalog dan pencarian untuk Kepala Sekolah.
* `KodeInventarisService` membuat kode otomatis berformat `INV-[KAT]-[DANA]-[TAHUN]-[URUT]` untuk setiap unit eksemplar dalam satu pengadaan.
* Penambahan eksemplar baru melanjutkan nomor urut terakhir berdasarkan kategori, sumber dana, dan tahun yang sama.
* Halaman kelola eksemplar menampilkan status sirkulasi, kondisi fisik, dan lokasi rak per unit. Admin dapat memperbarui kondisi fisik (`Baik`, `Rusak Ringan`, `Rusak Berat`) dan lokasi rak.
* Pencarian dan filter katalog mencakup judul, pengarang, kategori, kode inventaris, sumber dana, kondisi fisik, dan status sirkulasi.
* Cetak label KIB E tersedia dalam tata letak A4 siap cetak berisi kode inventaris, judul, pengarang, dan lokasi rak.
* Penghapusan katalog ditolak jika masih ada eksemplar yang dipinjam atau memiliki riwayat transaksi.
* Seeder buku contoh ditambahkan ke `DatabaseSeeder`.

**File utama modul:**
* `app/Http/Controllers/BukuController.php`
* `app/Services/KodeInventarisService.php`
* `app/Http/Requests/StoreBukuRequest.php`
* `app/Http/Requests/UpdateBukuRequest.php`
* `app/Http/Requests/StoreEksemplarRequest.php`
* `app/Http/Requests/UpdateEksemplarRequest.php`
* `app/Models/Buku.php`
* `app/Models/EksemplarBuku.php`
* `resources/views/buku/index.blade.php`
* `resources/views/buku/create.blade.php`
* `resources/views/buku/edit.blade.php`
* `resources/views/buku/show.blade.php`
* `resources/views/buku/label-print.blade.php`
* `database/factories/BukuFactory.php`
* `database/factories/EksemplarBukuFactory.php`
* `database/seeders/BukuSeeder.php`
* `tests/Feature/BukuTest.php`

### 6. Status Pengujian & Build
* **Automated Testing:** `27 tests passed (107 assertions)` mencakup autentikasi, registrasi, logout, pembatasan role, dashboard, CRUD katalog buku, generate kode inventaris, pembaruan kondisi eksemplar, filter katalog, serta cetak label.
* **Frontend Build:** Asset telah dikompilasi menggunakan `npm run build`.
* **Local Server:** Berjalan di `http://127.0.0.1:8000`.

> **Catatan Keamanan (Tahap Pengembangan):** Halaman registrasi saat ini masih terbuka untuk umum dengan opsi pemilihan `role` guna memudahkan pengujian. Sebelum *deployment* ke lingkungan produksi sekolah, fitur registrasi publik perlu dinonaktifkan atau dibatasi hanya untuk Admin.

---

## Roadmap Selanjutnya
* [x] **Modul Data Master Buku & Eksemplar:** CRUD katalog `buku`, `KodeInventarisService` untuk generate kode inventaris otomatis, manajemen kondisi fisik per eksemplar, dan cetak label KIB E.
* [ ] **Modul Data Peminjam:** CRUD data Siswa dan Guru.
* [ ] **Modul Sirkulasi:** Transaksi peminjaman & pengembalian dengan `SirkulasiService` (`DB::transaction`) dan perhitungan denda keterlambatan.
* [ ] **Integrasi Dashboard & Laporan:** Menghubungkan KPI dashboard ke data database nyata serta menyusun halaman rekap inventaris dan riwayat sanksi siap cetak/PDF.