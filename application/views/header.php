<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="http://localhost/buku_tamu_dprd2/assets/logo.png">
    <title>DIGTAMU - DPRD Kota Tegal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>


        .animated-arrow {
            animation: bounce 1.5s infinite;
            margin-top: -20px; /* Sesuaikan nilai ini untuk menaikkan panah */
        }

        @media (min-width: 768px) {
            .arrow-container {
                margin-top: -15px; /* Sesuaikan posisi panah agar sejajar */
            }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }


            /* Mengubah warna latar belakang dropdown saat hover & aktif */
        .dropdown-menu {
            background-color: #343a40; /* Warna dark */
            border: none;
        }

        .dropdown-item {
            color: white; /* Warna teks */
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: #495057; /* Warna dark lebih terang saat hover */
            color: white;
        }

        /* Menghilangkan efek biru saat klik */
        .dropdown-item:active {
            background-color: #495057 !important; /* Warna tetap dark */
            color: white !important;
        }
        /* .navbar {
            margin: 4px;
        } */

        .hero-section {
            height: 100vh;
            background: url('assets/dprd.png') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            padding: 20px;
        }
        .section {
            padding: 60px 0;
        }
        .bg-lightgray { background-color: #f8f9fa; }
        .bg-darkgray { background-color: #343a40; color: white; }
        footer {
            background-color:rgb(9, 10, 12);
            color: white;
            text-align: center;
            padding: 20px 0;
        }

        .footer-content {
            max-width: 1000px; /* Lebar maksimum konten */
            margin: auto; /* Pusatkan konten */
        }

        h1 {
            font-size: 300%;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: #ffffff; /* Sesuaikan warna */
            z-index: 1000; /* Pastikan navbar ada di atas elemen lain */
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Tambahkan bayangan jika perlu */
        }

    </style>
    </head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container d-flex justify-content-between">
        <!-- Brand -->
        <img src="http://localhost/buku_tamu_dprd2/assets/logo.png" 
     alt="Logo" 
     class="brand-image img-circle elevation-3" 
     style="width: 40px; height: 40px; opacity: .8; ">

        <div class="navbar-brand" style="padding-left: 15px;">  DPRD Kota Tegal</div>

        <!-- Toggler Button (for mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Items -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item mx-4">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <!-- <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle mx-4" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Profile
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#profile">Tentang DPRD</a></li>
                        <li><a class="dropdown-item" href="#visi">Visi & Misi</a></li>
                        <li><a class="dropdown-item" href="#struktur">Struktural</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown ">
                    <a class="nav-link dropdown-toggle mx-4" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Galeri
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#kegiatan">Kegiatan</a></li>
                        <li><a class="dropdown-item" href="#agenda">Agenda</a></li>
                    </ul>
                </li> -->
                <li class="nav-item mx-4">
                    <a class="nav-link" href="#prosedur">Prosedur</a>
                </li>
                <li class="nav-item mx-4">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
                <!-- <li class="nav-item mx-4">
                    <a class="btn btn-warning ms-2" href="<?= base_url('auth/register'); ?>">Daftar</a> 
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-light" href="<?= base_url('auth/login'); ?>">Login</a>
                </li> -->
            </ul>
        </div>
    </div>
</nav>