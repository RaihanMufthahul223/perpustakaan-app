# UI/UX & Component Design Document
**Nama Sistem:** SI-ASET BUKU — Inventaris KIB E & Sirkulasi Perpustakaan Sekolah  
**Stack Antarmuka:** Laravel Blade + Tailwind CSS  

---

## 1. Identitas Visual & Design System

Mengacu pada standar tampilan modern *clean-enterprise* untuk administrasi sekolah:

### A. Palet Warna (Color Tokens)
* **Dark Sidebar & Hero Panel:** Deep Midnight Navy (`#0F1629` / `slate-950`) dengan aksen permukaan kartu gelap (`#182238`).
* **Primary Brand & CTA:** Royal Indigo (`#4F46E5` / `indigo-600`, hover `#4338CA` / `indigo-700`) untuk ikon logo, tombol utama (*Masuk*, *Simpan*, *Tambah Buku*), dan indikator menu aktif.
* **Canvas / Workspace Area:** Cool Off-White (`#F8FAFC` / `slate-50`) dengan kartu konten putih bersih (`#FFFFFF`), sudut membulat (`rounded-xl` / `12px–16px`), dan bayangan halus (`shadow-sm` / `shadow-lg` pada kartu fokus).
* **Teks & Tipografi:**
  * Heading utama: `#0F172A` (`slate-900`, SemiBold/Bold)
  * Teks sekunder & subjudul: `#64748B` (`slate-500`)
  * Teks pada latar gelap: `#FFFFFF` (utama) dan `#94A3B8` (`slate-400`, deskripsi).
* **Indikator Status (`Badge`):**
  * `Tersedia` / `Baik` / `Dikembalikan`: Hijau (`bg-emerald-100 text-emerald-800`)
  * `Dipinjam` / `Rusak Ringan`: Kuning/Amber (`bg-amber-100 text-amber-800`)
  * `Hilang/Ganti` / `Rusak Berat`: Merah (`bg-red-100 text-red-800`)
* **Tipografi:** Sans-serif modern (`Inter` atau `Plus Jakarta Sans`) untuk keterbacaan form dan tabel, serta `JetBrains Mono` / *monospace* untuk kode inventaris (`kode_inventaris`) dan NIS/NIP (`nomor_induk`).

---

## 2. Desain Halaman Login (`resources/views/auth/login.blade.php`)

Halaman autentikasi menggunakan tata letak **Split-Screen 2 Kolom (45% Panel Informasi Gelap / 55% Area Form Terang)**:

1. **Panel Kiri (`#0F1629` — Branding & Informasi Sistem):**
   * **Header Logo:** Ikon buku putih di dalam kotak membulat ungu-biru (`#4F46E5`), judul **"SI-ASET BUKU"** dan subjudul *"Inventaris KIB E Sekolah"*.
   * **Hero Copy:** Judul besar **"Inventaris Aset Buku Sekolah"** disertai ringkasan: *"Kelola data buku, peminjaman dan pengembalian, serta laporan inventaris KIB E dalam satu tempat."*
   * **Highlight Fitur (3 Item dengan Ikon Kotak Gelap `#182238`):**
     * *Data Master Buku*
     * *Sirkulasi Pinjam/Kembali*
     * *Pelaporan & Rekap*
   * **Banner Informasi di Bagian Bawah (`#182238`):** Label kuning **"Batasan Sistem"** dengan poin:
     * *Standalone internal sekolah (Non-BPKAD/Dinas).*
     * *Pencatatan sanksi manual (Non-e-wallet).*
2. **Panel Kanan (`#F8FAFC` — Kartu Login Terpusat):**
   * **Kartu Putih (`max-w-md`, `rounded-2xl`, `shadow-lg`):**
     * Judul **"Masuk ke Akun"** dan subjudul *"Khusus pengelola perpustakaan dan sarpras"*.
     * Input **Username \*** (`Masukkan username`).
     * Input **Kata Sandi \*** (`Masukkan kata sandi`) dilengkapi tombol ikon mata (*show/hide password*).
     * Checkbox **Ingat saya**.
     * Tombol lebar penuh (`w-full`, `#4F46E5`) berlabel **Masuk**.
     * Teks bantuan di bawah tombol: *"Lupa kata sandi? Hubungi admin sekolah."*

---

## 3. Tata Letak Aplikasi Utama (`resources/views/layouts/app.blade.php`)

Untuk menjaga konsistensi visual setelah pengguna berhasil masuk, aplikasi utama mempertahankan kombinasi **Sidebar Dark Navy (`#0F1629`)** dan **Workspace Putih/Abu Terang (`#F8FAFC`)**:

* **Sidebar Kiri (`#0F1629`):**
  * Bagian atas menampilkan identitas **SI-ASET BUKU** (`Inventaris KIB E Sekolah`).
  * Item menu navigasi menggunakan gaya ikon dalam kotak membulat (`#182238` saat normal, `#4F46E5` saat aktif):
    * **Dashboard** *(Admin & Kepsek)*
    * **Data Master Buku** *(Admin — Katalog & Eksemplar KIB E)*
    * **Data Peminjam** *(Admin — Siswa & Guru)*
    * **Sirkulasi Pinjam/Kembali** *(Admin)*
    * **Katalog & Pencarian** *(Admin & Kepsek)*
    * **Pelaporan & Rekap** *(Admin & Kepsek — Inventaris & Riwayat Sanksi)*
* **Topbar & Header Konten:**
  * Menampilkan judul halaman aktif, badge peran pengguna (`Admin Perpustakaan` atau `Kepala Sekolah`), dan tombol **Keluar (Logout)**.

---

## 4. Rancangan Antarmuka Modul Operasional

### A. Dashboard (`dashboard/index.blade.php`)
* **4 Kartu Statistik (KPI Cards):** Total Judul & Eksemplar, Eksemplar Tersedia, Buku Sedang Dipinjam, serta Eksemplar Rusak/Hilang.
* **Tabel Jatuh Tempo:** Daftar peminjaman aktif yang mendekati atau melewati tenggat pengembalian dengan tombol aksi cepat menuju form pengembalian.

### B. Data Master Buku & Eksemplar (`buku/index.blade.php` & `buku/create.blade.php`)
* **Daftar Katalog:** Menampilkan Judul, Pengarang, Kategori, Sumber Dana, Rak Default, Total Eksemplar, dan ringkasan ketersediaan, serta tombol **Kelola Eksemplar** & **Cetak Label KIB E**.
* **Form Tambah Buku:** Input Judul, Pengarang, Kategori, Sumber Dana (`BOS Reguler`, `BOS Kinerja`, `APBD`, `Hibah`), Lokasi Rak, dan **Jumlah Eksemplar** untuk men-generate kode inventaris otomatis.

### C. Sirkulasi Pinjam/Kembali (`sirkulasi/pinjam.blade.php` & `sirkulasi/kembali.blade.php`)
* **Form Peminjaman:** Input `Nomor Induk` peminjam dan *scan*/input `Kode Inventaris` eksemplar dengan pratinjau validasi status `Tersedia` sebelum konfirmasi simpan.
* **Form Pengembalian:** Pencarian transaksi aktif lewat `Kode Inventaris` atau `Nomor Induk`, perhitungan otomatis hari keterlambatan & estimasi denda, serta pembaruan kondisi fisik buku (`Baik`, `Rusak Ringan`, `Rusak Berat`, atau `Hilang/Ganti`).

### D. Pelaporan & Cetak (`laporan/inventaris.blade.php` & `layouts/print.blade.php`)
* Panel filter periode/kategori/sumber dana dengan tombol **Tampilkan**, **Cetak (Print)**, dan **Export PDF**.
* Mode cetak (`layouts/print.blade.php`) menghilangkan *sidebar* gelap dan menampilkan format dokumen putih bersih lengkap dengan kop sekolah serta kolom tanda tangan **Kepala Sekolah** dan **Petugas Perpustakaan**.