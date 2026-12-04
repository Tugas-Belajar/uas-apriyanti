<?php
class Model
{
    protected $db;
    private static $koneksi = null;

    public function __construct()
    {
        // Satu koneksi dipakai bersama oleh semua model dalam satu request.
        if (self::$koneksi === null) {
            require __DIR__ . '/../config/database.php';
            try {
                self::$koneksi = new mysqli($dbhost, $dbuser, $dbpass, $dbname, $dbport);
            } catch (mysqli_sql_exception $e) {
                // PHP 8 melempar exception saat koneksi gagal, jadi tidak sampai ke cek connect_error.
                die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
            }
            if (self::$koneksi->connect_error) {
                die('Koneksi database gagal: ' . self::$koneksi->connect_error);
            }
            self::$koneksi->set_charset('utf8mb4');
        }
        $this->db = self::$koneksi;
    }
}
