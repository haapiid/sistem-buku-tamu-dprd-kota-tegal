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
        .gradient-custom {
            background: linear-gradient(to right, #141e30, #243b55);
        }

        .card {
            border-radius: 1rem;
        }

        .form-floating label {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background-color: transparent;
            border-color: yellow;
            box-shadow: none;
        }

        .btn-gold {
            background-color: yellow;
            color: black;
            font-weight: bold;
        }

        .btn-gold:hover {
            background-color: gold;
        }

        .toggle-password {
            cursor: pointer;
        }

        .hidden {
            display: none;
        }

        .bookmark-container {
            display: flex;
            gap: 10px;
            position: absolute;
            left: 10px;
            top: 20px;
            z-index: 10;
        }

        .bookmark {
            position: relative;
            padding: 10px 20px;
            font-weight: bold;
            background-color: transparent;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .bookmark.selected {
            background-color: yellow;
            color: black;
        }

        .bookmark:not(.selected):hover {
            background-color: #2c3e50;
        }

        .password-icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            cursor: pointer;
            color: white;
        }

        .password-icon:hover {
            color: yellow;
        }
    </style>
</head>

<body>

    <section class="vh-100 gradient-custom d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card bg-dark text-white position-relative">

                        <!-- Bookmark Header -->
                        <div class="bookmark-container">
                            <div class="bookmark selected" id="adminBookmark" onclick="showForm('admin')">Admin</div>
                            <div class="bookmark" id="tamuBookmark" onclick="showForm('tamu')">Tamu</div>
                        </div>

                        <div class="card-body p-5 text-center">

                            <!-- Form Login Admin -->
                            <div id="formAdmin">
                                <h2 class="fw-bold mb-4 text-uppercase mt-5">Login Admin</h2>
                                <hr>
                                <form action="<?php echo base_url('admin/process_login_admin'); ?>" method="post">
                                    <div class="form-floating mb-4">
                                        <input type="text" class="form-control text-white bg-dark" name="username" placeholder="Username" required>
                                        <label>Username</label>
                                    </div>

                                    <div class="form-floating mb-4 position-relative">
                                        <input type="password" class="form-control text-white bg-dark password-field" name="password" placeholder="Password" required>
                                        <label for="password">Password</label>
                                        <i class="fa fa-eye password-icon" onclick="togglePasswordVisibility('password')"></i>
                                    </div>

                                    <a href="<?= base_url('home'); ?>" class="btn btn-outline-light btn-lg px-5 me-3">Back</a>
                                    <button type="submit" class="btn btn-gold btn-lg px-5">Login</button>
                                </form>
                            </div>

                            <!-- Form Login Tamu -->
                            <div id="formTamu" class="hidden">
                                <h2 class="fw-bold mb-4 text-uppercase mt-5">Login Tamu</h2>
                                <hr>
                                <form action="<?php echo base_url('auth/process_login_tamu'); ?>" method="post">
                                    <div class="form-floating mb-4">
                                        <input type="text" class="form-control text-white bg-dark" name="username" placeholder="Username" required>
                                        <label>Username</label>
                                    </div>

                                    <div class="form-floating mb-4 position-relative">
                                        <input type="password" class="form-control text-white bg-dark password-field" name="password" placeholder="Password" required>
                                        <label for="password">Password</label>
                                        <i class="fa fa-eye password-icon" onclick="togglePasswordVisibility('passwordTamu')"></i>
                                    </div>

                                    <a href="<?= base_url('home'); ?>" class="btn btn-outline-light btn-lg px-5 me-3">Back</a>
                                    <button type="submit" class="btn btn-gold btn-lg px-5">Login</button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function showForm(role) {
            document.getElementById('formAdmin').classList.add('hidden');
            document.getElementById('formTamu').classList.add('hidden');

            // Remove 'selected' class from all bookmarks
            document.getElementById('adminBookmark').classList.remove('selected');
            document.getElementById('tamuBookmark').classList.remove('selected');

            // Show the selected form and update the bookmark state
            if (role === 'admin') {
                document.getElementById('formAdmin').classList.remove('hidden');
                document.getElementById('adminBookmark').classList.add('selected');
            } else {
                document.getElementById('formTamu').classList.remove('hidden');
                document.getElementById('tamuBookmark').classList.add('selected');
            }
        }

        function togglePasswordVisibility(passwordFieldId) {
            const passwordField = document.querySelector(`#${passwordFieldId}`);
            const passwordIcon = passwordField.nextElementSibling;

            // Toggle password visibility
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>