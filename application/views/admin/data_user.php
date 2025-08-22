<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data User</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard/admin'); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data User</li>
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
                    <div class="card card-warning">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title m-0">Tabel User</h5>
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
                            <!-- <div class="col-md-4">
                                <label for="filter-kategori">Filter Kategori:</label>
                                <select id="filter-kategori" class="form-control">
                                    <option value="">Semua</option>
                                    <option value="PENDING">Pending</option>
                                    <option value="DITERIMA">Diterima</option>
                                    <option value="DITOLAK">Ditolak</option>
                                </select>
                            </div> -->
                        </div><br>
                            <?php if (!empty($tamu)) { ?>
                            <table class="table table-striped table-bordered table-hover" id="data-table" width="100%" cellspacing="0">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th style="width: 40px;">No</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Instansi</th>
                                        <th>No. Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    foreach ($tamu as $row) { ?>
                                        <tr>
                                            <td class="text-center"><?= $no++; ?></td>
                                            <td><?= htmlspecialchars($row->nama); ?></td>
                                            <td><?= htmlspecialchars($row->username); ?></td>
                                            <td><?= htmlspecialchars($row->email); ?></td>
                                            <td><?= htmlspecialchars($row->instansi); ?></td>
                                            <td><?= htmlspecialchars($row->no_telp); ?></td>
                                            <td class="text-center">
                                                <a title="Hapus" href="<?php echo site_url('admin/delete/' . $row->id_tamu); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                            <?php } else { ?>
                                <p class="text-center">Tidak ada Data User.</p>
                            <?php } ?>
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
<!-- 
 Modal Tambah User -->
<!-- <div class="modal fade" id="modal-info">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h3 class="modal-title">Form Tambah User</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?php echo base_url('user/add'); ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Instansi</label>
                        <input type="text" name="instansi" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> -->

