<?php $mode = $mode ?? 'admin'; $isPlg = $mode === 'penyewa'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>RodaKita | <?= $isPlg ? 'Login Penyewa' : 'Login Admin' ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= adminlte_url('plugins/fontawesome-free/css/all.min.css') ?>">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?= adminlte_url('plugins/icheck-bootstrap/icheck-bootstrap.min.css') ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= adminlte_url('dist/css/adminlte.min.css') ?>">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href="<?= base_url('Shopping/index') ?>"><b>Roda</b>Kita</a>
  </div>
  <!-- /.login-logo -->
  <?php
  if (!empty($psn)) {
      echo "<script>alert(" . json_encode($psn) . ");</script>";
  }
  ?>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg"><?= $isPlg ? 'Login penyewa untuk mulai menyewa' : 'Sign in to start your session' ?></p>

      <form action="<?= base_url('Login_C/CekLogin') ?>" method="post">
        <div class="input-group mb-3">
          <?php if ($isPlg): ?>
          <input type="text" class="form-control" placeholder="Username" name="email" required maxlength="50">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
          <?php else: ?>
          <input type="email" class="form-control" placeholder="Email" name="email" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" name="pass" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <p class="mb-1 mt-3">
        <?php if ($isPlg): ?>
          <a href="<?= base_url('Shopping/index') ?>">&larr; Kembali ke katalog</a>
        <?php else: ?>
          <a href="<?= base_url('Shopping/index') ?>">Lihat katalog mobil</a>
        <?php endif; ?>
      </p>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="<?= adminlte_url('plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= adminlte_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= adminlte_url('dist/js/adminlte.min.js') ?>"></script>
</body>
</html>
