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
                        <li class="breadcrumb-item"><a href="<?php echo base_url('tamu/dashboard'); ?>">Dashboard</a></li>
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
                            <h3 class="card-title ">Form Pengajuan Kunjungan</h3>
                        </div>
                        <div class="card-body">

                        <form method="post" action="<?= base_url('pengajuan/add'); ?>" enctype="multipart/form-data">
                        <input type="hidden" name="id_tamu" value="<?= $this->session->userdata('id_tamu'); ?>">

                        <div class="row">
                            <!-- Kolom Kiri -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" class="form-control" value="<?= isset($tamu['nama']) ? $tamu['nama'] : ''; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Instansi</label>
                                    <input type="text" name="instansi" class="form-control" value="<?= isset($tamu['instansi']) ? $tamu['instansi'] : ''; ?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Jumlah Tamu</label>
                                    <input type="number" name="jml_tamu" class="form-control" required min="1">
                                </div>

                                <div class="form-group">
                                    <label>Upload Surat</label>
                                    <br><strong>File dalam bentuk PDF, max. 10 MB</strong>
                                    <input type="file" name="surat_file" class="form-control-file" accept=".pdf">
                                </div>
                            </div>

                            <!-- Kolom Kanan -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Kunjungan</label>
                                    <input type="date" name="tgl_kunjungan" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <select name="tujuan" class="form-control" required>
                                        <option value="" disabled selected>Pilih Tujuan</option>
                                        <option value="Ruang Rapat">Ruang Rapat</option>
                                        <option value="Bagian Administrasi">Bagian Administrasi</option>
                                        <option value="Pelayanan Publik">Pelayanan Publik</option>
                                        <option value="Kantor Kepala">Kantor Kepala</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                </div>


                                <div class="form-group">
                                    <label>Jam</label>
                                    <input type="time" name="jam" class="form-control" required>
                                </div>

                                <div class="form-group">
                                    <label>Topik</label>
                                    <input type="text" name="topik" class="form-control" required>
                                </div>

                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fa fa-save"></i> Simpan
                            </button>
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
