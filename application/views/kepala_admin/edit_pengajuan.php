<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo $title; ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a>Dashboard</a></li>
                        <li class="breadcrumb-item active"><?php echo $title; ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">

                    <div class="card card-warning">
                        <div class="card-header ">
                            <h3 class="card-title ">Update Status Pengajuan</h3>
                        </div>
                        <div class="card-body">
                        <form action="<?php echo base_url('pengajuan/edit_aksi/' . $pengajuan['id']); ?>" method="post" enctype="multipart/form-data">
                        
                        <input type="hidden" name="id_tamu" value="<?= isset($pengajuan['id_tamu']) ? $pengajuan['id_tamu'] : ''; ?>">

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="form-group"> 
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?= isset($tamu['nama']) ? $tamu['nama'] : ''; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Instansi</label>
                                    <input name="instansi" class="form-control" value="<?= isset($tamu['instansi']) ? $tamu['instansi'] : ''; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Kunjungan</label>
                                    <input name="tgl_kunjungan" class="form-control" value="<?= isset($pengajuan['tgl_kunjungan']) ? $pengajuan['tgl_kunjungan'] : ''; ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <input name="tujuan" class="form-control" value="<?= isset($pengajuan['tujuan']) ? $pengajuan['tujuan'] : ''; ?>" readonly>
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                            <div class="form-group">
                                    <label>Jam</label>
                                    <input name="jam" class="form-control" value="<?= isset($pengajuan['jam']) ? $pengajuan['jam'] : ''; ?>" readonly>
                                </div>
                            <div class="form-group">
                                    <label>Topik</label>
                                    <input name="topik" class="form-control" value="<?= isset($pengajuan['topik']) ? $pengajuan['topik'] : ''; ?>" readonly>
                                </div>

                            <div class="form-group">
                                <label>Surat</label><br>
                                <?php if (!empty($pengajuan['surat_file'])): ?>
                                    <a href="<?= base_url('assets/surat/' . $pengajuan['surat_file']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Surat</a>
                                <?php else: ?>
                                    <span class="text-muted">Belum ada surat</span>
                                <?php endif; ?>
                            </div>

                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <option value="pending" <?= ($pengajuan['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                        <option value="approved" <?= ($pengajuan['status'] == 'approved') ? 'selected' : ''; ?>>Diterima</option>
                                        <option value="rejected" <?= ($pengajuan['status'] == 'rejected') ? 'selected' : ''; ?>>Ditolak</option>
                                    </select>                                  
                                </div>
                            </div>
                        </div>

                        <!-- Bagian Bawah untuk Tanggapan -->
                        <div class="form-group">
                            <label>Tanggapan</label>
                            <textarea name="tanggapan" class="form-control" rows="4" required><?= isset($pengajuan['tanggapan']) ? $pengajuan['tanggapan'] : ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <div class="btn-group">
                                <a class="btn btn-warning btn-sm me-3" href="<?php echo base_url('pengajuan'); ?>">
                                    <i class="fa fa-arrow-left"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
