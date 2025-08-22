<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard Kepala Admin</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard/kepala_admin'); ?>">Dashboard</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
          <!-- Small boxes (Stat box) -->
          <div class="row">
              <div class="col-lg-3 col-6">
                  <!-- small box -->
                  <div class="small-box box-blue">
                    <div class="icon">
                        <i class="ion ion-compose"></i>
                    </div>
                      <div class="inner">
                      <h3 style="color: white;"><?php echo $this->session->userdata('jumlah_pengajuan'); ?></h3>
                      <h5><b>Pengajuan Tamu</b></h5>

                      </div>
                      <a href="<?php echo base_url('pengajuan/pengajuan'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                  </div>
              </div>
              <!-- ./col -->
              <div class="col-lg-3 col-6">
                  <!-- small box -->
                  <div class="small-box box-green">
                      <div class="inner">
                          <h3 style="color: white;"><?php echo $this->session->userdata('jumlah_butam'); ?></h3>
                          <h5><b>Buku Tamu</b></h5>
                      </div>
                      <div class="icon">
                          <i class="ion ion-ios-bookmarks"></i>
                      </div>
                      <a href="<?php echo base_url('admin/butam'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                  </div>
              </div>
            
              <!-- ./col -->
              <div class="col-lg-3 col-6">
                  <!-- small box -->
                  <div class="small-box box-red">
                      <div class="inner">
                          <h3 style="color: white;"><?php echo $this->session->userdata('jumlah_kesan'); ?></h3>
                          <h5><b>Kesan Pesan Tamu</b></h5>
                      </div>
                      <div class="icon">
                          <i class="ion ion-chatboxes"></i>
                      </div>
                      <a href="<?php echo base_url('admin/kesan_psn'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                  </div>
              </div>
              <!-- ./col -->
          </div>
          <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
  </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
