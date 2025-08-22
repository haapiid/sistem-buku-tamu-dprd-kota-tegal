<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?php echo $title; ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?php echo base_url('dashboard/admin'); ?>">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active"><?php echo $title; ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            

            <!-- Tabel Data -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-warning">
                        <div class="card-header">
                            <h5 class="card-title">Tabel Kesan dan Pesan</h5>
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
                        <table class="table table-striped table-bordered table-hover" id="data-table" width="100%" cellspacing="0">
                                <thead class="table-dark">
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>Tujuan</th>
                                        <th>Surat</th>
                                        <th>Kesan</th>
                                        <th>Pesan</th>
                                        <th>Hasil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                
                                <?php if (!empty($kesan)): ?>
                                <?php $i = 1; foreach ($kesan as $row): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo isset($kunj['tgl_kunjungan']) ? $kunj['tgl_kunjungan'] : 'N/A'; ?></td>
                                        <td><?php echo isset($kunj['tujuan']) ? $kunj['tujuan'] : 'N/A'; ?></td>
                                        <td>
                                            <?php if (!empty($kunj['surat_file'])): ?>
                                                <a href="<?= base_url('./assets/surat/' . $kunj['surat_file']); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Surat</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $row->kesan; ?></td> <!-- Akses sebagai objek -->
                                        <td><?php echo $row->pesan; ?></td> <!-- Akses sebagai objek -->
                                        <td>
                                            <?php if (!empty($row->hasil)): ?> <!-- Akses sebagai objek -->
                                                <a href="<?php echo base_url('assets/hasil_kunjungan/' . $row->hasil); ?>" target="_blank" class="btn btn-sm btn-info">Lihat Hasil</a>
                                            <?php else: ?>
                                                Tidak ada file
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7">Tidak ada data</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada kesan dan pesan.</td>
                                </tr>
                            <?php endif; ?>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
