<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tamu extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Dashboard_model'); // Load the Dashboard_model
        $this->load->model('Tamu_model');
        if (!$this->session->userdata('id_tamu')) {
            redirect('auth/login');
        }
        
    }

    public function dashboard() {

        $data['id_tamu'] = $this->session->userdata('id_tamu'); // Ambil id_tamu

        $jml_status= $this->Tamu_model->get_jml_status();
        $jml_riwayat= $this->Tamu_model->get_jml_riwayat();
        $jml_kesan = $this->Tamu_model->get_jml_kesan();

        $this->session->set_userdata('jml_status', $jml_status);
        $this->session->set_userdata('jml_riwayat', $jml_riwayat);
        $this->session->set_userdata('jml_kesan', $jml_kesan);

        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('tamu/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function pengajuan_kunjungan() {
        // Pastikan user sudah login
        if (!$this->session->userdata('id_tamu')) {
            redirect('auth/login'); // Redirect ke halaman login jika belum login
        }
    
        $id_tamu = $this->session->userdata('id_tamu');  // Ambil id_tamu dari session
        $data['title'] = 'Form Pengajuan Kunjungan';
        $data['nama'] = $this->session->userdata('nama'); 
        $data['instansi'] = $this->session->userdata('instansi'); 
        $data['id_tamu'] = $id_tamu;
    
        // Pastikan data tamu ditemukan
        $data['tamu'] = $this->Tamu_model->getById($id_tamu) ?? [];
    
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('tamu/pengajuan_kunjungan', $data);
        $this->load->view('layout/footer');
    }

        // Fungsi untuk menampilkan status kunjungan berdasarkan id_tamu
        public function status($id_tamu) {
            $data['title'] = 'Status Kunjungan';
            
            // Ambil data kunjungan berdasarkan id_tamu
            $data['kunjungan'] = $this->Tamu_model->get_kunjungan_by_id_tamu($id_tamu);
    
            // Cek apakah data ditemukan
            if (empty($data['kunjungan'])) {
                $data['message'] = 'Data kunjungan tidak ditemukan untuk ID: ' . $id_tamu;
            }
    
            // Load view
            $this->load->view('layout/header', $data);
            $this->load->view('layout/sidebar', $data);
            $this->load->view('layout/topbar');
            $this->load->view('tamu/status', $data);
            $this->load->view('layout/footer');
        }

    public function confirm_tamu($id) {
        if (!isset($id) || empty($id)) {
            echo json_encode(['status' => 'error', 'message' => 'ID kunjungan tidak ditemukan.']);
            return;
        }
    
        $data = array('status' => 'done'); // Ubah status ke 'done'
        $update_result = $this->Tamu_model->update_status($id, $data);
    
        if ($update_result) {
            echo json_encode(['status' => 'success', 'message' => 'Status berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status.']);
        }
    }
        
        
    public function riwayat($id_tamu) {

        $data['title'] = 'Riwayat Kunjungan';
            
            // Ambil data kunjungan berdasarkan id_tamu
            $data['kunjungan'] = $this->Tamu_model->get_kunjungan_by_id_tamu($id_tamu);
    
            // Cek apakah data ditemukan
            if (empty($data['kunjungan'])) {
                $data['message'] = 'Data kunjungan tidak ditemukan untuk ID: ' . $id_tamu;
            }

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar', $data);
        $this->load->view('layout/topbar');
        $this->load->view('tamu/riwayat', $data);
        $this->load->view('layout/footer');
    }

    public function kesan($id_tamu = null)
    {
        $data['title'] = 'Kesan dan Pesan Tamu';
        
        $id_tamu = $this->session->userdata('id_tamu');
        $data['kesan'] = $this->Tamu_model->get_kesan_by_tamu($id_tamu);
        $data['kunj'] = $this->Tamu_model->get_pengajuan_by_id($id_tamu);
    
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('tamu/kesan', $data);
        $this->load->view('layout/footer');
    }
    
    public function addkesan(){
        $this->load->library('form_validation');
    
        $this->form_validation->set_rules('kesan', 'Kesan', 'required|trim');
        $this->form_validation->set_rules('pesan', 'Pesan', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            echo validation_errors(); // Tambahkan ini untuk cek error validasi
            exit();
        }
        
    
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('tamu/kesan/' . $this->session->userdata('id_tamu'));
        } else {
            $config['upload_path'] = './assets/hasil_kunjungan/';
            $config['allowed_types'] = 'pdf';
            $config['max_size'] = 10000;
            $config['file_name'] = time() . '_' . $_FILES['hasil']['name'];
    
            $this->load->library('upload', $config);
    
            $data = [
                'id_tamu' => $this->session->userdata('id_tamu'),
                'kesan' => trim($this->input->post('kesan')),
                'pesan' => trim($this->input->post('pesan')),
                'hasil' => null
            ];
    
            if (!empty($_FILES['hasil']['name'])) {
                if ($this->upload->do_upload('hasil')) {
                    $upload_data = $this->upload->data();
                    $data['hasil'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('tamu/kesan/' . $this->session->userdata('id_tamu'));
                    return;
                }
            }
    
            $this->db->insert('kesan', $data);
    
            // Redirect ke halaman kesan
            redirect('tamu/kesan/' . $this->session->userdata('id_tamu'));

            var_dump($this->session->userdata('id_tamu'));
            exit();

        }
    }
    
}
