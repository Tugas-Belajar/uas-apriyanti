# RodaKita — Aplikasi Rental Mobil (Custom MVC)

Aplikasi PHP native dengan pola **Custom MVC** sesuai materi Desain & Pemrograman Web Lanjutan Pertemuan 1–6:
front controller, routing, Base URL, helper, autoload, class dasar `Controller`/`Model`, session, login admin dengan AdminLTE 3.2.0, CRUD data master (mobil dan penyewa), serta tampilan sisi pengguna (katalog dan detail mobil).

Mahasiswa: Apriyanti — NIM 2622520002.

## Menjalankan di Laragon

1. Salin folder proyek ini ke `C:\laragon\www\uts_apriyanti`.
2. Buka Laragon, lalu klik **Start All** untuk menjalankan Apache dan MySQL.
3. Klik **Database** (HeidiSQL) atau buka phpMyAdmin, lalu impor file `database.sql`.
4. Pastikan kredensial database pada `config/database.php` sesuai dengan instalasi lokal (bawaan Laragon: user `root`, tanpa password).
5. Buka `http://localhost/uts_apriyanti/` atau `http://uts_apriyanti.test/` (jika fitur *Auto Virtual Hosts* Laragon aktif).

Base URL dideteksi otomatis di `config/config.php`, jadi tidak perlu diubah saat nama folder atau host berbeda.

### Akun awal

| Halaman | Alamat | Login |
|---|---|---|
| Admin | `/` atau `/Login_C/index` | `admin@rodakita.test` / `admin123` (segera ganti) |
| Katalog pelanggan | `/Shopping/index` | Penyewa login lewat tombol **Login** memakai username dan kata sandi dari Data Penyewa |

### Template AdminLTE dan E-Shopper

Tampilan admin memakai AdminLTE 3.2.0. Jika folder `AdminLTE-3.2.0` disalin ke root proyek (seperti di materi), aset dimuat dari folder itu; jika tidak ada, aset dimuat dari CDN (lihat fungsi `adminlte_url()` di `helper/url_helper.php`).
Tampilan toko memakai Bootstrap 4 dari CDN dan `assets/css/style.css`. File `css`, `js`, dan `lib` dari template `eshopper-1.0.0` boleh disalin ke folder `assets/`.

## Alur MVC

```
Browser → .htaccess → index.php (front controller)
        → routing: url = Controller/method/parameter
        → Controller → Model (MySQLi + prepared statement) → Controller → View
```

Contoh: `http://localhost/uts_apriyanti/Mobil_C/edit/BN%201234%20AB` menjalankan `Mobil_C->edit('BN 1234 AB')`.

## Struktur folder

```
uts_apriyanti/
├── .htaccess                  rewrite semua request ke index.php
├── index.php                  front controller + routing
├── config/
│   ├── autoload.php           spl_autoload_register
│   ├── config.php             base_url
│   ├── database.php           kredensial database
│   ├── routes.php             default_controller & default_method
│   └── session.php            class Session (userdata, flashdata)
├── core/
│   ├── Controller.php         $this->load->view/model/post/get, $this->session
│   └── Model.php              koneksi mysqli ($this->db)
├── helper/url_helper.php      base_url(), redirect(), e(), adminlte_url()
├── controller/
│   ├── Latihan1Controller.php Pertemuan 2–3 (latihan MVC + session)
│   ├── Login_C.php            login/logout admin dan penyewa
│   ├── Admin_C.php            dashboard admin
│   ├── Shopping.php           katalog dan detail mobil
│   └── c_master/
│       ├── Mobil_C.php        CRUD mobil + unggah foto
│       └── Penyewa_C002.php   CRUD penyewa + unggah KTP/SIM
├── model/
│   ├── Latihan1Model.php
│   ├── Login_M.php            data admin
│   ├── LoginPlg_M.php         data login penyewa
│   └── m_master/
│       ├── Mobil_M.php
│       └── Penyewa_M002.php
├── view/
│   ├── latihan1view.php
│   ├── login.php
│   ├── layout/                header, sidebar, starter, footer (AdminLTE)
│   ├── layoutshop/            headershop, menushop, slidershop, contentshop, detailshop, footershop
│   └── v_master/              mobilview, create_/update_mobilview,
│                              penyewaview002, create_/update_penyewaview002
├── assets/css/style.css       gaya tampilan toko
├── img/                       foto mobil
└── uploads/                   foto KTP & SIM penyewa
```

## Materi per pertemuan

| Pertemuan | Isi | File utama |
|---|---|---|
| 1 | Konsep MVC, struktur folder, Git/GitHub | `README.md` |
| 2 | Front controller, routing, Controller → Model → View | `index.php`, `config/routes.php`, `Latihan1*` |
| 3 | Autoload, core Controller/Model, session, database, login admin, `password_hash`, redirect, `.htaccess` | `config/*`, `core/*`, `helper/url_helper.php`, `Login_C`, `Login_M` |
| 4 | Layout AdminLTE, menu admin, Read & Create data mobil | `Admin_C`, `view/layout/*`, `Mobil_C`, `Mobil_M` |
| 5 | Update (termasuk ganti gambar), Delete, Logout | `Mobil_C`, `Mobil_M`, `update_mobilview.php` |
| 6 | Tampilan pengguna (header, menu, slider, katalog, footer), login penyewa | `Shopping`, `view/layoutshop/*`, `LoginPlg_M` |

## Fitur

- Login admin dan penyewa dengan `password_verify`; halaman admin hanya bisa dibuka setelah login.
- CRUD data mobil dengan 3 foto (depan, belakang, interior) dan CRUD data penyewa dengan foto KTP dan SIM A (JPG/PNG, maksimal 3 MB per file).
- Pola Post-Redirect-Get dengan pesan flashdata setelah simpan, ubah, hapus, login, dan logout.
- Semua query memakai prepared statement MySQLi; output di-escape dengan `e()`.
- Tabel admin memakai DataTables (pencarian dan halaman).

## Database

Database `db_rental_mobil` berisi tabel `admin`, `mobil`, `penyewa`, `sewa`, `pilih`, `bayar`, `kembali`, dan `denda` (lihat `database.sql`).

Kolom tabel `penyewa`:

| No. | Nama Field | Type | Length |
|---|---|---|---|
| 1 | `user_plg123` | Varchar | 50 |
| 2 | `Sandi123` | Varchar | 225 |
| 3 | `Nik123` | Varchar | 20 |
| 4 | `nm_lngkp123` | Varchar | 100 |
| 5 | `no_hp123` | Varchar | 20 |
| 6 | `almt_lngkp123` | Varchar | 20 |
| 7 | `ft_ktp` | Varchar | 255 |
| 8 | `ft_sim_a` | Varchar | 255 |

Jika tabel lama (kolom `username`, `password`, dst.) sudah ada, jalankan `migrasi_kolom_penyewa.sql` untuk mengganti nama kolom tanpa menghapus data, lalu impor `database.sql` untuk membuat tabel lainnya.
