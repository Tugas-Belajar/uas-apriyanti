<?php $dtslider = array_values(array_filter($dtmobil, fn($m) => !empty($m['ft_depan']))); ?>
    <!-- Slider Start -->
    <div class="container-fluid mb-5">
        <div class="row px-xl-5">
            <div class="col-lg-12">
                <?php if (!$dtslider) : ?>
                    <div class="carousel-item active bg-dark" style="height: 410px; display: block;">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                            <div class="p-3" style="max-width: 700px;">
                                <h4 class="text-light text-uppercase font-weight-medium mb-3">Rental Mobil RodaKita</h4>
                                <h3 class="display-4 text-white font-weight-semi-bold mb-4">Sewa Mobil Mudah</h3>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                <div id="header-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($dtslider as $i => $m) : ?>
                            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>" style="height: 410px;">
                                <img class="img-fluid" src="<?= base_url('img/' . rawurlencode($m['ft_depan'])) ?>" alt="Image">
                                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                                    <div class="p-3" style="max-width: 700px;">
                                        <h4 class="text-light text-uppercase font-weight-medium mb-3"><?= e($m['jns_mobil']) ?></h4>
                                        <h3 class="display-4 text-white font-weight-semi-bold mb-4"><?= e($m['nm_mobil']) ?></h3>
                                        <a href="<?= base_url('Shopping/detail/' . rawurlencode($m['no_plat'])) ?>" class="btn btn-light py-2 px-3">Sewa Sekarang</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-prev-icon mb-n2"></span>
                        </div>
                    </a>
                    <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                        <div class="btn btn-dark" style="width: 45px; height: 45px;">
                            <span class="carousel-control-next-icon mb-n2"></span>
                        </div>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Slider End -->
