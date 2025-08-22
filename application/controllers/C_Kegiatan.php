<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_Kegiatan extends CI_Controller {

    public function index() {
        
        $data['kegiatan'] = $this->db->get('kegiatan')->result();

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/kegiatan', $data);
        $this->load->view('layout_admin/footer');
    }

    public function add()
	{
		if ($this->input->post()) {
			$config['upload_path'] = './assets/images/kegiatan/'; // Path untuk menyimpan gambar
			$config['allowed_types'] = 'jpg|jpeg|png|gif'; // Tipe file yang diizinkan
			$config['max_size'] = 5000; // Maksimal ukuran file dalam KB
		
			$this->load->library('upload', $config);
		
			$data = array(
				'judul' => $this->input->post('judul'),
				'deskripsi' => $this->input->post('deskripsi'),
				'tgl_kegiatan' => $this->input->post('tgl_kegiatan'),
			);
		
			// Upload foto
			if ($this->upload->do_upload('foto')) {
				$upload_data = $this->upload->data();
				$data['foto'] = $upload_data['file_name']; // Nama file gambar foto1
			} else {
				$this->session->set_flashdata('pesan', $this->upload->display_errors());
				redirect('c_kegiatan');
			}

			// Insert data ke database
			$this->db->insert('kegiatan', $data);
			$this->session->set_flashdata('pesan', 'Kegiatan berhasil ditambahkan.');
			redirect('c_kegiatan');
		}
	}

    public function edit($id)
	{
		$where = array('id' => $id);

		$data['title'] = 'Form Edit Kegiatan';
        $data['kegiatan'] = $this->db->get_where('kegiatan', ['id' => $id])->row_array();

		$this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/edit_kegiatan', $data);
        $this->load->view('layout_admin/footer');
	 
	}

	public function edit_aksi()
    {
        
        $id = $this->input->post('id');
        
        // Sanitize input data
        $judul = htmlspecialchars($this->input->post('judul', true));
        $deskripsi = htmlspecialchars($this->input->post('deskripsi', true));
        // Array to store uploaded photo filenames
        $photos = [];

        // Upload configuration
        $config['upload_path'] = './assets/images/kegiatan/';
        $config['allowed_types'] = 'jpeg|jpg|png|gif|tiff';
        $this->load->library('upload', $config);

        // Upload foto1
        if (!empty($_FILES['foto']['name'])) {
            if ($this->upload->do_upload('foto')) {
                $photos['foto'] = $this->upload->data('file_name');
            } else {
                // Handle upload error
                $error = $this->upload->display_errors();
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-times"></i> Error!</h4>
                    Gagal upload foto1: ' . $error . '
                </div>');
                redirect('admin/edit_kegiatan/' . $id); // Redirect back to edit page
                return; // Stop further execution
            }
        }

        // Prepare data for update
        $data = array(
            'judul' => $judul,
            'deskripsi' => $deskripsi,

        );

        // Add uploaded photos to data if any
        if (!empty($photos)) {
            foreach ($photos as $key => $value) {
                $data[$key] = $value; // Add foto1, foto2, etc. to data
            }
        }

        // Define where clause for update
        $where = array('id' => $id);

        // Update langsung dengan query database
        $this->db->where($where);
        $update = $this->db->update('kegiatan', $data);

        if ($update) {
            $this->session->set_flashdata('success', 'Data berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data');
        }
        // Redirect to thelist page
        redirect('c_kegiatan');
    }
    public function delete($id)
	{
		$where = array('id' => $id);

		$this->db->delete('kegiatan', $where);
		$this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-times"></i> Delete!</h4>
                Data berhasil dihapus!.
              </div>');
		redirect('c_kegiatan');
	}

}
