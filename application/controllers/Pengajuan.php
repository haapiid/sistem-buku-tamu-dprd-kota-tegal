<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Tamu_model'); // Load model
    }
    
    //dashboard ADMIN
    public function index() {
        
        // $data['data_kunjungan'] = $this->db->get('data_kunjungan')->result();
        $data['pengajuan'] = $this->Tamu_model->get_data_kunjungan(); 

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/pengajuan', $data);
        $this->load->view('layout_admin/footer');
    }

    //dashbiard Kepala
    public function pengajuan() {
        
        // $data['data_kunjungan'] = $this->db->get('data_kunjungan')->result();
        $data['pengajuan'] = $this->Tamu_model->get_data_kunjungan(); 

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar_kepala');
        $this->load->view('layout_admin/topbar');
        $this->load->view('kepala_admin/pengajuan', $data);
        $this->load->view('layout_admin/footer');
    }

    // untuk form add pengajuan kunjungan tamu
    public function add()
    {
        if ($this->input->post()) {
            $this->load->library('form_validation');

            $this->form_validation->set_rules('jabatan', 'Jabatan', 'required|trim');
            $this->form_validation->set_rules('jml_tamu', 'Jumlah Tamu', 'required|integer');
            $this->form_validation->set_rules('tgl_kunjungan', 'Tanggal Kunjungan', 'required');
            $this->form_validation->set_rules('tujuan', 'Tujuan', 'required|trim');
            $this->form_validation->set_rules('jam', 'Jam', 'required');
            $this->form_validation->set_rules('topik', 'Topik', 'required|trim');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('pesan', validation_errors());
                redirect('tamu/pengajuan_kunjungan');
            }

            $config['upload_path'] = './assets/surat/';
            $config['allowed_types'] = 'pdf';
            $config['max_size'] = 10000;
            $config['file_name'] = time() . '_' . $_FILES['surat_file']['name'];

            $this->load->library('upload', $config);

            $data = array(
                'id_tamu' => $this->session->userdata('id_tamu'),
                'jabatan' => trim($this->input->post('jabatan')),
                'jml_tamu' => $this->input->post('jml_tamu'),
                'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
                'tujuan' => trim($this->input->post('tujuan')),
                'jam' => $this->input->post('jam'),
                'topik' => trim($this->input->post('topik')),
            );

            if (!empty($_FILES['surat_file']['name'])) {
                if ($this->upload->do_upload('surat_file')) {
                    $upload_data = $this->upload->data();
                    $data['surat_file'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('pesan', $this->upload->display_errors());
                    redirect('tamu/pengajuan_kunjungan');
                    return;
                }
            }

            $this->db->insert('data_kunjungan', $data);

            // Redirect ke halaman status.php dengan membawa ID tamu
            redirect('tamu/status/' . $this->session->userdata('id_tamu'));
        }
    }

    //dashboard ADMIN
    public function edit($id) {
        // Ambil data dari dua tabel berbeda
        $data['title'] = 'Form Tanggapan Pengajuan';
        $data['pengajuan'] = $this->Tamu_model->get_pengajuan_by_id($id);
        
        
        if ($data['pengajuan']) {
            $data['tamu'] = $this->Tamu_model->getById($data['pengajuan']['id_tamu']);
        } else {
            $data['tamu'] = null;
        }

        // Load view edit_pengajuan.php
        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/edit_pengajuan', $data);
        $this->load->view('layout_admin/footer');
    }

    //dashboard KEPALA ADMIN
    public function editin($id) {
    $data['title'] = 'Form Tanggapan Pengajuan';
    $data['pengajuan'] = $this->Tamu_model->get_pengajuan($id);
    
    
    if ($data['pengajuan']) {
        $data['tamu'] = $this->Tamu_model->getById($data['pengajuan']['id_tamu']);
    } else {
        $data['tamu'] = null;
    }

    $this->load->view('layout_admin/header', $data);
    $this->load->view('layout_admin/sidebar_kepala');
    $this->load->view('layout_admin/topbar');
    $this->load->view('kepala_admin/edit_pengajuan', $data);
    $this->load->view('layout_admin/footer');
}


public function edit_aksi($id) {
    // Gunakan $id dari parameter URL, bukan dari form
    $data_lama = $this->Tamu_model->get_pengajuan($id);

    if (!$data_lama) {
        redirect('pengajuan'); // Hindari error jika data tidak ditemukan
    }

    $data_pengajuan = [
        'tgl_kunjungan' => $this->input->post('tgl_kunjungan'),
        'tujuan' => $this->input->post('tujuan'),
        'jam' => $this->input->post('jam'),
        'topik' => $this->input->post('topik'),
        'status' => $this->input->post('status'),
        'tanggapan' => $this->input->post('tanggapan')
    ];

    // Cek apakah ada file baru yang diunggah
    if (!empty($_FILES['surat_file']['name'])) {
        if ($this->upload->do_upload('surat_file')) {
            $upload_data = $this->upload->data();
            $data_pengajuan['surat_file'] = $upload_data['file_name'];
        }
    } else {
        // Gunakan file lama jika tidak ada yang baru
        $data_pengajuan['surat_file'] = $data_lama['surat_file'];
    }

    // Perbarui data pengajuan
    $this->Tamu_model->update_pengajuan($id, $data_pengajuan);

    // Perbarui data tamu
    $id_tamu = $this->input->post('id_tamu');
    if ($id_tamu) {
        $data_tamu = [
            'nama' => $this->input->post('nama'),
            'instansi' => $this->input->post('instansi')
        ];
        $this->Tamu_model->update_tamu($id_tamu, $data_tamu);
    }

    // Redirect ke halaman daftar pengajuan
    redirect('pengajuan');
}

    

    public function delete($id)
	{
		$where = array('id' => $id);

		$this->db->delete('data_kunjungan', $where);
		$this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-times"></i> Delete!</h4>
                Data berhasil dihapus!.
              </div>');
		redirect('pengajuan');
	}

}
