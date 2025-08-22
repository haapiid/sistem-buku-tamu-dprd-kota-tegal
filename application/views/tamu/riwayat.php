<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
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
                            <h5 class="card-title m-0">Tabel Riwayat Kunjungan</h5>
                            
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
                        </div><br>
                            <table class="table table-striped table-bordered table-hover" id="data-table" width="100%" cellspacing="0">
                                <thead class="table-dark">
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
                                    if ($row['status'] == 'done') : // Hanya tampilkan yang statusnya SELESAI
                                        $tamu = $this->Tamu_model->getById($row['id_tamu']);
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++; ?></td>
                                    <td><?= isset($tamu['nama']) ? $tamu['nama'] : '-'; ?></td>
                                    <td><?= isset($tamu['instansi']) ? $tamu['instansi'] : '-'; ?></td>
                                    <td><?= isset($row['tgl_kunjungan']) ? date('d-m-Y', strtotime($row['tgl_kunjungan'])) : '-'; ?></td>
                                    <td><?= isset($row['tujuan']) ? $row['tujuan'] : '-'; ?></td>
                                    <td>
                                        <?php if (!empty($row['surat_file'])): ?>
                                            <a href="<?= base_url('./assets/surat/' . $row['surat_file']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Surat</a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">
                                            <i class="fa fa-check-circle"></i> SELESAI
                                        </span>
                                    </td>
                                    <td><?= isset($row['tanggapan']) ? $row['tanggapan'] : '-'; ?></td>
                                    <td>
                                        <span class="text-muted">Sudah Dikonfirmasi</span>
                                    </td>
                                </tr>
                                <?php 
                                    endif; // Akhir filter status done
                                endforeach; 
                                ?>
                                


<script>
    $(document).ready(function() {
        $(document).on('click', '.konfirmasi-btn', function() {
            var idKunjungan = $(this).data('id');
            var $this = $(this); // Simpan referensi tombol

            // Pastikan konfirmasi hanya terjadi sekali
            if (!$this.data('clicked')) {
                $this.data('clicked', true);

                if (confirm('Apakah Anda sudah berkunjung?')) {
                    $.ajax({
                        url: '<?= base_url('tamu/confirm_tamu'); ?>/' + idKunjungan,
                        method: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status == 'success') {
                                alert('Terimakasih telah berkunjung, silakan isi form kesan pesan!');
                                
                                // Update tampilan status menjadi SELESAI
                                $this.closest('tr').find('td:eq(6)').html('<span class="badge bg-primary"><i class="fa fa-check-circle"></i> SELESAI</span>');

                                // Nonaktifkan tombol setelah diklik
                                $this.prop('disabled', true).text('Sudah Dikonfirmasi');
                            } else {
                                alert(response.message);
                                $this.data('clicked', false); // Reset klik jika gagal
                            }
                        },
                        error: function() {
                            alert('Terjadi kesalahan.');
                            $this.data('clicked', false); // Reset klik jika error
                        }
                    });
                } else {
                    // Jika batal, reset flag klik
                    $this.data('clicked', false);
                }
            }
        });
    });
</script>

                                </tbody>
                            </table>


                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
