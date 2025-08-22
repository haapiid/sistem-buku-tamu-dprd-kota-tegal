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
                            <h3 class="card-title ">Edit Profile</h3>
                        </div>
                        <div class="card-body">
                            <form action="<?php echo base_url('c_profile/edit_profile/'); ?>" method="post" enctype="multipart/form-data">

                                <div class="form-group">
                                    <label>About Us</label>
                                    <textarea name="about_us" class="form-control" rows="4" required><?php echo $profile['about_us']; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Visi</label>
                                    <textarea name="visi" class="form-control" rows="4" required><?php echo $profile['visi']; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Misi</label>
                                    <textarea name="misi" class="form-control" rows="4" required><?php echo $profile['misi']; ?></textarea>
                                </div>

                                <div class="form-group">
                                    <div class="btn-group">
                                        <a class="btn btn-warning btn-sm me-3" href="<?php echo base_url('c_profile'); ?>">
                                            <i class="fa fa-arrow-left"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-save"></i> Update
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
