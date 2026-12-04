<?php
$cari = trim($_GET['cari'] ?? '');
$katalog = $cari === '' ? $dtmobil : array_filter($dtmobil, function ($m) use ($cari) {
    return stripos($m['nm_mobil'] . ' ' . $m['jns_mobil'] . ' ' . $m['transmisi'], $cari) !== false;
});
?>
<!-- Products Start -->
<hr>
<div class="container-fluid pt-5" id="katalog">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Katalog Mobil</span></h2>
        <?php if ($cari !== '') : ?>
            <p>Hasil pencarian: <b><?= e($cari) ?></b> &middot; <a href="<?= base_url('Shopping/index') ?>">Tampilkan semua</a></p>
        <?php endif; ?>
    </div>
    <div class="row px-xl-5 pb-3">
        <?php if (!$katalog) : ?>
            <div class="col-12 text-center text-muted pb-5">Belum ada mobil yang dapat ditampilkan.</div>
        <?php endif; ?>

        <?php foreach ($katalog as $m) : ?>
        <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
            <div class="card product-item border-0 mb-4">
                <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                    <?php if (!empty($m['ft_depan'])) : ?>
                        <img class="img-fluid w-100" src="<?= base_url('img/' . rawurlencode($m['ft_depan'])) ?>" alt="<?= e($m['nm_mobil']) ?>">
                    <?php else : ?>
                        <div class="no-image"><i class="fas fa-car"></i></div>
                    <?php endif; ?>
                </div>
                <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                    <h6 class="text-truncate mb-3"><?= e($m['nm_mobil']) ?></h6>
                    <div class="d-flex justify-content-center">
                        <h6>Rp <?= number_format((float) $m['hrg_hari'], 0, ',', '.') ?></h6>
                        <h6 class="text-muted ml-2">/ hari</h6>
                    </div>
                    <small class="text-muted"><?= e($m['jns_mobil']) ?> &middot; <?= e($m['transmisi']) ?> &middot; <?= e($m['status_unit']) ?></small>
                </div>
                <div class="card-footer d-flex justify-content-between bg-light border">
                    <a href="<?= base_url('Shopping/detail/' . rawurlencode($m['no_plat'])) ?>" class="btn btn-sm text-dark p-0"><i class="fas fa-eye text-primary mr-1"></i>View Detail</a>
                    <a href="<?= base_url('Shopping/detail/' . rawurlencode($m['no_plat'])) ?>" class="btn btn-sm text-dark p-0"><i class="fas fa-car text-primary mr-1"></i>Sewa</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</div>
<!-- Products End -->
