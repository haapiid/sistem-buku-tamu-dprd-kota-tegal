<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu DPRD</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>"> -->
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/icheck-bootstrap/icheck-bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/jqvmap/jqvmap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/dist/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/overlayScrollbars/css/OverlayScrollbars.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/daterangepicker/daterangepicker.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('template/plugins/summernote/summernote-bs4.min.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/custom.css'); ?>">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">

    <!-- jQuery (pastikan sudah ada) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- DataTables Buttons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>



    <style>
        .small-box .icon {
    color: rgba(255, 255, 255, 0.62) !important; /* Warna putih lebih jelas */
    opacity: 1 !important; /* Hilangkan transparansi */
    }

    .small-box {
    color: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .small-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .small-box .inner h3 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .small-box .inner h5 {
        font-size: 1.2rem;
        font-weight: normal;
        opacity: 0.9;
    }

    .small-box .icon {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 4rem;
        opacity: 0.2;
        /* Bikin ikon lebih stylish */
    }

    .small-box-footer {
        display: block;
        background: rgba(255, 255, 255, 0.2);
        text-align: center;
        color: #fff;
        padding: 10px;
        font-weight: bold;
        border-radius: 0 0 12px 12px;
        transition: background 0.3s ease !important;
    }

    .small-box-footer:hover {
        background: rgba(255, 255, 255, 0.4) !important;
    }

    /* Variasi warna */
    .box-blue {
        background: linear-gradient(135deg, #007bff,rgb(32, 198, 253)) !important;
    }

    .box-green {
        background: linear-gradient(135deg, #28a745,rgb(91, 212, 168)) !important;
    }

    .box-orange {
        background: linear-gradient(135deg, #fd7e14,rgb(252, 229, 101)) !important;
    }

    .box-red {
        background: linear-gradient(135deg, #dc3545,rgb(255, 92, 108)) !important;
    }                                                           
    </style>

</head>
<body class="hold-transition">
    <div class="wrapper"> 


