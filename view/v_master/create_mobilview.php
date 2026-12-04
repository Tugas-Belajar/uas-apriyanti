<?php $mobil = []; $ubah = false; ?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">DATA MOBIL</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item">
                <a href="<?= base_url('Mobil_C/index') ?>">Master Mobil</a>
              </li>
              <li class="breadcrumb-item active">Entri Mobil</li>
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
              <i class="fas fa-car"></i>
              Form Entri Data Mobil
            </h3>
          </div>
          <form action="<?= base_url('Mobil_C/simpan') ?>" method="post"
            enctype="multipart/form-data">

            <div class="card-body">
                <div class="row">
                  <!-- No Plat -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>No. Plat</label>
                      <input type="text" name="no_plat" class="form-control" placeholder="Contoh: BN 1234 AB" maxlength="10"
                        value="<?= e($mobil['no_plat'] ?? '') ?>" <?= $ubah ? 'readonly' : 'required' ?>>
                    </div>
                  </div>
                  <!-- Nama Mobil -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nama Mobil</label>
                      <input type="text" name="nm_mobil" class="form-control" placeholder="Contoh: Toyota Avanza" maxlength="100"
                        value="<?= e($mobil['nm_mobil'] ?? '') ?>" required>
                    </div>
                  </div>
                  <!-- Kursi -->
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Jumlah Kursi</label>
                      <input type="number" name="nkursi" class="form-control" min="1" value="<?= e($mobil['nkursi'] ?? '') ?>" required>
                    </div>
                  </div>
                  <!-- Bagasi -->
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Jumlah Bagasi</label>
                      <input type="number" name="nbagasi" class="form-control" min="0" value="<?= e($mobil['nbagasi'] ?? '') ?>" required>
                    </div>
                  </div>
                  <!-- Jenis Mobil -->
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Jenis Mobil</label>
                      <select name="jns_mobil" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach (['Sedan', 'Hatchback', 'MPV', 'SUV', 'Pickup', 'Minibus'] as $jns) : ?>
                          <option value="<?= $jns ?>" <?= ($mobil['jns_mobil'] ?? '') == $jns ? 'selected' : '' ?>><?= $jns ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <!-- Transmisi -->
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Transmisi</label>
                      <select name="transmisi" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach (['Manual', 'Otomatis'] as $trm) : ?>
                          <option value="<?= $trm ?>" <?= ($mobil['transmisi'] ?? '') == $trm ? 'selected' : '' ?>><?= $trm ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <!-- Tahun -->
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Tahun Pembuatan</label>
                      <input type="number" name="thn_buat" class="form-control" min="1901" max="2155" placeholder="Contoh: 2022"
                        value="<?= e($mobil['thn_buat'] ?? '') ?>" required>
                    </div>
                  </div>
                  <!-- Harga -->
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Biaya Sewa per Hari (Rp)</label>
                      <input type="number" name="hrg_hari" class="form-control" min="0" step="1000" placeholder="Contoh: 350000"
                        value="<?= e(isset($mobil['hrg_hari']) ? (int) $mobil['hrg_hari'] : '') ?>" required>
                    </div>
                  </div>
                  <!-- Status -->
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Status Unit</label>
                      <select name="status_unit" class="form-control" required>
                        <?php foreach (['Tersedia', 'Disewa', 'Perawatan'] as $sts) : ?>
                          <option value="<?= $sts ?>" <?= ($mobil['status_unit'] ?? 'Tersedia') == $sts ? 'selected' : '' ?>><?= $sts ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>
                  <!-- Catatan -->
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Catatan Unit</label>
                      <textarea name="cttn_unit" class="form-control" rows="2" placeholder="Catatan kondisi unit (opsional)"><?= e($mobil['cttn_unit'] ?? '') ?></textarea>
                    </div>
                  </div>
                  <!-- Foto -->
                  <?php foreach (['ft_depan' => 'Foto Depan', 'ft_blkg' => 'Foto Belakang', 'ft_interior' => 'Foto Interior'] as $ft => $label) : ?>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label><?= $label ?></label>
                      <input type="file" name="<?= $ft ?>" class="form-control" accept="image/jpeg,image/png">
                      <small class="form-text text-muted">
                        Format JPG, JPEG atau PNG (maks. 3 MB)<?= $ubah ? ', kosongkan jika tidak diubah' : '' ?>
                      </small>
                      <?php if (!empty($mobil[$ft])) : ?>
                        <img src="<?= base_url('img/' . rawurlencode($mobil[$ft])) ?>" class="img-thumbnail mt-2" style="width: 120px;" alt="<?= $label ?>">
                      <?php endif; ?>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
            </div>
            <div class="card-footer">
              <a href="<?= base_url('Mobil_C/index') ?>" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-primary float-right"><i class="fas fa-save"></i> Simpan</button>
            </div>
          </form>
        </div>

      </div>
    </section>
  </div>
