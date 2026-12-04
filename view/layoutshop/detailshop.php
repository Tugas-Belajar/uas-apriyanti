<!-- Detail Start -->
<div class="container-fluid py-5">
    <div class="row px-xl-5">
        <div class="col-lg-5 pb-5">
            <?php $foto = array_values(array_filter([$mobil['ft_depan'], $mobil['ft_blkg'], $mobil['ft_interior']])); ?>
            <?php if ($foto) : ?>
            <div id="product-carousel" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner border">
                    <?php foreach ($foto as $i => $f) : ?>
                        <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
                            <img class="w-100 h-100" src="<?= base_url('img/' . rawurlencode($f)) ?>" alt="Image">
                        </div>
                    <?php endforeach; ?>
                </div>
                <a class="carousel-control-prev" href="#product-carousel" data-slide="prev">
                    <i class="fa fa-2x fa-angle-left text-dark"></i>
                </a>
                <a class="carousel-control-next" href="#product-carousel" data-slide="next">
                    <i class="fa fa-2x fa-angle-right text-dark"></i>
                </a>
            </div>
            <?php else : ?>
                <div class="no-image border"><i class="fas fa-car"></i></div>
            <?php endif; ?>
        </div>

        <div class="col-lg-7 pb-5">
            <h3 class="font-weight-semi-bold"><?= e($mobil['nm_mobil']) ?></h3>
            <h3 class="font-weight-semi-bold mb-4">Rp <?= number_format((float) $mobil['hrg_hari'], 0, ',', '.') ?> <small class="text-muted">/ hari</small></h3>
            <table class="table table-sm">
                <tr><th style="width: 180px;">No. Plat</th><td><?= e($mobil['no_plat']) ?></td></tr>
                <tr><th>Jenis Mobil</th><td><?= e($mobil['jns_mobil']) ?></td></tr>
                <tr><th>Transmisi</th><td><?= e($mobil['transmisi']) ?></td></tr>
                <tr><th>Tahun</th><td><?= e($mobil['thn_buat']) ?></td></tr>
                <tr><th>Jumlah Kursi</th><td><?= e($mobil['nkursi']) ?></td></tr>
                <tr><th>Jumlah Bagasi</th><td><?= e($mobil['nbagasi']) ?></td></tr>
                <tr><th>Status Unit</th><td><?= e($mobil['status_unit']) ?></td></tr>
                <tr><th>Catatan</th><td><?= e($mobil['cttn_unit'] ?: '-') ?></td></tr>
            </table>
            <?php if (!empty($EmPlg)) : ?>
                <button class="btn btn-primary px-3" disabled title="Transaksi sewa dibahas pada pertemuan berikutnya"><i class="fa fa-car mr-1"></i> Sewa Mobil</button>
            <?php else : ?>
                <a href="<?= base_url('Login_C/penyewa') ?>" class="btn btn-primary px-3"><i class="fa fa-sign-in-alt mr-1"></i> Login untuk menyewa</a>
            <?php endif; ?>
            <a href="<?= base_url('Shopping/index') ?>" class="btn btn-outline-secondary px-3 ml-2">Kembali ke katalog</a>
        </div>
    </div>
</div>
<!-- Detail End -->
