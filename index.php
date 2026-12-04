<?php
// Front Controller (Pertemuan 2-3): semua request masuk melalui file ini.
require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'config/config.php';
require_once 'helper/url_helper.php';

// Routing: url = controller/method/parameter
$url = trim($_GET['url'] ?? '', '/');
if ($url === '') {
    $url = $route['default_controller'] . '/' . $route['default_method'];
}
$segment = explode('/', $url);
$controllerName = ucfirst($segment[0]);
$method         = $segment[1] ?? $route['default_method'];
$parameter      = $segment[2] ?? null;

// Hanya class turunan Controller yang boleh dipanggil dari URL.
if (!preg_match('/^[A-Za-z0-9_]+$/', $controllerName)
    || !class_exists($controllerName)
    || !is_subclass_of($controllerName, 'Controller')) {
    http_response_code(404);
    echo "Controller tidak ditemukan.";
    exit;
}

$objController = new $controllerName();
if (str_starts_with($method, '__') || !is_callable([$objController, $method])) {
    http_response_code(404);
    echo "Method tidak ditemukan.";
    exit;
}

if ($parameter !== null) {
    $objController->$method($parameter);
} else {
    $objController->$method();
}
