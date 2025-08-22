<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class C_Profile extends CI_Controller {

    public function index($id = 1)
	{

		$data['title'] = 'Profile';
        $data['profile'] = $this->db->get_where('profile', ['id' => $id])->row_array();

		$this->load->view('layout_admin/header');
        $this->load->view('layout_admin/sidebar');
        $this->load->view('layout_admin/topbar');
        $this->load->view('admin/profile', $data);
        $this->load->view('layout_admin/footer');
	 
	}

	public function edit_profile()
    {
        
        $id = $this->input->post('id');
        
        // Sanitize input data
        $about_us = htmlspecialchars($this->input->post('about_us', true));
        $visi = htmlspecialchars($this->input->post('visi', true));
        $misi = htmlspecialchars($this->input->post('misi', true));

        // Prepare data for update
        $data = array(
            'about_us' => $about_us,
            'visi' => $visi,
            'misi' => $misi,

        );
        // Define where clause for update
        $where = array('id' => $id);

        // Update langsung dengan query database
        $this->db->where($where);
        $update = $this->db->update('profile', $data);

        if ($update) {
            $this->session->set_flashdata('success', 'Data berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data');
        }
        // Redirect to thelist page
        redirect('c_profile');
    }


}
