    <!-- Navbar Start -->
    <div class="container-fluid mb-3">
        <div class="row border-top px-xl-5">
            <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="<?= base_url('Shopping/index') ?>" class="text-decoration-none d-block d-lg-none">
                        <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-primary font-weight-bold border px-3 mr-1">R</span>RodaKita</h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="<?= base_url('Shopping/index') ?>" class="nav-item nav-link active">Home</a>
                            <a href="<?= base_url('Shopping/index') ?>#katalog" class="nav-item nav-link">Katalog</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Jenis Mobil</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <?php foreach (['Sedan', 'Hatchback', 'MPV', 'SUV', 'Pickup', 'Minibus'] as $jns) : ?>
                                        <a href="<?= base_url('Shopping/index?cari=' . rawurlencode($jns)) ?>" class="dropdown-item"><?= $jns ?></a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <a href="#kontak" class="nav-item nav-link">Contact</a>
                        </div>
                        <div class="navbar-nav ml-auto py-0">
                            <a href="<?= base_url('Login_C/index') ?>" class="nav-item nav-link">Admin</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- JavaScript Libraries (dropdown & carousel) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
