<script>
$(document).ready(function() {
    var table = $('#data-table').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "lengthMenu": [10, 25, 50, 100],
        "dom": 'Bfrtip',
        "buttons": ['copy', 'excel', 'csv', 'pdf', 'print'],
        "language": {
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Tidak ada data ditemukan",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data tersedia",
            "infoFiltered": "(disaring dari _MAX_ total data)"
        }
    });

    // Custom filter untuk rentang tanggal
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var minDate = $('#filter-tanggal-dari').val();
        var maxDate = $('#filter-tanggal-sampai').val();
        var tableDate = data[3]; // Kolom ke-4 = Tanggal

        var formattedTableDate = moment(tableDate, "DD-MM-YYYY").format("YYYY-MM-DD");

        if ((minDate === "" || formattedTableDate >= minDate) && 
            (maxDate === "" || formattedTableDate <= maxDate)) {
            return true;
        }
        return false;
    });

    // Custom filter untuk kategori
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var kategori = $('#filter-kategori').val(); // Ambil kategori yang dipilih
        var tableKategori = data[6]; // Kolom ke-7 = Status (misalnya, status pada kolom ini)

        if (kategori === "") {
            return true; // Jika "Semua" dipilih, tampilkan semua data
        }

        // Pastikan kategorinya cocok dengan nilai yang ada di tabel
        if (kategori === "PENDING" && tableKategori.includes("PENDING")) {
            return true;
        } else if (kategori === "DITERIMA" && tableKategori.includes("DITERIMA")) {
            return true;
        } else if (kategori === "DITOLAK" && tableKategori.includes("DITOLAK")) {
            return true;
        }

        return false;
    });

    // Event listener untuk input tanggal dan kategori
    $('#filter-tanggal-dari, #filter-tanggal-sampai, #filter-kategori').on('change', function() {
        table.draw();
    });
});
</script>


<footer class="main-footer">
    <strong>Copyright &copy; 2025 <a>DPRD Kota Tegal</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      
    </div>

  <!-- jQuery UI 1.11.4 -->
  <script src="<?php echo base_url('template/plugins/jquery-ui/jquery-ui.min.js'); ?>"></script>
  <!-- Ensure jQuery is loaded before other scripts -->

  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="<?php echo base_url('template/plugins/bootstrap/js/bootstrap.bundle.min.js'); ?>"></script>
  <!-- ChartJS -->
  <script src="<?php echo base_url('template/plugins/chart.js/Chart.min.js'); ?>"></script>
  <!-- Sparkline -->
  <script src="<?php echo base_url('template/plugins/sparklines/sparkline.js'); ?>"></script>
  <!-- JQVMap -->
  <script src="<?php echo base_url('template/plugins/jqvmap/jquery.vmap.min.js'); ?>"></script>
  <script src="<?php echo base_url('template/plugins/jqvmap/maps/jquery.vmap.usa.js'); ?>"></script>
  <!-- jQuery Knob Chart -->
  <script src="<?php echo base_url('template/plugins/jquery-knob/jquery.knob.min.js'); ?>"></script>
  <!-- daterangepicker -->
  <script src="<?php echo base_url('template/plugins/moment/moment.min.js'); ?>"></script>
  <script src="<?php echo base_url('template/plugins/daterangepicker/daterangepicker.js'); ?>"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="<?php echo base_url('template/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js'); ?>"></script>
  <!-- Summernote -->
  <script src="<?php echo base_url('template/plugins/summernote/summernote-bs4.min.js'); ?>"></script>
  <!-- overlayScrollbars -->
  <script src="<?php echo base_url('template/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js'); ?>"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url('template/dist/js/adminlte.js'); ?>"></script>
  <!-- AdminLTE for demo purposes -->
</footer>
