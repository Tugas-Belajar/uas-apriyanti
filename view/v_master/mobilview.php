  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA MOBIL</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Admin_C/index') ?>">Home</a></li>
              <li class="breadcrumb-item active">Data Mobil</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <a href="<?= base_url('Mobil_C/create_mobil') ?>" class="btn btn-primary mb-3">
                  <i class="fas fa-car"></i>
                  Tambah Data Mobil
                </a>
                <div class="table-responsive">
                <table class="table table-bordered table-striped datatable">
                  <thead>
                    <tr>
                      <th>No. Plat</th>
                      <th>Nama Mobil</th>
                      <th>Jumlah Kursi</th>
                      <th>Jumlah Bagasi</th>
                      <th>Jenis Mobil/ Transmisi</th>
                      <th>Tahun</th>
                      <th>Foto</th>
                      <th>Biaya Perhari</th>
                      <th>Catatan Unit</th>
                      <th>Status Unit</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($dtmobil as $m) : ?>
                      <tr>
                        <td><?= e($m['no_plat']) ?></td>
                        <td><?= e($m['nm_mobil']) ?></td>
                        <td><?= e($m['nkursi']) ?></td>
                        <td><?= e($m['nbagasi']) ?></td>
                        <td><?= e($m['jns_mobil']) . '/<br>' . e($m['transmisi']) ?></td>
                        <td><?= e($m['thn_buat']) ?></td>
                        <td>
                          <?php foreach (['ft_depan', 'ft_blkg', 'ft_interior'] as $ft) : ?>
                            <?php if (!empty($m[$ft])) : ?>
                              <img src="<?= base_url('img/' . rawurlencode($m[$ft])) ?>" style="width: 50px; height: auto;" alt="<?= e($ft) ?>"><br>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        </td>
                        <td><?= 'Rp ' . number_format((float) $m['hrg_hari'], 0, ',', '.') ?></td>
                        <td><?= e($m['cttn_unit']) ?></td>
                        <td><?= e($m['status_unit']) ?></td>
                        <td class="text-nowrap">
                          <a href="<?= base_url('Mobil_C/edit/' . rawurlencode($m['no_plat'])) ?>"
                            class="btn btn-warning btn-sm">Edit</a>

                          <a href="<?= base_url('Mobil_C/hapus/' . rawurlencode($m['no_plat'])) ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            Hapus
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                    <!-- Data mobil -->
                  </tbody>
                </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
