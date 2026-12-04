<?php
function base_url($path = '')
{
    global $config;
    return rtrim($config['base_url'], '/') . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . base_url('?url=' . ltrim($path, '/')));
    exit;
}

// Escape teks sebelum ditampilkan di HTML.
function e($value)
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Aset AdminLTE: pakai folder AdminLTE-3.2.0 lokal jika sudah disalin ke root proyek,
// jika belum ada, ambil dari CDN.
function adminlte_url($path)
{
    if (is_file(dirname(__DIR__) . '/AdminLTE-3.2.0/' . $path)) {
        return base_url('AdminLTE-3.2.0/' . $path);
    }
    $cdn = [
        'plugins/fontawesome-free/css/all.min.css'           => '@fortawesome/fontawesome-free@5.15.4/css/all.min.css',
        'plugins/icheck-bootstrap/icheck-bootstrap.min.css'  => 'icheck-bootstrap@3.0.1/icheck-bootstrap.min.css',
        'plugins/jquery/jquery.min.js'                       => 'jquery@3.6.0/dist/jquery.min.js',
        'plugins/bootstrap/js/bootstrap.bundle.min.js'       => 'bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js',
        'plugins/datatables/jquery.dataTables.min.js'        => 'datatables.net@1.11.5/js/jquery.dataTables.min.js',
        'plugins/datatables-bs4/js/dataTables.bootstrap4.min.js'   => 'datatables.net-bs4@1.11.5/js/dataTables.bootstrap4.min.js',
        'plugins/datatables-bs4/css/dataTables.bootstrap4.min.css' => 'datatables.net-bs4@1.11.5/css/dataTables.bootstrap4.min.css',
    ];
    return 'https://cdn.jsdelivr.net/npm/' . ($cdn[$path] ?? 'admin-lte@3.2.0/' . $path);
}
