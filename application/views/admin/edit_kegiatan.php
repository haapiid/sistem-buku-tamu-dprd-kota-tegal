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
                        <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard/admin'); ?>">Dashboard</a></li>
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
                            <h3 class="card-title ">Edit Kegiatan</h3>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo base_url('c_kegiatan/edit_aksi/'); ?>" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?php echo $kegiatan['id']; ?>">

                                <div class="form-group">
                                    <label>Judul</label>
                                    <input type="text" name="judul" class="form-control" value="<?php echo $kegiatan['judul']; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi Kegiatan</label>
                                    <textarea name="deskripsi" class="form-control" rows="4" required><?php echo $kegiatan['deskripsi']; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Foto Kegiatan</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" name="foto" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <?php if (!empty($kegiatan['foto'])): ?>
                                                <img src="<?php echo base_url('assets/images/kegiatan/' . $kegiatan['foto']); ?>" 
                                                     alt="Foto Kegiatan" class="img-thumbnail" width="100">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="btn-group">
                                        <a class="btn btn-warning btn-sm me-3" href="<?php echo base_url('kegiatan'); ?>">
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
