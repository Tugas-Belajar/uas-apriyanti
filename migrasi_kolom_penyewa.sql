-- Jalankan hanya jika tabel penyewa lama masih memakai nama kolom
-- nama_lengkap dan alamat. Perintah ini mempertahankan data yang sudah ada.
USE db_rental_mobil;

ALTER TABLE penyewa
    CHANGE COLUMN nama_lengkap nm_lengkap VARCHAR(100) NOT NULL,
    CHANGE COLUMN alamat_lengkap alamat TEXT NOT NULL;
