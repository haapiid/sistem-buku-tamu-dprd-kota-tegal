<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        /* Background Gradient */
        .gradient-custom {
            background: linear-gradient(to right, #141e30, #243b55);
        }

        /* Card Customization */
        .card {
            border-radius: 1rem;
        }

        /* Input Label Behavior */
        .form-floating label {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-floating input::placeholder {
            color: transparent;
        }

        .form-floating input:focus+label,
        .form-floating input:not(:placeholder-shown)+label {
            transform: translateY(-30px);
            font-size: 14px;
            color: white;
        }

        .form-control:focus {
            background-color: transparent;
            border-color: yellow;
            box-shadow: none;
        }

        /* Button Customization */
        .btn-gold {
            background-color: yellow;
            color: black;
            font-weight: bold;
        }

        .btn-gold:hover {
            background-color: gold;
        }

        /* Password Toggle */
        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255, 255, 255, 0.6);
        }

        .toggle-password:hover {
            color: white;
        }
    </style>
</head>

<body>

    <section class="vh-100 gradient-custom d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-dark text-white">
                        <div class="card-body p-5 text-center">

                            <h2 class="fw-bold mb-4 text-uppercase">Login</h2>
                            <hr>
                            <p class="text-white-50">Masukkan username dan password Anda!</p>
                            <hr>

                            <!-- Form Login -->
                            <form action="<?php echo base_url('auth/process_login_tamu'); ?>" method="post">
                                <div class="form-floating mb-4">
                                    <input type="text" class="form-control text-white bg-dark" id="username" name="username" placeholder="Username" required>
                                    <label for="username">Username</label>
                                </div>

                                <div class="form-floating mb-4 position-relative">
                                    <input type="password" class="form-control text-white bg-dark" id="password" name="password" placeholder="Password" required>
                                    <label for="password">Password</label>
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" onclick="togglePassword()" style="cursor: pointer;">
                                        <i id="toggleIcon" class="fa fa-eye text-white"></i>
                                    </span>
                                </div>
                                <!-- 
                
                            Forgot Password 
                            <p class="small">
                                <a class="text-white-50" href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Lupa password?</a>
                            </p> -->

                                <a href="<?= base_url('home'); ?>" class="btn btn-outline-light btn-lg px-5 me-3">Back</a>
                                <button type="submit" class="btn btn-gold btn-lg px-5">Login</button>
                            </form>

                            <div class="mt-4">
                                <p class="mb-0">Belum punya akun?
                                    <a href="register" class="text-warning fw-bold">Daftar</a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Password Toggle Script -->
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var toggleIcon = document.getElementById("toggleIcon");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }
    </script>


    <!-- Forgot Password Modal -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header">
                    <h5 class="modal-title" id="forgotPasswordLabel">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Masukkan email Anda untuk menerima tautan reset password.</p>
                    <form action="<?= base_url('auth/send_reset_link'); ?>" method="post">
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control text-white bg-dark" id="email" name="email" placeholder="Email" required>
                            <label for="email">Email</label>
                        </div>
                        <button type="submit" class="btn btn-gold">Kirim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>