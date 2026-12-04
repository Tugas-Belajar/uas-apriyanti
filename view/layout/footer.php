  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
      Apriyanti &middot; NIM 2622520002
    </div>
    <!-- Default to the left -->
    <strong>RodaKita Rental Mobil</strong> &middot; Desain &amp; Pemrograman Web Lanjutan
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="<?= adminlte_url('plugins/jquery/jquery.min.js') ?>"></script>
<!-- Bootstrap 4 -->
<script src="<?= adminlte_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<!-- DataTables -->
<script src="<?= adminlte_url('plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= adminlte_url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<!-- AdminLTE App -->
<script src="<?= adminlte_url('dist/js/adminlte.min.js') ?>"></script>
<script>
  $(function () {
    $('.datatable').DataTable({
      autoWidth: false,
      language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_ data', info: 'Data _START_ - _END_ dari _TOTAL_',
                  infoEmpty: 'Tidak ada data', zeroRecords: 'Data tidak ditemukan', emptyTable: 'Belum ada data',
                  paginate: { previous: 'Sebelumnya', next: 'Berikutnya' } }
    });
  });
</script>
</body>
</html>
