# Sistem Informasi Manajemen & POS - Warkop Stencu

Proyek ini merupakan sistem informasi manajemen operasional dan kasir (Point of Sale) digital yang dirancang untuk menggantikan pencatatan transaksi dan inventarisasi manual pada **Warkop Stencu**. 

Proyek ini disusun dan dikembangkan sebagai tugas besar untuk memenuhi salah satu syarat kelulusan pada mata kuliah **Manajemen Administrasi dan Basis Data**.

---

## 🚀 Latar Belakang & Tujuan
Berdasarkan hasil analisis wawancara operasional, Warkop Stencu sebelumnya melakukan pencatatan transaksi masuk, pengeluaran harian, serta kontrol stok bahan baku secara manual menggunakan buku bulanan. Hal tersebut menimbulkan beberapa hambatan utama, yaitu:
*   Risiko selisih harga antara catatan transaksi dengan struk yang diterima pelanggan.
*   Kesulitan pelacakan data transaksi masa lalu yang rentan hilang atau rusak.
*   Pembuatan laporan harian dan bulanan yang membutuhkan waktu lama (15-30 menit per hari).
*   Kesulitan mengontrol ketersediaan bahan baku yang hampir habis.

**Sistem ini hadir sebagai solusi digital untuk:**
1.  Mengotomatiskan perhitungan kasir guna menghindari kesalahan hitung/kembalian.
2.  Mendukung skema pemesanan fleksibel seperti **"Bayar Belakang" (Pay Later)** dan penambahan menu pada tagihan meja aktif pelanggan sebelum lunas.
3.  Memantau persediaan bahan baku secara real-time dengan pemberitahuan otomatis **"Stok Menipis"** jika stok di bawah ambang batas minimum.
4.  Merekam histori masuk/keluar stok barang belanja (Mutasi Stok).
5.  Menghasilkan laporan laba kotor harian/bulanan serta daftar menu terlaris secara instan dalam 1 detik.

---

## 🛠️ Spesifikasi Teknologi
Sistem dibangun menggunakan standardisasi teknologi modern berikut:
*   **Back-End Core:** Laravel 13 & PHP 8.3+
*   **Database:** MySQL / MariaDB (Eloquent ORM)
*   **Front-End Styling:** Bootstrap 5, FontAwesome 6, & Custom Coffee-Themed Premium CSS
*   **Interactive Components:** DataTables (tabel interaktif, pencarian, & paginasi otomatis)
*   **Feedback System:** SweetAlert2 (pop-up konfirmasi dan notifikasi interaktif)
*   **Authentication & Authorization:** Laravel Session Auth dengan Middleware Multi-Role

---

## 📂 Struktur Database & Relasi (Basis Data)
Sistem memiliki 8 entitas tabel utama yang terintegrasi di dalam database MySQL:
1.  **`users`**: Menyimpan data akun pengguna dengan peran hak akses (*Boss*, *Assistant*, *Cashier*).
2.  **`kategori_menus`**: Menyimpan pengelompokan menu warkop (misal: *Coffee*, *Non-Coffee*).
3.  **`menus`**: Menyimpan daftar 68+ menu warkop dengan kode otomatis (*MN0001, MN0002*), harga, foto representatif, dan deskripsi. Relasi *Many-to-One* ke `kategori_menus`.
4.  **`mejas`**: Menyimpan nomor meja dan status kapasitas (*Kosong, Dipakai, Reservasi*).
5.  **`bahan_bakus`**: Menyimpan inventarisasi bahan mentah beserta stok minimum penanda peringatan belanja.
6.  **`mutasi_stoks`** / **`stock_histories`**: Mencatat keluar-masuk stok barang belanja oleh Asisten Boss. Relasi *Many-to-One* ke `bahan_bakus`.
7.  **`transaksis`**: Mencatat data kepala invoice, total bayar, kasir bertugas, meja, dan metode bayar (*Tunai* / *Transfer*). Relasi *Many-to-One* ke `users`.
8.  **`detail_transaksis`**: Mencatat detail item belanja per invoice. Relasi *Many-to-One* ke `transaksis` dan `menus`.

---

## 🔑 Multi-User Roles (Manajemen Hak Akses)
Sistem membatasi hak akses berdasarkan peran kerja pegawai untuk menjaga keamanan data administrasi warkop:
*   **Boss (Owner):** Akses penuh ke seluruh sistem, statistik keuangan, perubahan harga menu, manajemen data karyawan, bahan baku, meja, dan cetak laporan bulanan.
*   **Assistant (Asisten Boss):** Berwenang mengontrol persediaan gudang, mencatat mutasi stok (masuk/keluar), serta memantau ketersediaan meja.
*   **Cashier (Kasir):** Akses terbatas khusus pada halaman kasir POS (Point of Sale), riwayat transaksi harian kasir, cetak struk belanja pelanggan, dan profil kasir. Kasir dilarang keras mengakses laporan keuangan bulanan maupun mengubah harga dasar menu.

---

## 👥 Nama Kelompok / Penyusun
Proyek ini diselesaikan oleh kelompok mahasiswa berikut:

1.  **RAGIL RAFIKY ABIMAYU** - `240180135`
2.  **M. ADRIAN AZHAR BATU BARA** - `240180130`
3.  **KHAIRUL AMRI** - `240180095`

---
*Sistem Informasi Manajemen & POS Warkop Stencu - Lisensi Akademik - @ 2026*
