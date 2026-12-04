-- Database aplikasi rental mobil (rancangan Pertemuan 3).
CREATE DATABASE IF NOT EXISTS db_rental_mobil CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_rental_mobil;

-- 1. admin
CREATE TABLE IF NOT EXISTS admin (
    username VARCHAR(50) NOT NULL PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    status_akun VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. mobil
CREATE TABLE IF NOT EXISTS mobil (
    no_plat VARCHAR(10) NOT NULL PRIMARY KEY,
    nm_mobil VARCHAR(100) NOT NULL,
    nkursi INT(11) NOT NULL,
    nbagasi INT(11) NOT NULL,
    jns_mobil VARCHAR(50) NOT NULL,
    transmisi VARCHAR(30) NOT NULL,
    thn_buat YEAR(4) NOT NULL,
    ft_depan VARCHAR(255) DEFAULT NULL,
    ft_blkg VARCHAR(255) DEFAULT NULL,
    ft_interior VARCHAR(255) DEFAULT NULL,
    hrg_hari DECIMAL(12,2) NOT NULL,
    cttn_unit TEXT DEFAULT NULL,
    status_unit VARCHAR(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. penyewa
CREATE TABLE IF NOT EXISTS penyewa (
    user_plg123 VARCHAR(50) NOT NULL PRIMARY KEY,
    Sandi123 VARCHAR(225) NOT NULL,
    Nik123 VARCHAR(20) NOT NULL UNIQUE,
    nm_lngkp123 VARCHAR(100) NOT NULL,
    no_hp123 VARCHAR(20) NOT NULL,
    almt_lngkp123 VARCHAR(20) NOT NULL,
    ft_ktp VARCHAR(255) DEFAULT NULL,
    ft_sim_a VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- 4. sewa
CREATE TABLE IF NOT EXISTS sewa (
    kode_sewa VARCHAR(20) NOT NULL PRIMARY KEY,
    tgl_mulai DATE NOT NULL,
    tgl_selesai DATE NOT NULL,
    wkt_ambil DATETIME DEFAULT NULL,
    status_sewa VARCHAR(30) NOT NULL,
    user_plg VARCHAR(50) NOT NULL,
    CONSTRAINT fk_sewa_penyewa FOREIGN KEY (user_plg) REFERENCES penyewa (user_plg123)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. pilih (detail mobil yang disewa)
CREATE TABLE IF NOT EXISTS pilih (
    kode_sewa VARCHAR(20) NOT NULL,
    no_plat VARCHAR(15) NOT NULL,
    hrg_sewa DECIMAL(12,2) NOT NULL,
    n_hari INT(11) NOT NULL,
    PRIMARY KEY (kode_sewa, no_plat),
    CONSTRAINT fk_pilih_sewa FOREIGN KEY (kode_sewa) REFERENCES sewa (kode_sewa)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_pilih_mobil FOREIGN KEY (no_plat) REFERENCES mobil (no_plat)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. bayar
CREATE TABLE IF NOT EXISTS bayar (
    kode_bayar VARCHAR(20) NOT NULL PRIMARY KEY,
    tgl_wkt_byr DATETIME NOT NULL,
    ft_byr VARCHAR(255) DEFAULT NULL,
    mtode_byr VARCHAR(30) NOT NULL,
    jns_byr VARCHAR(30) NOT NULL,
    nominal DECIMAL(12,2) NOT NULL,
    sttus_byr VARCHAR(30) NOT NULL,
    tgl_wkt_ver DATETIME DEFAULT NULL,
    kode_sewa VARCHAR(20) NOT NULL,
    CONSTRAINT fk_bayar_sewa FOREIGN KEY (kode_sewa) REFERENCES sewa (kode_sewa)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. kembali
CREATE TABLE IF NOT EXISTS kembali (
    kode_kembali VARCHAR(20) NOT NULL PRIMARY KEY,
    tgl_wkt_blk DATETIME NOT NULL,
    stts_blk VARCHAR(30) NOT NULL,
    ket_blk TEXT DEFAULT NULL,
    kode_bayar VARCHAR(20) NOT NULL,
    CONSTRAINT fk_kembali_bayar FOREIGN KEY (kode_bayar) REFERENCES bayar (kode_bayar)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. denda
CREATE TABLE IF NOT EXISTS denda (
    kode_denda VARCHAR(20) NOT NULL PRIMARY KEY,
    telat_jam INT(11) NOT NULL,
    tarif_per_jam DECIMAL(12,2) NOT NULL,
    kode_kembali VARCHAR(20) NOT NULL,
    CONSTRAINT fk_denda_kembali FOREIGN KEY (kode_kembali) REFERENCES kembali (kode_kembali)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Akun admin awal. Email: admin@rodakita.test, password: admin123 (disimpan sebagai hash).
-- Segera ganti password ini setelah aplikasi dipakai.
INSERT IGNORE INTO admin (username, password, status_akun) VALUES
('admin@rodakita.test', '$2y$12$2JAfyDHkrn/05.guAIGTfuOU7Yef3PDcEdceFrd.PIDXYJ53lC7QC', 'Aktif');
