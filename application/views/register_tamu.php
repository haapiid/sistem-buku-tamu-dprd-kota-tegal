<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            background-color: #1c1c1c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(255, 255, 255, 0.1);
            width: 400px;
            text-align: ;
            
        }
        .form-container h2 {
            font-weight: bold;
            
        }
        .form-control {
            background-color: transparent;
            border: 1px solid white;
            color: white;
        }
        .form-control:focus {
            background-color: transparent;
            border-color: yellow;
            box-shadow: none;
        }
        .btn-register {
            background-color: yellow;
            color: black;
            font-weight: bold;
            width: 100%;
        }
        .btn-register:hover {
            background-color: gold;
        }
        .social-icons i {
            font-size: 20px;
            margin: 0 10px;
            cursor: pointer;
        }
        .social-icons i:hover {
            color: gold;
        }

        .form-floating label {
          color: rgba(255, 255, 255, 0.6); /* Warna label lebih jelas */
        }

        .form-floating input::placeholder {
          color: transparent; /* Sembunyikan placeholder agar tidak mengganggu */
        }

        .form-floating input:focus + label,
        .form-floating input:not(:placeholder-shown) + label {
          transform: translateY(-30px); /* Naik ke atas saat diketik */
          font-size: 14px;
          color: white;
        }

        .btn-gold {
            background-color: yellow;
            color: black;
            font-weight: bold;
            
        }
        .btn-gold:hover {
            background-color: gold;
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="text-center">
        <h2>DAFTAR</h2><hr>
    <p class="text-white-50">Silakan isi data Anda untuk mendaftar!</p><hr>
    </div>
            
    <form action="<?= base_url('auth/process_register_tamu'); ?>" method="post" id="registerForm">

        <label for="nama" class="text-white">Nama Lengkap</label>
        <input type="text" class="form-control text-white bg-dark mb-3" id="nama" name="nama" placeholder="Nama Lengkap" required>

        <label for="email" class="text-white">Email</label>
        <input type="email" class="form-control text-white bg-dark mb-3" id="email" name="email" placeholder="Email" required>
        
        <label for="username" class="text-white">Username</label>
        <input type="username" class="form-control text-white bg-dark mb-3" id="username" name="username" placeholder="Username" required>

        <label for="password" class="text-white">Password</label>
        <input type="password" class="form-control text-white bg-dark mb-3" id="password" name="password" placeholder="Password" required>

        <label for="confirmPassword" class="text-white">Konfirmasi Password</label>
        <input type="password" class="form-control text-white bg-dark mb-3" id="confirmPassword" placeholder="Konfirmasi Password" required>

        <label for="instansi" class="text-white">Instansi</label>
        <input type="text" class="form-control text-white bg-dark mb-3" id="instansi" name="instansi" placeholder="Instansi" required>

        <label for="no_telp" class="text-white">No. Telepon</label>
        <input type="number" class="form-control text-white bg-dark mb-3" id="no_telp" name="no_telp" placeholder="No. Telepon" required>

        <a href="<?= base_url('auth/login'); ?>" class="btn btn-outline-light btn-lg px-5 me-4">Back</a>
        <button type="submit" class="btn btn-gold btn-lg px-5">Daftar</button>
    </form>

    <div class="text-center mt-3">
        <p>Sudah punya akun? <a href="login" class="text-warning">Login</a></p>
    </div>

    <!-- <div class="text-center social-icons">
        <i class="fab fa-facebook-f"></i>
        <i class="fab fa-twitter"></i>
        <i class="fab fa-google"></i>
    </div> -->
</div>

<script>
    document.getElementById("registerForm").addEventListener("submit", function(event) {
        event.preventDefault();
        let password = document.getElementById("password").value;
        let confirmPassword = document.getElementById("confirmPassword").value;

        if (password !== confirmPassword) {
            alert("Password dan Konfirmasi Password harus sama!");
        } else {
            alert("Registrasi berhasil!");
            this.submit();
        }
    });
</script>

</body>
</html>
