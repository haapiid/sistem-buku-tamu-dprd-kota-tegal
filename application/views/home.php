    <!-- Hero Section -->
    <section class="hero-section">
    <!-- Overlay Hitam Transparan -->
    <div class="hero-overlay"></div>

    <!-- Konten -->
    <div class="hero-content">
        <h1>Selamat Datang di DPRD Kota Tegal</h1>
        <h5>Ini adalah laman resmi <b>Buku Tamu Digital (DIGTAMU)</b> DPRD Kota Tegal</h5>
        <br>
        <div>
            <a href="<?= base_url('auth/register'); ?>" class="btn btn-warning btn-lg px-4 me-3">Daftar</a>
            <a href="<?= base_url('auth/login'); ?>" class="btn btn-outline-light btn-lg px-4">Login</a>
        </div>
    </div>

    </section>

    <!-- <section id="profile" class="section bg-lightgray">
        <div class="container">
            <h2 class="text-center">Profile DPRD</h2>
            <p class="text-center"><?= $profile; ?></p>
        </div>
    </section>

    <section id="struktur" class="section">
        <div class="container">
            <h2 class="text-center">Struktur Organisasi</h2>
            <p class="text-center"><?= $struktur; ?></p>
        </div>
    </section>

    <section id="visi" class="section bg-lightgray">
        <div class="container">
            <h2 class="text-center">Visi & Misi</h2>
            <p class="text-center"><strong>Visi:</strong> <?= $visi; ?></p>
            <p class="text-center"><strong>Misi:</strong> <?= $misi; ?></p>
        </div>
    </section> -->

    <section class="page-section" id="prosedur">
    <div class="container">
        <div class="text-center"><br><br>
            <h2 class="section-heading">Alur Kunjungan Tamu DPRD</h2>
            <hr><br>
        </div>
        <div class="row text-center d-flex justify-content-center align-items-center flex-wrap">
            <!-- Langkah 1: Daftar & Isi Form -->
            <div class="col-md-3"><br>
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-default"></i>
                    <i class="fas fa-user-plus fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Daftar & Isi Form</h4>
                <p class="text-muted">Buat akun dan lengkapi data kunjungan.</p><br>
            </div>

            <!-- Panah -->
            <div class="col-md-1 d-none d-md-block arrow-container">
                <i class="fas fa-arrow-right fa-3x text-muted animated-arrow"></i>
            </div>
            <div class="col-12 d-md-none arrow-container">
                <i class="fas fa-arrow-down fa-3x text-muted animated-arrow"></i>
            </div><br>

            <!-- Langkah 2: Verifikasi -->
            <div class="col-md-3"><br>
                <span class="fa-stack fa-4x ">
                    <i class="fas fa-circle fa-stack-2x text-default"></i>
                    <i class="fas fa-user-check fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Verifikasi</h4>
                <p class="text-muted">Pihak DPRD akan mengecek permohonan Anda.</p><br>
            </div>

            <!-- Panah -->
            <div class="col-md-1 d-none d-md-block arrow-container">
                <i class="fas fa-arrow-right fa-3x text-muted animated-arrow"></i>
            </div>
            <div class="col-12 d-md-none arrow-container">
                <i class="fas fa-arrow-down fa-3x text-muted animated-arrow"></i>
            </div><br>

            <!-- Langkah 3: Datang & Selesai -->
            <div class="col-md-3"><br>
                <span class="fa-stack fa-4x">
                    <i class="fas fa-circle fa-stack-2x text-default"></i>
                    <i class="fas fa-building fa-stack-1x fa-inverse"></i>
                </span>
                <h4 class="my-3">Datang & Selesai</h4>
                <p class="text-muted">Kunjungi DPRD dan isi kesan pesan.</p><br>
            </div>
        </div>
    </div>
</section>



    <section id="kontak" class="section bg-darkgray">
        <div class="container">
            <h2>Kontak</h2><hr>

            <?php foreach($kontak as $k) : ?>
            <p>Alamat   : <?php echo $k->alamat; ?></p>
            <p>Telepon  : <?php echo $k->no_telp; ?></p>
            <p>Email    : <?php echo $k->email; ?></p>
        </div>
        <?php endforeach; ?>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

