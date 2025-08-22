<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda extends CI_Controller {

    public function index() {
        
        $data['agenda'] = $this->db->get('agenda')->result();

        $this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/agenda', $data);
        $this->load->view('layout_admin/footer');
    }

    public function add()
	{
			$data = array(
				'deskripsi' => $this->input->post('deskripsi'),
				'date_from' => $this->input->post('date_from'),
				'date_to' => $this->input->post('date_to'),
			);

			// Insert data ke database
			$this->db->insert('agenda', $data);
			$this->session->set_flashdata('pesan', 'Agenda berhasil ditambahkan.');
			redirect('agenda');
	}

    public function edit($id)
	{
		$where = array('id' => $id);

		$data['title'] = 'Form Edit Agenda';
        $data['agenda'] = $this->db->get_where('agenda', ['id' => $id])->row_array();

		$this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/edit_agenda', $data);
        $this->load->view('layout_admin/footer');
	 
	}

	public function edit_aksi()
    {
        
        $id = $this->input->post('id');
        
        // Sanitize input data
        $deskripsi = htmlspecialchars($this->input->post('deskripsi', true));
        $date_from = htmlspecialchars($this->input->post('date_from', true));
        $date_to = htmlspecialchars($this->input->post('date_to', true));

        // Prepare data for update
        $data = array(
            'deskripsi' => $deskripsi,
            'date_from' => $date_from,
            'date_to' => $date_to,

        );

        // Define where clause for update
        $where = array('id' => $id);

        // Update langsung dengan query database
        $this->db->where($where);
        $update = $this->db->update('agenda', $data);

        if ($update) {
            $this->session->set_flashdata('success', 'Data berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data');
        }
        // Redirect to thelist page
        redirect('agenda');
    }
    public function delete($id)
	{
		$where = array('id' => $id);

		$this->db->delete('agenda', $where);
		$this->session->set_flashdata('pesan','<div class="alert alert-warning alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-times"></i> Delete!</h4>
                Data berhasil dihapus!.
              </div>');
		redirect('agenda');
	}

}
