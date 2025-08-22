<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6" >
                    <h1 class="m-0">Status Kunjungan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('tamu/dashboard'); ?>">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active"><?php echo $title; ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <br><div class="card card-warning">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title m-0">Tabel Status Kunjungan</h5>
                            
                        </div>

                        <div class="card-body">
                            <div class="row mb-3" style="margin-bottom: 20px;">
                                <div class="col-md-4">
                            <label for="filter-tanggal-dari">Dari Tanggal:</label>
                            <input type="date" id="filter-tanggal-dari" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="filter-tanggal-sampai">Sampai Tanggal:</label>
                            <input type="date" id="filter-tanggal-sampai" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="filter-kategori">Filter Kategori:</label>
                            <select id="filter-kategori" class="form-control">
                                <option value="">Semua</option>
                                <option value="PENDING">Pending</option>
                                <option value="DITERIMA">Diterima</option>
                                <option value="DITOLAK">Ditolak</option>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
<br>
                            <table class="table table-striped table-bordered table-hover" id="data-table" width="100%" cellspacing="0">
                                <thead class="table-dark" >
                                    <tr class="text-center">
                                        <th style="width: 40px;">No</th>
                                        <th>Nama</th>
                                        <th>Instansi</th>
                                        <th>Tanggal</th>
                                        <th>Tujuan</th>
                                        <th>Surat</th>
                                        <th>Status</th>
                                        <th>Tanggapan</th>
                                        <th>Konfirmasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                $i = 1;
                                foreach ($kunjungan as $row) :
                                    if ($row['status'] == 'pending' || $row['status'] == 'approved') : // Filter hanya pending dan diterima
                                        $tamu = $this->Tamu_model->getById($row['id_tamu']);
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++; ?></td>
                                        <td><?= isset($tamu['nama']) ? $tamu['nama'] : '-'; ?></td>
                                        <td><?= isset($tamu['instansi']) ? $tamu['instansi'] : '-'; ?></td>
                                        <td>
                                        <?= isset($row['tgl_kunjungan']) ? date('d-m-Y', strtotime($row['tgl_kunjungan'])) : '-'; ?>
                                        </td>
                                        <td><?= isset($row['tujuan']) ? $row['tujuan'] : '-'; ?></td>
                                        <td>
                                            <?php if (!empty($row['surat_file'])): ?>
                                                <a href="<?= base_url('./assets/surat/' . $row['surat_file']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Surat</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($row['status'] == 'pending') : ?>
                                                <span class="badge bg-warning text-dark">
                                                    <i class="fa fa-clock"></i> PENDING
                                                </span>
                                            <?php elseif ($row['status'] == 'approved') : ?>
                                                <span class="badge bg-success">
                                                    <i class="fa fa-check-circle"></i> DITERIMA
                                                </span>
                                            <?php elseif ($row['status'] == 'rejected') : ?>
                                                <span class="badge bg-danger">
                                                    <i class="fa fa-times-circle"></i> DITOLAK
                                                </span>
                                            <?php elseif ($row['status'] == 'done') : ?>
                                                <span class="badge bg-primary">
                                                    <i class="fa fa-check-circle"></i> SELESAI
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= isset($row['tanggapan']) ? $row['tanggapan'] : '-'; ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'approved') : ?>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-info konfirmasi-btn" data-id="<?= $row['id']; ?>" data-toggle="modal" data-target="#feedbackModal">Selesai</a>
                                            <?php else : ?>
                                                <span class="text-muted">Menunggu Persetujuan</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Modal -->
                                        <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="feedbackModalLabel">Kesan dan Pesan</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Terima kasih telah berkunjung, silakan isi kesan dan pesan Anda:</p>
                                                        <form action="<?php echo base_url('tamu/addkesan'); ?>" method="post" id="feedbackForm" enctype="multipart/form-data">               
                                                        <div class="form-group">
                                                            <label for="kesan">Kesan</label>
                                                            <textarea name="kesan" class="form-control" required></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="pesan">Pesan</label>
                                                            <textarea name="pesan" class="form-control" required></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label for="hasil">Upload Hasil (PDF)</label>
                                                            <input type="file" name="hasil" class="form-control" accept=".pdf">
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                                    </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <script>
                                        $(document).ready(function() {
                                            $(document).on('click', '.konfirmasi-btn', function() {
                                                var idKunjungan = $(this).data('id');  // Mendapatkan ID kunjungan dari tombol yang diklik
                                                var $this = $(this);  // Menyimpan referensi tombol yang diklik

                                                // Pastikan konfirmasi hanya terjadi sekali
                                                if (!$this.data('clicked')) {
                                                    $this.data('clicked', true);

                                                    if (confirm('Apakah Anda sudah berkunjung?')) { // Konfirmasi dengan pengguna
                                                        $.ajax({
                                                            url: '<?= base_url('tamu/confirm_tamu'); ?>/' + idKunjungan,  // URL untuk controller yang akan memproses konfirmasi
                                                            method: 'POST',  // Metode HTTP POST
                                                            dataType: 'json',  // Format data yang diterima berupa JSON
                                                            success: function(response) {
                                                                if (response.status == 'success') {
                                                                    alert('Terimakasih telah berkunjung, silakan isi form kesan pesan!');

                                                                    // Update tampilan status menjadi SELESAI
                                                                    $this.closest('tr').find('td:eq(6)').html('<span class="badge bg-primary"><i class="fa fa-check-circle"></i> SELESAI</span>');

                                                                    // Nonaktifkan tombol setelah diklik
                                                                    $this.prop('disabled', true).text('Sudah Dikonfirmasi');
                                                                } else {
                                                                    alert(response.message);
                                                                    $this.data('clicked', false); // Reset flag klik jika gagal
                                                                }
                                                            },
                                                            error: function() {
                                                                alert('Terjadi kesalahan.');
                                                                $this.data('clicked', false); // Reset flag klik jika terjadi error
                                                            }
                                                        });
                                                    } else {
                                                        // Jika user batal, reset flag klik
                                                        $this.data('clicked', false);
                                                    }
                                                }
                                            });
                                        });
                                    </script>
                                        <script>
                                            $(document).ready(function() {
                                                $('.konfirmasi-btn').on('click', function() {
                                                    var id = $(this).data('id');
                                                    $('#feedbackId').val(id); // Set the ID in the hidden input
                                                    $('#feedbackModal').modal('show'); // Show the modal
                                                });

                                                $('#feedbackForm').on('submit', function(e) {
                                                    e.preventDefault(); // Prevent default form submission
                                                    // You can add any additional validation or processing here if needed
                                                    this.submit(); // Submit the form
                                                });
                                            });
                                        </script>

                                        <?php 
                                            endif; // Akhir filter untuk pending dan diterima
                                        endforeach; 
                                        ?>



                                    </tr>
                               
                                </tbody>
                            </table>
                        </div>

                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->