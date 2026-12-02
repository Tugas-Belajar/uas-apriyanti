<?php
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Rental Mobil') ?> · Rental Mobil</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">R</span><span>Roda<span class="brand-light">Kita</span><small>RENTAL MOBIL</small></span></a><nav><a href="index.php">Data Penyewa</a><a href="index.php?action=create" class="nav-cta">Tambah Penyewa <b>＋</b></a></nav></header>
<main class="container">
  <div class="student"><span>APLIKASI MANAJEMEN PENYEWA</span><strong>Apriyanti <i>·</i> 2622520002</strong></div>
  <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
