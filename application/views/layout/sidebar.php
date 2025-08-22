<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <div class="brand-link ">
        <img src="http://localhost/buku_tamu_dprd2/buku_tamu_dprd2/assets/logo.png" alt="Logo" class="brand-image img-circle elevation-3 logo-shadow" style="opacity: .8; box-shadow: 0px 0px 15px rgba(255, 255, 255, 0.8);">
        <h4 class="brand-text font-weight-light">DIGTAMU</h4>
        <h4 class="brand-text font-weight-light" style="padding-left: 53px">DRPD KOTA TEGAL</h4>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="http://localhost/buku_tamu_dprd2/buku_tamu_dprd2/assets/admin.png" class="img-circle elevation-2 logo-shadow" alt="User Image">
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
                    <a href="<?php echo base_url('tamu/dashboard'); ?>"
                       class="nav-link <?php echo (current_url() == base_url('tamu/dashboard')) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url('tamu/pengajuan_kunjungan'); ?>"
                       class="nav-link <?php echo (current_url() == base_url('tamu/pengajuan_kunjungan')) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-calendar-plus"></i>
                        <p>Pengajuan Kunjungan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('tamu/status/' . $this->session->userdata('id_tamu')); ?>"
                       class="nav-link <?php echo (current_url() == site_url('tamu/status/' . $this->session->userdata('id_tamu'))) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>Status Kunjungan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('tamu/riwayat/' . $this->session->userdata('id_tamu')); ?>"
                       class="nav-link <?php echo (current_url() == site_url('tamu/riwayat/' . $this->session->userdata('id_tamu'))) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Riwayat Kunjungan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo base_url('tamu/kesan'); ?>"
                       class="nav-link <?php echo (current_url() == base_url('tamu/kesan' . $this->session->userdata('id_tamu'))) ? 'active' : ''; ?>">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>Kesan Pesan Tamu</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
