<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function get_total_pengguna() {
        return $this->db->count_all('tamu'); // Sesuaikan nama tabel
    }

    public function get_total_kunjungan() {
        return $this->db->count_all('data_kunjungan'); // Sesuaikan nama tabel
    }

    // public function get_total_laporan() {
    //     return $this->db->where('status', 'baru')->count_all_results('laporan'); // Sesuaikan nama tabel
    // }
}
