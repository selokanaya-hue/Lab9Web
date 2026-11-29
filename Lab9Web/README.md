# Lab9Web - Praktikum 9: PHP Modular

| | |
|---|---|
| **Nama** | Kanaya Tabitha Sely Seloven |
| **NIM** | 312510086 |
| **Mata kuliah** | Pemrograman Web |
| **Topik** | PHP Modular (template, function, routing, refactoring CRUD) |

## 1. Tujuan Project
Memodularisasi aplikasi CRUD `data_barang` (database `latihan1`, hasil Praktikum 8) sehingga:
1. header, navigasi, dan footer dipakai bersama lewat template;
2. function umum dikumpulkan di `helpers/functions.php`;
3. koneksi database hanya dikelola di `config/database.php`;
4. seluruh halaman diakses melalui router `index.php?page=...` dengan whitelist dan halaman 404;
5. operasi ubah dan hapus data diproses di server dengan validasi, prepared statement, dan perlindungan CSRF.

## 2. Kebutuhan Perangkat
- XAMPP (Apache + MySQL/MariaDB) atau Laragon, PHP 7.4 atau lebih baru
- Browser, Visual Studio Code, Git
- Database `latihan1` dengan tabel `data_barang` dari Praktikum 8 (atau impor `database/latihan1.sql`)

## 3. Cara Menjalankan
1. Salin folder `Lab9Web` ke `C:\xampp\htdocs\Lab9Web`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pastikan database `latihan1` dan tabel `data_barang` ada. Jika belum, tab **Import** lalu pilih `database/latihan1.sql`.
4. Sesuaikan user/password di `config/database.php` bila berbeda (bawaan XAMPP: `root`, tanpa password).
5. Buka `http://localhost/Lab9Web/index.php`.
6. Halaman latihan: `http://localhost/Lab9Web/latihan/01-include/uji-include.php`, `.../02-template/home.php`, `.../03-function/latihan-function.php`.

## 4. Struktur Direktori
```
Lab9Web/
├── index.php                  # titik masuk + router (whitelist)
├── .htaccess                  # opsional: URL rewrite
├── config/
│   └── database.php           # satu-satunya koneksi database (MySQLi)
├── views/
│   ├── header.php             # awal HTML + navigasi (menu aktif)
│   ├── footer.php             # penutup halaman
│   ├── dashboard.php  profil.php  kontak.php  404.php
├── helpers/
│   └── functions.php          # e(), formatRupiah(), hitungDiskon(), validasiEmail(), ringkasTeks(), url(), CSRF, flash, upload
├── modules/
│   └── barang/                # list.php  add.php  edit.php  delete.php
├── assets/
│   ├── css/style.css
│   ├── js/
│   └── img/                   # gambar barang hasil upload
├── database/latihan1.sql
├── latihan/                   # latihan bagian C, D, E modul
│   ├── 01-include/  02-template/  03-function/
└── screenshots/               # bukti screenshot laporan
```

| Folder/File | Tanggung jawab |
|---|---|
| `index.php` | Membaca `?page=`, mencocokkan dengan whitelist, memuat header, konten, footer |
| `config/` | Konfigurasi dan koneksi database |
| `views/` | Komponen tampilan bersama dan halaman non-CRUD |
| `helpers/` | Function umum yang dipakai banyak modul |
| `modules/barang/` | Fitur CRUD data barang |
| `assets/` | File statis (CSS, JS, gambar) |

## 5. Daftar Rute
| Rute (`index.php?page=`) | File | Keterangan |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan data barang |
| `barang/list` | `modules/barang/list.php` | Daftar barang |
| `barang/add` | `modules/barang/add.php` | Form dan proses tambah |
| `barang/edit&id=N` | `modules/barang/edit.php` | Form dan proses ubah |
| `barang/delete` | `modules/barang/delete.php` | Hapus (hanya POST + CSRF) |
| `profil` | `views/profil.php` | Profil mahasiswa |
| `kontak` | `views/kontak.php` | Form kontak (memakai `validasiEmail()`) |
| *lainnya* | `views/404.php` | Status HTTP 404 |

## 6. Langkah Praktikum
### Langkah 1 - Menguji include dan require (bagian C)
1. Buat folder `lab9_php_modular` (di proyek ini: `latihan/01-include/`).
2. Buat `pesan.php`, `uji-include.php`, dan `uji-require.php`.
3. Jalankan `uji-include.php`, lalu ubah nama `pesan.php` menjadi `pesan_x.php` dan jalankan lagi.
4. Ulangi untuk `uji-require.php`.

| Percobaan | Hasil |
|---|---|
| `include`, file ada | Teks "Sebelum", isi `pesan.php`, "Sesudah" tampil |
| `include`, file tidak ada | Muncul **Warning**, program **tetap berlanjut** sehingga "Sesudah pemanggilan" tetap tampil |
| `require`, file tidak ada | Muncul **Fatal error**, program **berhenti**, "Sesudah pemanggilan" tidak tampil |

### Langkah 2 - Template layout (bagian D, Latihan 1)
Folder `latihan/02-template/`: `header.php` dan `footer.php` dipakai bersama oleh `home.php`, `profil.php`, `kontak.php` melalui `require_once`. Tidak ada salinan kode header/footer di file halaman.

**Analisis hasil:**
- *Bagian yang dipakai bersama:* DOCTYPE, head, judul, navigasi, dan footer.
- *Jika teks navigasi diubah di header.php:* perubahan tampil otomatis di semua halaman karena hanya ada satu sumber.
- *Mengapa konten tidak seluruhnya di header.php:* header hanya untuk bagian yang sama di semua halaman. Konten tiap halaman berbeda, jadi harus berada di file halamannya.
- *Manfaat require_once:* kode tidak diulang (DRY), perubahan cukup di satu tempat, file tidak termuat dua kali, dan jika file hilang program berhenti dengan jelas.

### Langkah 3 - Function (bagian E, Latihan 2)
`latihan/03-function/helpers.php` berisi `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, `hitungTotal()`, `hitungDiskon()`, `formatRupiah()`, `e()`. Function dipanggil dari dua halaman berbeda (`latihan-function.php` dan `contoh-panggil.php`).

`helpers/functions.php` pada aplikasi utama berisi `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, `e()` (empat function wajib dan satu escaping), dipakai pada halaman `dashboard`, `barang/list`, dan `kontak`.

### Langkah 4 - Struktur direktori (bagian F)
Dibuat folder `config`, `views`, `helpers`, `modules/barang`, `assets` sesuai acuan modul. Modul `user` pada contoh modul diganti `barang` karena data aplikasi adalah barang.

### Langkah 5 - Router aman (bagian G, Latihan 3)
`index.php` memakai array `$routes` (whitelist) dengan 7 rute. Input `page` tidak pernah dipakai langsung sebagai path file. Jika `page` tidak terdaftar, kosong, atau bukan string (misal `?page[]=x`), router mengirim status **404** dan memuat `views/404.php`.

### Langkah 6 - Refactoring CRUD (bagian I, Latihan 4)
1. Salin project Praktikum 8 sebagai project baru (project asli tidak diubah).
2. Koneksi dipindah ke `config/database.php` dan dimuat sekali dari `index.php` dengan `require_once`.
3. Header, navigasi, footer dipindah ke `views/`.
4. Function umum dipindah ke `helpers/functions.php`.
5. Halaman CRUD dikelompokkan ke `modules/barang/`.
6. `index.php` menjadi router, semua tautan memakai `url()` => `index.php?page=...`.
7. Penambahan keamanan: prepared statement, validasi server, hapus lewat POST + CSRF, upload gambar divalidasi.

### Tantangan mandiri yang dikerjakan
- **Menu aktif:** fungsi `is_active()` dan class `.active` pada navigasi.
- **Flash message:** `flash_set()` dan `flash_render()` untuk pesan sukses/gagal setelah CRUD.
- **URL rewrite:** `.htaccess` disertakan. Aktifkan `mod_rewrite` dan `AllowOverride All`, lalu uji `http://localhost/Lab9Web/barang/list`.

## 7. Pengujian
| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `index.php` | Dashboard tampil |
| 2 | `?page=barang/list` | Daftar barang tampil |
| 3 | `?page=barang/add`, isi form, simpan | Data masuk dan muncul pesan sukses |
| 4 | Klik **Ubah**, ganti data | Data berubah dan muncul pesan sukses |
| 5 | Klik **Hapus**, konfirmasi | Data terhapus dan muncul pesan sukses |
| 6 | `?page=admin/rahasia` | Halaman 404 (status 404) |
| 7 | `?page=` (kosong) dan `?page[]=x` | Halaman 404, tidak ada error |
| 8 | Buka `?page=barang/delete` langsung | 405, data tidak terhapus |
| 9 | Kirim form kontak dengan email salah | Pesan error validasi |

## 8. Screenshot
Simpan di folder `screenshots/` dengan nama berikut.

1. Struktur direktori: ![struktur](screenshots/01-struktur-direktori.png)
2. Uji include/require: ![include](screenshots/02-include-require.png)
3. Template (home/profil/kontak): ![template](screenshots/03-template.png)
4. Function: ![function](screenshots/04-function.png)
5. Dashboard: ![dashboard](screenshots/05-dashboard.png)
6. Daftar barang: ![list](screenshots/06-list-barang.png)
7. Tambah barang: ![tambah](screenshots/07-tambah-barang.png)
8. Ubah barang: ![ubah](screenshots/08-ubah-barang.png)
9. Hapus barang: ![hapus](screenshots/09-hapus-barang.png)
10. Halaman 404: ![404](screenshots/10-halaman-404.png)

## 9. Kendala dan Solusi
> Ganti/lengkapi dengan kendala yang benar-benar Anda alami. Contoh:

| Kendala | Penyebab | Solusi |
|---|---|---|
| CSS tidak tampil | Path aset relatif salah saat URL berubah | Path aset memakai `base_url()` |
| `Cannot modify header information` | Output sudah keluar sebelum `header('Location')` | Memakai `ob_start()` di `index.php` |
| `Failed opening required` | Path salah | Memakai `__DIR__` |
| `Function already declared` | File function dimuat dua kali | Memakai `require_once` |
| Gambar tidak tersimpan | Izin folder `assets/img` | Pastikan folder ada dan dapat ditulis |

## 10. Jawaban Pertanyaan Pemahaman
1. **Modularisasi** adalah teknik membagi aplikasi menjadi bagian kecil berdasarkan tanggung jawabnya. Manfaat: (a) kode tidak ditulis ulang karena dapat dipakai kembali, (b) perubahan cukup di satu file sehingga pemeliharaan mudah, (c) kode lebih rapi dan mudah ditelusuri, (d) pekerjaan tim dapat dibagi per modul.
2. Jika file tidak ditemukan, `include` hanya menghasilkan **warning** dan eksekusi berlanjut, sedangkan `require` menghasilkan **fatal error** dan eksekusi berhenti.
3. Koneksi database adalah file wajib; tanpa itu aplikasi tidak berguna, jadi `require` cocok (gagal tegas). Suffix `_once` mencegah file dimuat lebih dari sekali sehingga koneksi tidak dibuat berulang.
4. **Parameter** adalah variabel pada deklarasi function (`function hitung($a)`). **Argumen** adalah nilai yang dikirim saat function dipanggil (`hitung(5)`). **Return** adalah nilai yang dikembalikan function ke pemanggilnya untuk disimpan, dihitung, atau dipakai dalam kondisi.
5. Header dan footer sama di semua halaman, sedangkan konten berbeda. Dengan dipisah, bagian yang sama cukup ditulis sekali dan perubahannya otomatis berlaku di semua halaman.
6. `index.php` adalah titik masuk dan **router**: membaca parameter `page`, memeriksa whitelist, lalu memuat header, file konten yang sesuai, dan footer.
7. Whitelist hanya mengizinkan halaman yang sudah didaftarkan. Rute tak dikenal ditolak dengan 404 sehingga file lain tidak bisa dipanggil lewat URL.
8. Jika `page` langsung digabung menjadi path yang di-`require`, penyerang dapat memakai path traversal (`../`) atau memanggil file yang tidak dimaksudkan (file konfigurasi, file sensitif), bahkan berisiko menjalankan kode (Local File Inclusion).
9. `RewriteCond` adalah syarat aturan: di sini hanya berlaku jika yang diminta **bukan** file (`!-f`) dan **bukan** direktori (`!-d`) yang ada. `RewriteRule` mengubah URL, yaitu meneruskan `/user/list` ke `index.php?page=user/list` (`QSA` mempertahankan query string, `L` menghentikan aturan berikutnya).
10. `config`: koneksi database. `views`: header, footer, dashboard, 404. `helpers`: function umum (validasi, format Rupiah, escaping, CSRF). `modules`: halaman CRUD (list, add, edit, delete).
