<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function index() {
        $this->load->model('Agenda_model');
        $data['agenda'] = $this->Agenda_model->get_all_agenda();
        $this->load->view('home', $data);
    }
    
    public function lap_data_user() {

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/lap_data_user');
        $this->load->view('layout_admin/footer');
        
    }
    
    public function lap_buku_tamu() {

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/lap_buku_tamu');
        $this->load->view('layout_admin/footer');
        
    }
    
    public function lap_kesan() {

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/lap_kesan');
        $this->load->view('layout_admin/footer');
        
    }
    

}
