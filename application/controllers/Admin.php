<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Tamu_model');
        $this->load->model('User_model');
        $this->load->library('session');
        
    }

    public function index() {
        $this->load->view('login_admin');
    }

    public function process_login_admin() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
    
        // Ambil data user berdasarkan username
        $user = $this->User_model->login($username);
    
        if ($user) {
            // Jika password masih pakai MD5, pakai ini:
            if ($user['password'] === md5($password)) {
                // Simpan data user ke session
                $this->session->set_userdata([
                    'admin_logged_in' => true,
                    'id' => $user['users_id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ]);
    
                // Redirect berdasarkan role
                if ($user['role'] == 'admin') {
                    redirect('dashboard/admin');
                    exit();
                } elseif ($user['role'] == 'kepala_admin') {
                    redirect('dashboard/kepala_admin');
                    exit();
                }
            } else {
                // Jika password salah
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('admin');
                exit();
            }
        } else {
            // Jika user tidak ditemukan
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('admin');
            exit();
        }
    }

    public function buku_tamu() {
        $data['pengajuan'] = $this->Tamu_model->get_data_kunjungan(); 

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/buku_tamu', $data);
        $this->load->view('layout_admin/footer');
        
    }

    //sidebar kepala admin
    public function butam() {
        $data['pengajuan'] = $this->Tamu_model->get_data_kunjungan(); 

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar_kepala');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/buku_tamu', $data);
        $this->load->view('layout_admin/footer');
        
    }

    public function data_user() {
        $data['tamu'] = $this->Tamu_model->get_all_tamu();

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/data_user', $data);
        $this->load->view('layout_admin/footer');
        
    }

    public function kesan($id_kesan = null) {
        $data['kesan'] = $this->Tamu_model->get_all_kesan();
        $data['kunj'] = $this->Tamu_model->get_byid_pengajuan($id_tamu);
        $data['title'] = 'Kesan dan Pesan Tamu';

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/kesan', $data);
        $this->load->view('layout_admin/footer');
        
    }

    public function kesan_psn($id_tamu = null) {
        $data['kesan'] = $this->Tamu_model->get_all_kesan();
        $data['kunj'] = $this->Tamu_model->get_pengajuan_by_id($id_tamu);
        $data['title'] = 'Kesan dan Pesan Tamu';

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar_kepala');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/kesan', $data);
        $this->load->view('layout_admin/footer');
        
    }
        
    public function delete($id) {
        $this->Tamu_model->delete($id);
        $this->session->set_flashdata('pesan', 'User berhasil dihapus.');
        redirect('admin/data_tamu');
    }

    public function logout() {
        $this->session->unset_userdata(['users_id', 'username', 'role']);
        $this->session->sess_destroy();
        redirect('admin');
    }
}


    
            //     // Debugging
            // print_r($this->session->userdata());
            // exit(); // Hentikan eksekusi untuk melihat hasil
            // redirect('dashboard/admin');

        //         // Redirect berdasarkan role
        //         if ($user['role'] == 'admin') {
        //             redirect('dashboard/admin');
        //         } elseif ($user['role'] == 'kepala_admin') {
        //             redirect('dashboard/kepala_admin');
        //         }
        //     } else {
        //         $this->session->set_flashdata('error', 'Password salah!');
        //         redirect('admin');
        //     }
        // } else {
        //     $this->session->set_flashdata('error', 'Username tidak ditemukan!');
        //     redirect('admin');
