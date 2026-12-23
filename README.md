# TaniLoka Inventory — Starterkit CodeIgniter 3 Berbasis RBAC

Sistem informasi inventori produk dan stok toko pertanian (benih, pupuk, pestisida, alat pertanian, pakan ternak).
Dibangun di atas **CodeIgniter 3.1.13** dengan template **Argon Dashboard** dan pengendalian akses **RBAC**
(*Role-Based Access Control*): setiap pengguna hanya melihat dan membuka menu yang diizinkan bagi rolenya.

Proyek ini dibuat untuk mata kuliah **Aplikasi Berbasis Platform** (ITB STIKOM Bali) oleh **Danesh Rizki Faizan** (NIM 210040004).

> **Data pada aplikasi adalah data contoh (dummy).** Produk, harga, dan mutasi stok dibuat untuk pengembangan dan pengujian,
> bukan data transaksi toko yang sebenarnya.

## Fitur

| Modul | Administrator | Operator |
|---|---|---|
| Login / logout (Bcrypt, CSRF, akun nonaktif ditolak) | ✔ | ✔ |
| Dashboard (kartu ringkasan, grafik stok per kategori, produk perlu restok, mutasi terbaru) | ✔ | ✔ |
| Data Produk (CRUD, cari nama/SKU, filter kategori dan status stok, paginasi) | kelola | hanya lihat |
| Kategori Produk (CRUD) | ✔ | — |
| Mutasi Stok (masuk, keluar, koreksi; riwayat dengan filter) | ✔ | ✔ |
| Manajemen Role dan matriks hak akses menu | ✔ | — |
| Manajemen User (tambah, ubah, hapus, aktif/nonaktif) | ✔ | — |
| Profil Saya (ubah nama, ganti password) | ✔ | ✔ |

Akses di luar izin role dijawab halaman **HTTP 403 (Akses Ditolak)**, bukan hanya disembunyikan dari sidebar.

## Kebutuhan

- PHP 7.4 atau lebih baru (ekstensi `mysqli`), MySQL/MariaDB (InnoDB, utf8mb4), Apache dengan `mod_rewrite` dan `AllowOverride All`.
- Laragon (Apache + MySQL) sudah memenuhi semuanya.
- Koneksi internet hanya untuk memuat font Google pada tampilan; bila offline, aplikasi memakai font sistem dan tetap berfungsi.

## Instalasi di Laragon

1. Salin seluruh folder proyek ini ke `C:\laragon\www\ci3-rbac-taniloka-p14` (atau `D:\laragon\www\...`).
   Pastikan folder `system/`, `assets/`, dan berkas `.htaccess` ikut tersalin.
2. Jalankan Laragon (**Start All**).
3. Impor basis data: buka phpMyAdmin atau HeidiSQL dan impor berkas `database/db_taniloka_rbac.sql`.
   Berkas itu membuat basis data `db_taniloka_rbac` sendiri, jadi tidak perlu membuat basis data lebih dulu.
   Lewat terminal Laragon: `mysql -u root < database/db_taniloka_rbac.sql`
4. Buka **http://localhost/ci3-rbac-taniloka-p14/** di browser.

Pengaturan basis data bawaan (user `root`, tanpa password, host `localhost`) cocok dengan Laragon. Untuk lingkungan lain, ubah lewat
variabel lingkungan `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `DB_PORT`, atau edit `application/config/database.php`.
`base_url` dihitung otomatis dari alamat yang dipakai, sehingga tidak perlu diubah saat pindah folder atau domain.

## Akun demo

| Role | Email | Password | Catatan |
|---|---|---|---|
| Administrator | `admin@mail.com` | `admin123` | Akses penuh (7 menu) |
| Operator | `operator@mail.com` | `operator123` | Dashboard, Data Produk (hanya lihat), Mutasi Stok, Profil Saya |
| Operator (nonaktif) | `nonaktif@mail.com` | `operator123` | `is_active = 0`, login ditolak (untuk menguji pemblokiran akun) |

Mengimpor ulang `database/db_taniloka_rbac.sql` mengembalikan seluruh data ke keadaan awal.

## Struktur folder

```
application/
  config/        config.php (base_url dinamis, CSRF, sesi), database.php (env), routes.php, autoload.php
  controllers/   Auth, Dashboard, Produk, Kategori, Stok, Roles, Users, Profile
  core/          MY_Controller.php  (MY_Controller + Secure_Controller: login + check_access)
  helpers/       rbac_helper.php    (check_access, require_admin, rupiah, stock_status, ...)
  models/        Rbac_model, Role_model, User_model, Category_model, Product_model, Stock_model
  views/         layout/, auth/, dashboard/, produk/, kategori/, stok/, roles/, users/, profile/, errors/
assets/          Argon Dashboard (css, js, img), Font Awesome Free (lokal), taniloka.css
database/        db_taniloka_rbac.sql
system/          inti CodeIgniter 3.1.13
tests/           test_rbac.py (uji HTTP otomatis), hasil_uji.txt
```

## Cara kerja RBAC

Empat tabel inti: `roles`, `users`, `menus`, `role_access_menu`.

1. `menus.url` menyimpan **segmen pertama URL** sebuah controller (misalnya `produk`).
2. `role_access_menu` memetakan role ke menu yang boleh dibuka.
3. Controller yang dilindungi mewarisi `Secure_Controller` (`application/core/MY_Controller.php`). Pada setiap request ia memanggil
   `require_login()` lalu `check_access()`, yang mencocokkan segmen pertama URL dengan menu milik role pengguna.
   Bila tidak ada, `show_403()` mengirim HTTP 403.
4. Pengguna dan role dibaca ulang dari database pada **setiap request**, sehingga perubahan hak akses atau penonaktifan akun langsung berlaku
   tanpa login ulang.
5. Aksi khusus Administrator di dalam menu yang dibagi (tambah/ubah/hapus produk) memakai `require_admin()`.

### Menambah modul baru

1. Buat controller yang `extends Secure_Controller`, misalnya `application/controllers/Supplier.php`.
2. Daftarkan menunya: `INSERT INTO menus (menu_name, url, icon, sort_order) VALUES ('Pemasok', 'supplier', 'fas fa-truck', 8);`
3. Beri akses ke role lewat halaman **Manajemen Role → Atur Akses** (atau isi `role_access_menu`).

Tidak ada kode lain yang perlu diubah: sidebar dan pemeriksaan akses membaca tabel `menus` dan `role_access_menu`.

## Keamanan yang diterapkan

Password Bcrypt (`password_hash`), perlindungan CSRF, cookie `httponly`, ID sesi diperbarui saat login, pesan login seragam
(tidak membocorkan apakah email terdaftar), keluaran di-escape dengan `html_escape`, perubahan data hanya lewat POST,
mutasi stok dalam satu transaksi dengan penguncian baris (`SELECT ... FOR UPDATE`), folder `application/` dan `system/` diblokir dari browser.

## Pengujian

`tests/test_rbac.py` menjalankan skenario HTTP terhadap aplikasi yang berjalan: tamu dan CSRF, validasi login, sidebar per role,
403 untuk Operator (8 URL GET, 2 URL aksi admin, 7 permintaan POST), CRUD produk, filter, paginasi, uji XSS, mutasi stok dan integritasnya,
perubahan hak akses yang langsung berlaku, manajemen user, kategori, profil/password, dan pemblokiran folder `application/` dan `system/`.

```
pip install requests
python tests/test_rbac.py http://localhost/ci3-rbac-taniloka-p14/            # mode HTTP saja
python tests/test_rbac.py http://localhost/ci3-rbac-taniloka-p14/ --db       # mode lengkap (perlu klien mysql/mariadb)
```

**Impor ulang `database/db_taniloka_rbac.sql` sebelum menjalankan mode HTTP saja.** Skrip menambah, mengubah, dan menghapus data uji.
Mode `--db` mengimpor ulang SQL sendiri dan ikut memeriksa isi basis data; atur koneksinya dengan `TEST_DB_HOST`, `TEST_DB_PORT`
(bawaan 3306), `TEST_DB_USER`, `TEST_DB_PASS`.

### Lingkungan yang sudah diuji (apa adanya)

| Diuji | Hasil |
|---|---|
| CodeIgniter 3.1.13, PHP 8.3.6 (mod_php), Apache 2.4, MariaDB 10.11, Linux, aplikasi di subfolder dengan `.htaccess` | 161 dari 161 lulus (mode `--db`), 147 dari 147 (mode HTTP saja). Lihat `tests/hasil_uji.txt` |
| Pemeriksaan sintaks PHP 7.4 pada seluruh 73 berkas di `application/` | 0 masalah |

**Belum diuji:** Laragon sungguhan (PHP 7.4.19, MySQL bawaan Laragon), hosting publik, browser dan perangkat lain, serta pengujian oleh pengguna sungguhan.
Jalankan sendiri langkah instalasi di atas dan skrip uji pada lingkungan tujuan sebelum dipakai atau dipresentasikan.

## Catatan saat hosting

- Ganti `encryption_key` di `application/config/config.php` dengan string acak yang panjang.
- Gunakan akun basis data khusus (bukan `root`) lewat variabel lingkungan atau `database.php`.
- **Hapus atau ganti password akun demo.** Jangan menjalankan akun `admin123` / `operator123` di internet.
- Jalankan dalam mode produksi: setel variabel lingkungan `CI_ENV=production` (atau ubah `ENVIRONMENT` di `index.php`) agar galat PHP tidak tampil ke pengunjung.
- Pastikan folder `application/cache/sessions` dan `application/logs` dapat ditulis oleh web server.

## Kredit dan lisensi

- [CodeIgniter 3](https://codeigniter.com/) — lisensi MIT (lihat `license.txt`).
- [Argon Dashboard](https://github.com/creativetimofficial/argon-dashboard) oleh Creative Tim — lisensi MIT (`assets/ARGON-LICENSE.md`).
  Berkas font ikon Nucleo bawaan repositori Argon ternyata rusak, sehingga ikon diganti dengan Font Awesome Free yang dihosting lokal.
- [Font Awesome Free 7](https://fontawesome.com/license/free) — ikon CC BY 4.0, font SIL OFL 1.1, kode MIT (`assets/vendor/fontawesome/LICENSE.txt`).
- [Chart.js](https://www.chartjs.org/) (dibundel bersama Argon) — lisensi MIT.
