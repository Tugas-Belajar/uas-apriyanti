<?php $penyewa = []; $ubah = false; ?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA PENYEWA</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">
                <a href="<?= base_url('Penyewa_C002/index') ?>">Master Penyewa</a>
              </li>
              <li class="breadcrumb-item active">Entri Penyewa</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- Main Content -->
    <section class="content">
      <div class="container-fluid">

        <div class="card card-primary">

          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-user"></i>
              Form Entri Data Penyewa
            </h3>
          </div>
          <form action="<?= base_url('Penyewa_C002/simpan') ?>" method="post"
            enctype="multipart/form-data">

            <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" name="user_plg123" class="form-control" maxlength="50" pattern="[A-Za-z0-9._-]+" placeholder="contoh: apriyanti002"
                        value="<?= e($penyewa['user_plg123'] ?? '') ?>" <?= $ubah ? 'readonly' : 'required' ?>>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Kata Sandi</label>
                      <input type="password" name="Sandi123" class="form-control" minlength="8"
                        placeholder="<?= $ubah ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' ?>" <?= $ubah ? '' : 'required' ?>>
                      <small class="form-text text-muted">Kata sandi disimpan dalam bentuk hash.</small>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>NIK</label>
                      <input type="text" name="Nik123" class="form-control" inputmode="numeric" pattern="[0-9]{16}" maxlength="16"
                        placeholder="16 digit NIK" value="<?= e($penyewa['Nik123'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nama Lengkap</label>
                      <input type="text" name="nm_lngkp123" class="form-control" maxlength="100" placeholder="Nama sesuai kartu identitas"
                        value="<?= e($penyewa['nm_lngkp123'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nomor Handphone</label>
                      <input type="tel" name="no_hp123" class="form-control" maxlength="20" placeholder="08xxxxxxxxxx"
                        value="<?= e($penyewa['no_hp123'] ?? '') ?>" required>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Alamat Lengkap</label>
                      <input type="text" name="almt_lngkp123" class="form-control" maxlength="20" placeholder="Maksimal 20 karakter"
                        value="<?= e($penyewa['almt_lngkp123'] ?? '') ?>" required>
                    </div>
                  </div>
                  <?php foreach (['ft_ktp' => 'Foto KTP', 'ft_sim_a' => 'Foto SIM A'] as $ft => $label) : ?>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label><?= $label ?></label>
                      <input type="file" name="<?= $ft ?>" class="form-control" accept="image/jpeg,image/png">
                      <small class="form-text text-muted">
                        Opsional. Format JPG atau PNG (maks. 3 MB)<?= $ubah ? ', kosongkan jika tidak diubah' : '' ?>
                      </small>
                      <?php if (!empty($penyewa[$ft])) : ?>
                        <a href="<?= base_url('uploads/' . rawurlencode($penyewa[$ft])) ?>" target="_blank">
                          <img src="<?= base_url('uploads/' . rawurlencode($penyewa[$ft])) ?>" class="img-thumbnail mt-2" style="width: 140px;" alt="<?= $label ?>">
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
            </div>
            <div class="card-footer">
              <a href="<?= base_url('Penyewa_C002/index') ?>" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-save"></i> Simpan</button>
            </div>
          </form>
        </div>

      </div>
    </section>
  </div>
