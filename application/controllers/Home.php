<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index() {
        $this->load->model('Agenda_model');
        $data['agenda'] = $this->Agenda_model->get_all_agenda();
        $data['kontak'] = $this->db->get('kontak')->result();
        $this->load->view('header');
        $this->load->view('home', $data);
        $this->load->view('footer');
    }

    public function prosedur() {

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/prosedur');
        $this->load->view('layout_admin/footer');
        
    }

}
