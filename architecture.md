# System Architecture Document
**Proyek:** Sistem Pengelolaan Aset & Sirkulasi Buku Perpustakaan Sekolah  

---

## 1. Gambaran Umum Arsitektur (3-Tier Architecture)
Sistem dirancang menggunakan pola **3-Tier Web Architecture** berbasis framework **Laravel** yang dijalankan pada server internal sekolah (atau hosting lokal/cloud):

1. **Client Tier (Presentation Layer):**
   * Web Browser (Admin Perpustakaan & Kepala Sekolah) mengakses antarmuka responsif berbasis Blade Template.
   * Printer Lokal terhubung langsung melalui fitur cetak browser (`window.print()`) dan PDF generator untuk mencetak label KIB E serta dokumen laporan resmi.
2. **Application Tier (Web Server & Laravel App Engine):**
   * Menangani routing HTTP/HTTPS lokal, autentikasi sesi, otorisasi berbasis peran (*Role-Based Access Control* / RBAC), validasi input, serta logika bisnis pada lapisan *Service*.
3. **Data Tier (Persistence Layer):**
   * Relational Database Management System (**MySQL / MariaDB**) yang menyimpan tabel `users`, `peminjam`, `buku`, `eksemplar_buku`, dan `transaksi` dengan batasan integritas referensial (*foreign key*).

---

## 2. Struktur Komponen Aplikasi (Laravel MVC + Service Layer)

```text
app/
├── Http/
│   ├── Controllers/          # Menerima request HTTP & mengembalikan response/view
│   ├── Middleware/           # RoleMiddleware (pembatasan akses admin vs kepsek)
│   └── Requests/             # FormRequest untuk validasi input server-side
├── Models/                   # Eloquent ORM (User, Buku, EksemplarBuku, Peminjam, Transaksi)
└── Services/
    ├── KodeInventarisService.php   # Generator kode inventaris unik per eksemplar
    └── SirkulasiService.php        # Orkestrasi pinjam/kembali dalam DB::transaction
```

### Pemisahan Tanggung Jawab
* **Controllers** dijaga tetap tipis (*thin controllers*); hanya menangani *request*, memanggil *Service* atau *Model*, lalu merender *View* atau melakukan *redirect*.
* **`KodeInventarisService`** bertanggung jawab menghitung nomor urut terakhir berdasarkan kategori/tahun dan membuat `N` baris pada `eksemplar_buku` saat pengadaan baru ditambahkan.
* **`SirkulasiService`** membungkus proses peminjaman dan pengembalian ke dalam `DB::transaction()` dan *pessimistic locking* (`lockForUpdate()`) pada baris `eksemplar_buku` untuk mencegah dua petugas meminjamkan eksemplar yang sama secara bersamaan.

---

## 3. Desain Skema Database (Opsi B — Normalized)

Pemisahan entitas katalog (`buku`) dan unit fisik (`eksemplar_buku`) memastikan setiap buku memiliki identitas fisik dan riwayat sirkulasi independen.

```text
+------------------+       +-----------------------+       +-------------------+
|      users       |       |       transaksi       |       |     peminjam      |
+------------------+       +-----------------------+       +-------------------+
| id_user (PK)     |<---+  | id_transaksi (PK)     |  +--->| id_peminjam (PK)  |
| nama_lengkap     |    +--| id_user (FK)          |  |    | nomor_induk (UQ)  |
| username (UQ)    |       | id_peminjam (FK)      |--+    | nama_peminjam     |
| password         |       | id_eksemplar (FK)     |--+    | status_peminjam   |
| role             |       | tanggal_pinjam        |  |    | kelas_jabatan     |
+------------------+       | tanggal_jatuh_tempo   |  |    | no_hp             |
                           | tanggal_kembali       |  |    +-------------------+
                           | status_transaksi      |  |
                           | denda                 |  |    +-------------------+
+------------------+       | keterangan_sanksi     |  |    |  eksemplar_buku   |
|       buku       |       +-----------------------+  |    +-------------------+
+------------------+                                  +--->| id_eksemplar (PK) |
| id_buku (PK)     |<--------------------------------------| id_buku (FK)      |
| judul            |                                       | kode_inventaris   |
| pengarang        |                                       | lokasi_rak        |
| kategori         |                                       | kondisi_fisik     |
| sumber_dana      |                                       | status_sirkulasi  |
| lokasi_rak_def   |                                       +-------------------+
+------------------+
```

### Strategi Indexing
* `buku`: index pada `judul`, `kategori`, dan `sumber_dana` untuk mempercepat pencarian katalog.
* `eksemplar_buku`: `UNIQUE` index pada `kode_inventaris` (untuk pemindaian *barcode*/input cepat saat sirkulasi) dan index pada `status_sirkulasi`.
* `peminjam`: `UNIQUE` index pada `nomor_induk`.
* `transaksi`: index pada `status_transaksi` dan *foreign keys* (`id_eksemplar`, `id_peminjam`, `id_user`).

---

## 4. Alur Data Utama (Sequence Overview)
1. **Pencatatan Buku Baru:** `Admin` $\rightarrow$ `BukuController` $\rightarrow$ `StoreBukuRequest` $\rightarrow$ `KodeInventarisService` $\rightarrow$ Insert ke `buku` & batch insert ke `eksemplar_buku` $\rightarrow$ Database.
2. **Peminjaman Buku:** `Admin` $\rightarrow$ `SirkulasiController` $\rightarrow$ `SirkulasiService` $\rightarrow$ Lock & cek `eksemplar_buku` (`status_sirkulasi == Tersedia` & `kondisi_fisik != Rusak Berat`) $\rightarrow$ Insert `transaksi` & update `eksemplar_buku.status_sirkulasi = 'Dipinjam'`.
3. **Pengembalian Buku:** `Admin` $\rightarrow$ `SirkulasiController` $\rightarrow$ `SirkulasiService` $\rightarrow$ Hitung keterlambatan $\rightarrow$ Update `transaksi` (`tanggal_kembali`, `denda`, `keterangan_sanksi`, `status_transaksi`) & update `eksemplar_buku` (`kondisi_fisik`, `status_sirkulasi`).
4. **Pelaporan:** `Admin / Kepsek` $\rightarrow$ `LaporanController` $\rightarrow$ Query agregasi `buku`, `eksemplar_buku`, dan `transaksi` $\rightarrow$ Render pratinjau tabel atau unduh dokumen cetak/PDF.