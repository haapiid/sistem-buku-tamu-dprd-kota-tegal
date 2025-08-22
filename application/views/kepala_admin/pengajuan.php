<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Pengajuan Kunjungan</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a>Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active">Pengajuan Kunjungan</li>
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
                    <br><div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title m-0">Tabel Pengajuan Kunjungan</h5>
                            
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

                            <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover" id="data-table" width="100%" cellspacing="0">

                                <thead class="table-dark" style="margin-top: 20px;">
                                    <tr class="text-center">
                                        <th style="width: 40px;">No</th>
                                        <th>Nama</th>
                                        <th>Instansi</th>
                                        <th>Tanggal Kunjungan</th>
                                        <th>Tujuan</th>
                                        <th>Surat</th>
                                        <th>Status</th>
                                        <th>Tanggapan</th>
                                        <th>Update Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                    $i = 1;
                                    foreach ($pengajuan as $row) :
                                        if ($row->status == 'pending' || $row->status == 'approved' || $row->status == 'rejected') : // Hanya tampilkan pending & diterima
                                ?>
                                    <tr>
                                        <td class="text-center"><?php echo $i++; ?></td>
                                        <td><?php echo $row->nama; ?></td>
                                        <td><?php echo $row->instansi; ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row->tgl_kunjungan)); ?></td>
                                        <td><?php echo $row->tujuan; ?></td>
                                        <td>
                                            <?php if (!empty($row->surat_file)): ?>
                                                <a href="<?= base_url('assets/surat/' . $row->surat_file); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Surat</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                        <?php if ($row->status == 'pending') : ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fa fa-clock"></i> PENDING
                                            </span>
                                        <?php elseif ($row->status == 'approved') : ?>
                                            <span class="badge bg-success">
                                                <i class="fa fa-check-circle"></i> DITERIMA
                                            </span>
                                        <?php elseif ($row->status == 'rejected') : ?>
                                            <span class="badge bg-danger">
                                                <i class="fa fa-times-circle"></i> DITOLAK
                                            </span>
                                        <?php elseif ($row->status == 'done') : ?>
                                            <span class="badge bg-primary">
                                                <i class="fa fa-check-circle"></i> SELESAI
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                        <td><?php echo $row->tanggapan; ?></td>
                                        <td class="text-center">
                                            <a title="Edit" href="<?php echo base_url('pengajuan/editin/'.$row->id); ?>" class="btn btn-sm btn-warning">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                        <?php 
                                                endif; // Akhir filter hanya pending & diterima
                                            endforeach; 
                                        ?>
                                </tbody>
                            </table>
                            </div>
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


