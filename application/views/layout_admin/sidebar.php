<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <div class="brand-link ">
    <img src="http://localhost/buku_tamu_dprd2/assets/logo.png" alt="Logo" class="brand-image img-circle elevation-3 logo-shadow" style="opacity: .8 box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.8);">
      <h4 class="brand-text font-weight-light">DIGTAMU</h4>
      <h4 class="brand-text font-weight-light" style="padding-left: 53px">DRPD KOTA TEGAL</h4>
</div>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image ">
          <img src="http://localhost/buku_tamu_dprd2/assets/admin.png" class="img-circle elevation-2 logo-shadow" alt="User Image">
        </div>
        <div class="info">
        <span class="brand text text-light me-3">Halo, <?php echo $this->session->userdata('username'); ?>!</span>
        
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
                <a href="<?php echo base_url('dashboard/admin'); ?>"
                class="nav-link <?php echo (current_url() == base_url('dashboard/admin')) ? 'active' : ''; ?>">
                  
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
               <!-- <li class="nav-item">
              <a href="#" class="nav-link <?php echo (current_url() == base_url ('#')) ? 'menu-open' : ''; ?>">
                  <i class="nav-icon fas fa-folder"></i>
                  <p>
                      Kelola Tamu
                      <i class="right fas fa-angle-left"></i>
                  </p>
              </a>
              <ul class="nav nav-treeview">
              <li class="nav-item">
                  <a href="<?php echo base_url('admin/pengajuan'); ?>" 
                    class="nav-link <?php echo (current_url() == base_url('admin/pengajuan')) ? 'active' : ''; ?>">
                      <i class="far fa-circle nav-icon"></i>
                      <p>Pengajuan Tamu</p>
                  </a>
              </li>

                  <li class="nav-item">
                      <a href="<?php echo base_url('admin/buku_tamu'); ?>" 
                        class="nav-link <?php echo (current_url() == base_url ('/admin/buku_tamu')) ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Buku Tamu</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="<?php echo base_url('admin/data_user'); ?>" 
                        class="nav-link <?php echo (current_url() == base_url ('/admin/data_user')) ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Data User</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="<?php echo base_url('admin/kesan'); ?>" 
                        class="nav-link <?php echo (current_url() == base_url ('/admin/kesan')) ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Kesan Pesan Tamu</p>
                      </a>
                  </li>
              </ul>
          </li> -->

          <?php
          // Ambil segment dari URL untuk mengecek halaman yang sedang aktif
          $segment1 = $this->uri->segment(1); // admin
          $segment2 = $this->uri->segment(2); // pengajuan, buku_tamu, data_user, kesan

          // Daftar submenu yang termasuk dalam "Kelola Tamu"
          $kelola_tamu_pages = ['pengajuan', 'buku_tamu', 'data_user', 'kesan', 'admin'];

          // Cek apakah halaman saat ini termasuk dalam "Kelola Tamu"
          $is_kelola_tamu_open = in_array($segment1, $kelola_tamu_pages);
          ?>

            <li class="nav-item">
                <a href="<?php echo base_url('pengajuan'); ?>" 
                    class="nav-link <?php echo ($segment1 == 'pengajuan') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-calendar-plus"></i>
                    <p>Pengajuan Kunjungan</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url('admin/buku_tamu'); ?>"  
                    class="nav-link <?php echo ($segment1 == 'admin' && $segment2 == 'buku_tamu') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-book"></i>
                    <p>Buku Tamu</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url('admin/data_user'); ?>" 
                    class="nav-link <?php echo ($segment1 == 'admin' && $segment2 == 'data_user') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-users"></i>
                    <p>Data User</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo base_url('admin/kesan'); ?>" 
                    class="nav-link <?php echo ($segment1 == 'admin' && $segment2 == 'kesan') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-comments"></i>
                    <p>Kesan Pesan Tamu</p>
                </a>
            </li>



          <!-- <?php
            // Ambil segment dari URL
            $segment1 = $this->uri->segment(1); // Controller utama
            $segment2 = $this->uri->segment(2); // Metode dalam controller

            // Daftar submenu yang termasuk dalam "Setting Web"
            $setting_web_pages = ['c_profile', 'c_kegiatan', 'agenda', 'home'];

            // Cek apakah halaman saat ini termasuk dalam "Setting Web"
            $is_setting_web_open = in_array($segment1, $setting_web_pages);
            ?>

            <li class="nav-item <?php echo ($is_setting_web_open) ? 'menu-open' : ''; ?>">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cog"></i>
                    <p>
                        Setting Web
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="<?php echo base_url('c_profile'); ?>" 
                            class="nav-link <?php echo ($segment1 == 'c_profile') ? 'active' : ''; ?>">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Profile</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('c_kegiatan'); ?>"  
                            class="nav-link <?php echo ($segment1 == 'c_kegiatan') ? 'active' : ''; ?>">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kegiatan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo base_url('agenda'); ?>"  
                            class="nav-link <?php echo ($segment1 == 'agenda') ? 'active' : ''; ?>">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Agenda</p>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="<?php echo base_url('home/prosedur'); ?>"  
                            class="nav-link <?php echo ($segment1 == 'home' && $segment2 == 'prosedur') ? 'active' : ''; ?>">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Prosedur</p>
                        </a>
                    </li> 
                </ul>
            </li> -->



          <!-- <?php
          // Ambil segment dari URL untuk mengecek halaman yang sedang aktif
          $segment1 = $this->uri->segment(1); // laporan
          $segment2 = $this->uri->segment(2); // data_user, buku_tamu, kesan

          // Daftar submenu yang termasuk dalam "Laporan"
          $laporan_pages = ['lap_data_user', 'lap_buku_tamu', 'lap_kesan'];

          // Cek apakah halaman saat ini termasuk dalam "Laporan"
          $is_laporan_open = in_array($segment2, $laporan_pages);
          ?>

          <li class="nav-item <?php echo ($is_laporan_open) ? 'menu-open' : ''; ?>">
              <a href="#" class="nav-link ">
                  <i class="nav-icon fas fa-chart-line"></i>
                  <p>
                      Laporan
                      <i class="right fas fa-angle-left"></i>
                  </p>
              </a>
              <ul class="nav nav-treeview">
                  <li class="nav-item">
                      <a href="<?php echo base_url('laporan/lap_data_user'); ?>"  
                          class="nav-link <?php echo ($segment2 == 'lap_data_user') ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Data User</p>
                      </a> 
                  </li>
                  <li class="nav-item">
                      <a href="<?php echo base_url('laporan/lap_buku_tamu'); ?>"  
                          class="nav-link <?php echo ($segment2 == 'lap_buku_tamu') ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Data Buku Tamu</p>
                      </a>
                  </li>
                  <li class="nav-item">
                      <a href="<?php echo base_url('laporan/lap_kesan'); ?>"  
                          class="nav-link <?php echo ($segment2 == 'lap_kesan') ? 'active' : ''; ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Data Kesan Pesan</p>
                      </a>
                  </li>
              </ul>
          </li> -->



        </ul>
        </nav>
      
          <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>