<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function db(): mysqli
{
    static $connection;
    if (!$connection instanceof mysqli) {
        $connection = new mysqli('localhost', 'root', '', 'db_rental_mobil');
        $connection->set_charset('utf8mb4');
    }
    return $connection;
}
