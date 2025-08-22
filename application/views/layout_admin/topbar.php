<!-- <nav class="navbar navbar-expand-lg navbar-dark bg-warning" style="margin-left: 250px;">
    <div class="container-fluid">
        <span class="navbar-brand text-dark">Sistem Informasi</span>
        <div class="d-flex">
            <span class="text-dark me-3">Halo, <?php echo $this->session->userdata('nama'); ?>!</span>
            <a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-light">Logout</a>
        </div>
    </div>
</nav> -->

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>

      <li>
      <a href="<?php echo base_url('admin/logout'); ?>" class="btn btn-light" onclick="return confirm('Apakah Anda ingin Keluar?');">Logout</a>
      </li>
      
    </ul>
  </nav>
  <!-- /.navbar -->
