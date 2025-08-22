<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Tamu_model');
        $this->load->model('Dashboard_model');
        $this->load->library('session');

        // Perbaikan: periksa apakah sesi 'id' sudah diset, bukan 'users_id'
        if (!$this->session->userdata('id')) {
            redirect('admin');
        }

    //     // Debugging session
    // print_r($this->session->userdata());
    // exit();

    // if (!$this->session->userdata('id')) {  // Sesuaikan dengan key session yang di-set
    //     redirect('admin');
    // }
    }

    public function admin() {
        $jumlah_tamu = $this->Tamu_model->get_jumlah_tamu();
        $jumlah_pengajuan = $this->Tamu_model->get_jumlah_pengajuan();
        $jumlah_butam = $this->Tamu_model->get_jumlah_butam();
        $jumlah_kesan = $this->Tamu_model->get_jumlah_kesan();

        // Menyimpan jumlah tamu ke dalam session
        $this->session->set_userdata('jumlah_tamu', $jumlah_tamu);
        $this->session->set_userdata('jumlah_pengajuan', $jumlah_pengajuan);
        $this->session->set_userdata('jumlah_butam', $jumlah_butam);
        $this->session->set_userdata('jumlah_kesan', $jumlah_kesan);
      
        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/dashboard');
        $this->load->view('layout_admin/footer');
        
    }

    public function kepala_admin() {
        $jumlah_tamu = $this->Tamu_model->get_jumlah_tamu();
        $jumlah_pengajuan = $this->Tamu_model->get_jumlah_pengajuan();
        $jumlah_butam = $this->Tamu_model->get_jumlah_butam();
        $jumlah_kesan = $this->Tamu_model->get_jumlah_kesan();

        // Menyimpan jumlah tamu ke dalam session
        $this->session->set_userdata('jumlah_tamu', $jumlah_tamu);
        $this->session->set_userdata('jumlah_pengajuan', $jumlah_pengajuan);
        $this->session->set_userdata('jumlah_butam', $jumlah_butam);
        $this->session->set_userdata('jumlah_kesan', $jumlah_kesan);

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar_kepala');
        $this->load->view('layout_admin/topbar');
        $this->load->view('kepala_admin/dashboard');
        $this->load->view('layout_admin/footer');
    }

    // public function tamu() {
    //     $this->load->view('tamu/dashboard');
    //     // echo "Berhasil login sebagai " . $users['role'];
    //     // exit();
    // }


}
