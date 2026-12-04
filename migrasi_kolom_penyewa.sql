-- Jalankan hanya jika tabel penyewa lama masih memakai nama kolom
-- username, password, nik, nm_lengkap, no_hp, alamat, foto_ktp, foto_sim.
-- Perintah ini mengganti nama kolom dan mempertahankan data yang sudah ada.
-- Catatan: almt_lngkp123 hanya 20 karakter, alamat yang lebih panjang akan terpotong/ditolak.
USE db_rental_mobil;

ALTER TABLE penyewa
    CHANGE COLUMN username user_plg123 VARCHAR(50) NOT NULL,
    CHANGE COLUMN password Sandi123 VARCHAR(225) NOT NULL,
    CHANGE COLUMN nik Nik123 VARCHAR(20) NOT NULL,
    CHANGE COLUMN nm_lengkap nm_lngkp123 VARCHAR(100) NOT NULL,
    CHANGE COLUMN no_hp no_hp123 VARCHAR(20) NOT NULL,
    CHANGE COLUMN alamat almt_lngkp123 VARCHAR(20) NOT NULL,
    CHANGE COLUMN foto_ktp ft_ktp VARCHAR(255) DEFAULT NULL,
    CHANGE COLUMN foto_sim ft_sim_a VARCHAR(255) DEFAULT NULL,
    DROP COLUMN dibuat_pada;
