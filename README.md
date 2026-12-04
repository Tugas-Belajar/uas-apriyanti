# RodaKita — Data Penyewa

Aplikasi PHP native dengan pola folder/class sesuai materi MVC dan akhiran NIM 002: `controller/c_master/Penyewa_C002.php`, `model/m_master/Penyewa_M002.php`, dan view `penyewaview002.php`, `create_penyewaview002.php`, serta `update_penyewaview002.php`.

## Menjalankan di Laragon

1. Salin folder proyek ini ke `C:\laragon\www\uts_apriyanti`.
2. Buka Laragon, lalu klik **Start All** untuk menjalankan Apache dan MySQL.
3. Klik **Database** (HeidiSQL) atau buka phpMyAdmin, lalu impor file `database.sql`.
4. Pastikan kredensial database pada `config/database.php` sesuai dengan instalasi lokal (bawaan Laragon: user `root`, tanpa password).
5. Buka `http://localhost/uts_apriyanti/` atau `http://uts_apriyanti.test/` (jika fitur *Auto Virtual Hosts* Laragon aktif).

## Fitur

- Daftar, tambah, ubah, dan hapus data penyewa.
- Informasi akun, NIK, nama, nomor handphone, dan alamat.
- Unggah foto KTP dan SIM A/B (JPG/PNG, maksimum 3 MB per file).
- Kata sandi di-hash dengan `password_hash`; query menggunakan prepared statement MySQLi.
- Identitas mahasiswa ditampilkan di aplikasi: Apriyanti — NIM 2622520002 (akhiran 002).

## Nama tabel dan kolom

Tabel: `penyewa`.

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

Jika tabel lama (kolom `username`, `password`, dst.) sudah ada, jalankan `migrasi_kolom_penyewa.sql` untuk mengganti nama kolom tanpa menghapus data.
