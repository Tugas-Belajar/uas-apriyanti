<?php
// Base URL dideteksi otomatis, sehingga jalan di Laragon (localhost/uts_apriyanti
// maupun uts_apriyanti.test) dan XAMPP. Versi materi menuliskannya langsung, misalnya:
// $config['base_url'] = 'http://localhost/uts_apriyanti/';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$folder = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$config['base_url'] = $scheme . '://' . $host . $folder . '/';
