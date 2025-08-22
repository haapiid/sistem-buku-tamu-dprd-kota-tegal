<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Tamu_model');
        $this->load->library('session');
    }

    public function login()
    {
        // if ($this->session->userdata('logged_in')) {
        //     $this->redirect_by_role();
        // }

        $this->load->view('login_admin');
    }

    // public function process_login_tamu()
    // {
    // $username = $this->input->post('username', TRUE);
    // $password = $this->input->post('password', TRUE);

    // if (empty($username) || empty($password)) {
    //     $this->session->set_flashdata('error', 'Username dan password wajib diisi.');
    //     redirect('auth/login');
    // }

    // Cek di tabel users
    // $user = $this->User_model->login($username);
    // if ($user && password_verify($password, $user['password'])) {
    //     $session_data = [
    //         'logged_in' => TRUE,
    //         'user_id'   => $user['id'],
    //         'username'  => $user['username'],
    //         'role'      => $user['role']
    //     ];
    //     $this->session->set_userdata($session_data);
    //     $this->redirect_by_role();
    //     return;
    // }

    // Cek di tabel tamu
    //     $tamu = $this->Tamu_model->login($username, $password);
    //     if ($tamu) {
    //         $session_data = [
    //             'logged_in' => TRUE,
    //             'id_tamu'   => $tamu['id_tamu'],
    //             'username'  => $tamu['username'],
    //             'role'      => 'tamu'
    //         ];
    //         $this->session->set_userdata($session_data);
    //         redirect('tamu/dashboard');
    //         return;
    //     }

    //     $this->session->set_flashdata('error', 'Username atau password salah.');
    //     redirect('auth/login');
    // }

    // private function redirect_by_role()
    // {
    //     $role = $this->session->userdata('role');

    //     switch ($role) {
    //         case 'admin':
    //             redirect('admin/dashboard');
    //             break;
    //         case 'kepala':
    //             redirect('kepala/dashboard');
    //             break;
    //         case 'tamu':
    //             redirect('tamu/dashboard');
    //             break;
    //         default:
    //             redirect('auth/login');
    //     }
    // }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    // public function check_access($allowed_roles)
    // {
    //     $role = $this->session->userdata('role');

    //     if (!in_array($role, $allowed_roles)) {
    //         redirect('auth/login');
    //     }
    // }

    // // Registrasi tamu
    // public function register()
    // {
    //     $this->load->view('register_tamu');
    // }

    public function process_register_tamu()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'instansi' => $this->input->post('instansi'),
            'no_telp' => $this->input->post('no_telp'),
        ];

        if ($this->Tamu_model->register($data)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login!');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal!');
            redirect('auth/register_tamu');
        }
    }

    // // Login tamu
    // public function login()
    // {
    //     $this->load->view('login_tamu');
    // }

    // // public function reset_password($token = null) {
    // //     if ($token === null) {
    // //         // Jika token tidak ada di URL, tampilkan error atau redirect
    // //         $this->session->set_flashdata('error', 'Token reset password tidak valid.');
    // //         redirect('auth/login');  // Lebih baik kembali ke halaman lupa password
    // //     }


    // //     // Cek apakah token ada di database
    // //     $this->db->where('reset_token', $token);
    // //     $user = $this->db->get('tamu')->row();

    // //     if (!$user) {
    // //         // Jika token tidak valid atau sudah kedaluwarsa
    // //         $this->session->set_flashdata('error', 'Token reset password tidak ditemukan atau sudah kedaluwarsa.');
    // //         redirect('auth/reset_password');
    // //     }

    // //     // Jika token valid, tampilkan form reset password
    // //     $data['token'] = $token;
    // //     $this->load->view('reset_password', $data);
    // // }

    // // public function process_reset_password() {
    // //     $token = $this->input->post('token');
    // //     $password = $this->input->post('password');

    // //     // Cek apakah token valid
    // //     $this->db->where('reset_token', $token);
    // //     $this->db->where('token_expiry >', date('Y-m-d H:i:s'));  // Pastikan token belum kedaluwarsa
    // //     $user = $this->db->get('tamu')->row();

    // //     if (!$user) {
    // //         $this->session->set_flashdata('error', 'Token reset password tidak valid atau sudah kedaluwarsa.');
    // //         redirect('auth/reset_password');
    // //     }

    // //     // Update password baru di database
    // //     $data = [
    // //         'password' => password_hash($password, PASSWORD_BCRYPT),  // Enkripsi password
    // //         'reset_token' => null,  // Kosongkan token setelah reset
    // //         'token_expiry' => null  // Kosongkan expiry token
    // //     ];

    // //     $this->db->where('reset_token', $token);
    // //     $this->db->update('tamu', $data);

    // //     $this->session->set_flashdata('success', 'Password Anda telah berhasil diperbarui.');
    // //     redirect('auth/login');  // Redirect ke halaman login setelah password berhasil diubah
    // // }

    // // public function send_reset_link() {
    // //     $email = $this->input->post('email');

    // //     // Cek apakah email ada di database
    // //     $this->db->where('email', $email);
    // //     $user = $this->db->get('tamu')->row();

    // //     if ($user) {
    // //         // Jika email ditemukan, buatkan token reset
    // //         $token = bin2hex(random_bytes(50));  // Generate token acak
    // //         $expiry_time = date('Y-m-d H:i:s', strtotime('+1 hour'));  // Set waktu kedaluwarsa token

    // //         // Simpan token dan waktu kedaluwarsa ke database
    // //         $data = [
    // //             'reset_token' => $token,
    // //             'token_expiry' => $expiry_time
    // //         ];
    // //         $this->db->where('email', $email);
    // //         $this->db->update('tamu', $data);

    // //         // Buat link reset password
    // //         $reset_link = base_url("auth/reset_password/$token");

    // //         // Kirimkan email reset password
    // //         $this->_send_reset_email($email, $reset_link);

    // //         // Tampilkan notifikasi sukses
    // //         $this->session->set_flashdata('success', 'Link reset password telah dikirim ke email Anda.');
    // //         redirect('auth/reset_password');
    // //     } else {
    // //         // Jika email tidak ditemukan
    // //         $this->session->set_flashdata('error', 'Email tidak ditemukan.');
    // //         redirect('auth/reset_password');
    // //     }
    // // }

    // // public function _send_reset_email($email, $reset_link) {
    // //     $this->load->library('email');

    // //     // Set konfigurasi email (ganti dengan pengaturan email yang kamu gunakan)
    // //     $config['protocol'] = 'smtp';
    // //     $config['smtp_host'] = 'smtp.gmail.com';  // Ganti dengan SMTP yang kamu gunakan
    // //     $config['smtp_user'] = 'your-email@gmail.com';  // Ganti dengan email pengirim
    // //     $config['smtp_pass'] = 'your-email-password';  // Ganti dengan password email pengirim
    // //     $config['smtp_port'] = 587;
    // //     $config['mailtype'] = 'html';
    // //     $config['charset'] = 'utf-8';

    // //     // Inisialisasi email
    // //     $this->email->initialize($config);

    // //     // Set pengirim dan penerima email
    // //     $this->email->from('your-email@gmail.com', 'Your Site Name');
    // //     $this->email->to($email);

    // //     // Set subjek dan isi email
    // //     $this->email->subject('Reset Password Request');
    // //     $this->email->message("Klik link berikut untuk mereset password Anda: <a href='$reset_link'>$reset_link</a>");

    // //     // Kirim email dan periksa apakah berhasil
    // //     if ($this->email->send()) {
    // //         return true;
    // //     } else {
    // //         return false;
    // //     }
    // // }

    public function process_login_tamu()
    {
        // Tangkap input dari form
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        // Debug: Cetak username dan password
        log_message('debug', 'Username: ' . $username);
        log_message('debug', 'Password: ' . $password);

        // Validasi input kosong
        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Username dan password wajib diisi.');
            log_message('error', 'Login gagal: Username atau password kosong.');
            redirect('auth/login');
            return;
        }

        // Cari user berdasarkan username
        $user = $this->Tamu_model->login($username, $password);

        // Debug: Cek apakah user ditemukan
        if (!$user) {
            log_message('error', 'Login gagal: User tidak ditemukan atau password salah.');
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
            return;
        }

        // Debug: Output hasil $user dari model
        log_message('debug', 'User ditemukan: ' . print_r($user, true));

        // Verifikasi password menggunakan password_verify()
        if (!password_verify($password, $user['password'])) {
            log_message('error', 'Login gagal: Password tidak cocok.');
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
            return;
        }

        // Set session jika login berhasil
        $session_data = [
            'tamu_logged_in' => TRUE,
            'id_tamu' => $user['id_tamu'],
            'username' => $user['username'],
            'nama' => $user['nama']
        ];
        $this->session->set_userdata($session_data);

        // Debug: Cek session yang diset
        log_message('debug', 'Session data: ' . print_r($session_data, true));

        // Redirect ke halaman dashboard tamu setelah login berhasil
        redirect('tamu/dashboard');
    }

    // public function logout()
    // {
    //     // $this->session->unset_userdata('tamu_logged_in');
    //     $this->session->sess_destroy();
    //     redirect('auth/login');
    // }
}
