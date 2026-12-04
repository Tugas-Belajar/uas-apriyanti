<?php
$aktif = strtolower(explode('/', trim($_GET['url'] ?? '', '/'))[0] ?? '');
$menu = function ($controller) use ($aktif) {
    return $aktif === strtolower($controller) ? ' active' : '';
};
?>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('Admin_C/index') ?>" class="brand-link">
      <span class="brand-image img-circle elevation-3 bg-primary d-flex align-items-center justify-content-center" style="width:33px;height:33px;opacity:.9">
        <i class="fas fa-car" style="font-size:15px"></i>
      </span>
      <span class="brand-text font-weight-light">RodaKita</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <span class="img-circle elevation-2 bg-secondary d-flex align-items-center justify-content-center" style="width:34px;height:34px">
            <i class="fas fa-user text-white"></i>
          </span>
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= 'User: ' . e($nm_user ?? '') ?></a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?= base_url('Admin_C/index') ?>" class="nav-link<?= $menu('Admin_C') ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-database"></i>
              <p>
                Master Data
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('Mobil_C/index') ?>" class="nav-link<?= $menu('Mobil_C') ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Mobil</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('Penyewa_C002/index') ?>" class="nav-link<?= $menu('Penyewa_C002') ?>">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Penyewa</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-exchange-alt"></i>
              <p>
                Transaksi
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Sewa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Pembayaran</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Kembali</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Data Denda</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item menu-open">
            <a href="#" class="nav-link active">
              <i class="nav-icon fas fa-chart-bar"></i>
              <p>
                Laporan
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Laporan kembali</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('Login_C/keluar') ?>" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
