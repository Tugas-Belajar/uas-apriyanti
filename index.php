<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/controller/c_master/Penyewa_C002.php';

$controller = new Penyewa_C002();
$action = $_GET['action'] ?? 'index';
try {
    switch ($action) {
        case 'create': $controller->form(); break;
        case 'edit': $controller->form($_GET['user_plg123'] ?? ''); break;
        case 'save': if ($_SERVER['REQUEST_METHOD'] === 'POST') $controller->save(); else header('Location: index.php'); break;
        case 'delete': if ($_SERVER['REQUEST_METHOD'] === 'POST') $controller->delete(); else header('Location: index.php'); break;
        default: $controller->index();
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Aplikasi belum terhubung ke database</h1><p>Import <code>database.sql</code> melalui phpMyAdmin lalu muat ulang halaman.</p>';
}
