  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA PENYEWA</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= base_url('Admin_C/index') ?>">Home</a></li>
              <li class="breadcrumb-item active">Data Penyewa</li>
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
                <a href="<?= base_url('Penyewa_C002/create_penyewa') ?>" class="btn btn-primary mb-3">
                  <i class="fas fa-user-plus"></i>
                  Tambah Data Penyewa
                </a>
                <div class="table-responsive">
                <table class="table table-bordered table-striped datatable">
                  <thead>
                    <tr>
                      <th>Username</th>
                      <th>NIK</th>
                      <th>Nama Lengkap</th>
                      <th>No. HP</th>
                      <th>Alamat</th>
                      <th>Foto KTP</th>
                      <th>Foto SIM A</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($dtpenyewa as $p) : ?>
                      <tr>
                        <td><?= e($p['user_plg123']) ?></td>
                        <td><?= e($p['Nik123']) ?></td>
                        <td><?= e($p['nm_lngkp123']) ?></td>
                        <td><?= e($p['no_hp123']) ?></td>
                        <td><?= e($p['almt_lngkp123']) ?></td>
                        <?php foreach (['ft_ktp', 'ft_sim_a'] as $ft) : ?>
                          <td>
                            <?php if (!empty($p[$ft])) : ?>
                              <a href="<?= base_url('uploads/' . rawurlencode($p[$ft])) ?>" target="_blank">
                                <img src="<?= base_url('uploads/' . rawurlencode($p[$ft])) ?>" style="width: 60px; height: auto;" alt="<?= $ft ?>">
                              </a>
                            <?php else : ?>
                              <span class="text-muted">-</span>
                            <?php endif; ?>
                          </td>
                        <?php endforeach; ?>
                        <td class="text-nowrap">
                          <a href="<?= base_url('Penyewa_C002/edit/' . rawurlencode($p['user_plg123'])) ?>"
                            class="btn btn-warning btn-sm">Edit</a>
                          <form action="<?= base_url('Penyewa_C002/hapus') ?>" method="post" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <input type="hidden" name="user_plg123" value="<?= e($p['user_plg123']) ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
                </div>
              </div>
              <div class="card-footer text-muted small">
                Data penyewa bersifat pribadi. Akses dokumen hanya untuk keperluan administrasi.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
