<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>RodaKita - Katalog Rental Mobil</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 4 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets/') ?>css/style.css" rel="stylesheet">
</head>

<body>
    <?php
    if (!empty($psn)) {
        echo "<script>alert(" . json_encode($psn) . ");</script>";
    }
    ?>
    <!-- Topbar Start -->
    <div class="container-fluid">
        <div class="row bg-secondary py-2 px-xl-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="d-inline-flex align-items-center">
                    <a class="text-dark" href="#">FAQs</a>
                    <span class="text-muted px-2">|</span>
                    <a class="text-dark" href="#">Help</a>
                    <span class="text-muted px-2">|</span>
                    <a class="text-dark" href="#">Support</a>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-dark px-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="text-dark px-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="text-dark px-2" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="text-dark pl-2" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="row align-items-center py-3 px-xl-5">
            <div class="col-lg-3 d-none d-lg-block">
                <a href="<?= base_url('Shopping/index') ?>" class="text-decoration-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">R</span>RodaKita</h1>
                </a>
            </div>
            <div class="col-lg-6 col-6 text-left">
                <form action="<?= base_url('Shopping/index') ?>" method="get">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Cari mobil" name="cari" value="<?= e($_GET['cari'] ?? '') ?>">
                        <div class="input-group-append">
                            <button class="input-group-text bg-transparent text-primary" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-3 col-6 text-right">
                <a href="#" class="btn border">
                    <i class="fas fa-heart text-primary"></i>
                    <span class="badge">0</span>
                </a>
                <a href="#" class="btn border">
                    <i class="fas fa-shopping-cart text-primary"></i>
                    <span class="badge">0</span>
                </a>
            </div>
            <div class="col-lg-12 text-right mt-2">

                <?php if (!empty($EmPlg)) {
                    echo '<i>Selamat Datang, ' . e($NmPlg) . '</i> ' ?>
                    <a href="<?= base_url('Login_C/keluarplg') ?>" class="btn btn-info">Logout</a>
                <?php } else { ?>
                    <i>Noname</i> <a href="<?= base_url('Login_C/penyewa') ?>" class="btn btn-info">Login</a>
                <?php
                }
                ?>

            </div>
        </div>
    </div>
    <!-- Topbar End -->
