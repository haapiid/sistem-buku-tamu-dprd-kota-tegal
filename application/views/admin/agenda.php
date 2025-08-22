<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Agenda</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('dashboard/admin'); ?>">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Agenda</li>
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
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal-info">
                                <i class="fa fa-plus"></i> Tambah Agenda
                            </button> <br>
                    <br><div class="card card-warning">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title m-0">Tabel Agenda</h5>
                            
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
                                        <th>Deskripsi</th>
                                        <th>Tanggal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i = 1;
                                        foreach ($agenda as $row) :
                                    ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++; ?></td>
                                        <td><?php echo $row->deskripsi; ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row->date_from)); ?>   s/d  <?php echo date('d-m-Y', strtotime($row->date_to)); ?> </td>
                                        <td class="text-center">
                                            <a title="Edit" href="<?php echo base_url('agenda/edit/'.$row->id); ?>" class="btn btn-sm btn-warning">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a title="Hapus" href="<?php echo base_url('agenda/delete/'.$row->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin akan dihapus?');">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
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

<!-- Modal Tambah Kegiatan -->
<div class="modal fade" id="modal-info">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h3 class="modal-title">Form Tambah Agenda</h3>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?php echo base_url('agenda/add'); ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Tanggal dari</label>
                        <input type="date" name="date_from" class="form-control-file">
                    </div>
                    <div class="form-group">
                        <label>Tanggal sampai</label>
                        <input type="date" name="date_to" class="form-control-file">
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
</div>
<!-- /.modal -->
