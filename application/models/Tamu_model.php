<?php
class Tamu_model extends CI_Model
{

    //proses register tamu/user
    public function register($data)
    {
        return $this->db->insert('tamu', $data);
    }

    //proses login tamu
    // Model untuk login tamu
    public function login($username, $password)
    {
        // Pilih kolom yang diperlukan saja untuk efisiensi
        $this->db->select('id_tamu, username, password, nama');
        $this->db->from('tamu');
        $this->db->where('username', $username);
        $query = $this->db->get();

        // Jika user ditemukan
        if ($query->num_rows() > 0) {
            $user = $query->row_array();

            // Verifikasi password dengan password_verify()
            if (password_verify($password, $user['password'])) {
                // Jika password cocok, kembalikan data user
                return $user;
            }
        }

        // Jika user tidak ditemukan atau password tidak cocok
        return null;
    }

    //memanggil semua data tamu
    public function get_all_tamu()
    {
        return $this->db->get('tamu')->result();
    }

    // mendapat jumlah tamu/user dashboard admin & kepala_admin
    public function get_jumlah_tamu()
    {
        $this->db->select('COUNT(*) as jumlah');
        $query = $this->db->get('tamu'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah tamu
    }

    //dashboard admin & kepala admin
    public function get_jumlah_pengajuan()
    {
        // Menghitung jumlah dengan status 'pending', 'approved', dan 'rejected'
        $this->db->select('COUNT(*) as jumlah');
        $this->db->where_in('status', ['pending', 'approved', 'rejected']); // Menambahkan kondisi status
        $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah pengajuan
    }

    //dashboard admin & kepala admin
    public function get_jumlah_butam()
    {
        // Menghitung jumlah dengan status 'done'
        $this->db->select('COUNT(*) as jumlah');
        $this->db->where('status', 'done'); // Menambahkan kondisi status
        $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah butam
    }

    //dashboard admin & kepala admin
    public function get_jumlah_kesan()
    {
        $this->db->select('COUNT(*) as jumlah');
        $query = $this->db->get('kesan'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah tamu
    }

    // pada dashboard tamu
    public function get_jml_status()
    {
        // Mengambil id_tamu dari userdata
        $id_tamu = $this->session->userdata('id_tamu');

        // Menghitung jumlah dengan status 'pending', 'approved', dan 'rejected' untuk id_tamu tertentu
        $this->db->select('COUNT(*) as jumlah');
        $this->db->where_in('status', ['pending', 'approved', 'rejected']); // Menambahkan kondisi status
        $this->db->where('id_tamu', $id_tamu); // Menambahkan kondisi id_tamu
        $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah pengajuan
    }

    //dashboard tamu
    public function get_jml_riwayat()
    {
        // Mengambil id_tamu dari userdata
        $id_tamu = $this->session->userdata('id_tamu');

        // Menghitung jumlah dengan status 'done' untuk id_tamu tertentu
        $this->db->select('COUNT(*) as jumlah');
        $this->db->where('status', 'done'); // Menambahkan kondisi status
        $this->db->where('id_tamu', $id_tamu); // Menambahkan kondisi id_tamu
        $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
        return $query->row()->jumlah;  // Mengembalikan jumlah butam
    }

    //dashboard tamu
    // public function get_jml_status()
    // {
    //     // Mengambil id_tamu dari userdata
    //     $id_tamu = $this->session->userdata('id_tamu');

    //     // Menghitung jumlah dengan status 'pending', 'approved', dan 'rejected' untuk id_tamu tertentu
    //     $this->db->select('COUNT(*) as jumlah');
    //     $this->db->where_in('status', ['pending', 'approved', 'rejected']); // Menambahkan kondisi status
    //     $this->db->where('id_tamu', $id_tamu); // Menambahkan kondisi id_tamu
    //     $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
    //     return $query->row()->jumlah;  // Mengembalikan jumlah pengajuan
    // }

    // //dashboard tamu
    // public function get_jml_riwayat()
    // {
    //     // Mengambil id_tamu dari userdata
    //     $id_tamu = $this->session->userdata('id_tamu');

    //     // Menghitung jumlah dengan status 'done' untuk id_tamu tertentu
    //     $this->db->select('COUNT(*) as jumlah');
    //     $this->db->where('status', 'done'); // Menambahkan kondisi status
    //     $this->db->where('id_tamu', $id_tamu); // Menambahkan kondisi id_tamu
    //     $query = $this->db->get('data_kunjungan'); // Ganti dengan nama tabel yang sesuai
    //     return $query->row()->jumlah;  // Mengembalikan jumlah butam
    // }

    //dashboard tamu
    public function get_jml_kesan()
    {
        $id_tamu = $this->session->userdata('id_tamu');

        $this->db->select('COUNT(*) as jumlah');
        $query = $this->db->get('kesan'); // Ganti dengan nama tabel yang sesuai
        $this->db->where('id_tamu', $id_tamu);
        return $query->row()->jumlah;  // Mengembalikan jumlah tamu
    }

    public function getDataUser()
    {
        $username = $this->session->userdata('username');
        return $this->db->get_where('tamu', ['username' => $username])->row_array();
    }

    public function get_data_kunjungan()
    {
        $data = $this->db->select('tamu.*, data_kunjungan.*')
            ->from('tamu')
            ->join('data_kunjungan', 'data_kunjungan.id_tamu = tamu.id_tamu')
            ->get()
            ->result(); // bisa diganti dengan result_array() jika ingin array asosiatif

        return $data;
    }



    //memanggil kedua tabel tamu dan data_kunjungan berdasarkan id
    public function get_data_by_id($id_tamu = null, $id_kunjungan = null)
    {
        $this->db->select('*')
            ->from('tamu')
            ->join('data_kunjungan', 'data_kunjungan.id_tamu = tamu.id_tamu');

        // Jika $id_tamu diberikan, tambahkan kondisi WHERE
        if ($id_tamu !== null) {
            $this->db->where('tamu.id_tamu', $id_tamu);
        }

        // Jika $id_kunjungan diberikan, tambahkan kondisi WHERE
        if ($id_kunjungan !== null) {
            $this->db->where('data_kunjungan.id', $id_kunjungan);
        }

        $data = $this->db->get()->result();

        return $data;
    }

    //ambil tabel tamu dengan id 
    public function getById($id_tamu)
    {
        return $this->db->get_where('tamu', ['id_tamu' => $id_tamu])->row_array();
    }
    //ambil tabel data_kunjungan dengan id join dengan tabel kesan
    public function get_pengajuan_by_id($id_tamu)
    {
        return $this->db->get_where('data_kunjungan', ['id_tamu' => $id_tamu])->row_array();
    }
    public function get_pengajuan($id)
    {
        return $this->db->get_where('data_kunjungan', ['id' => $id])->row_array();
    }

    public function get_byid_pengajuan($id_tamu)
    {
        $this->db->select('data_kunjungan.*, kesan_pesan.* ');
        $this->db->from('data_kunjungan');
        $this->db->join('kesan_pesan', 'data_kunjungan.id_tamu = kesan_pesan.id_tamu', 'left');
        $this->db->where('data_kunjungan.id_tamu', $id_tamu);
        return $this->db->get()->row_array();
    }

    public function get_kunjungan_by_id_tamu($id_tamu)
    {
        $this->db->where('id_tamu', $id_tamu);
        return $this->db->get('data_kunjungan')->result_array(); // Mengambil banyak data
    }

    //ambil data berdasarkna id data_kunjungan
    public function getByIdKunj($id)
    {
        return $this->db->get_where('data_kunjungan', ['id' => $id])->row_array();
    }

    public function get_all_kesan()
    {
        return $this->db->get('kesan')->result(); // Mengambil banyak data
    }

    public function get_kesan_by_tamu($id_tamu)
    {
        return $this->db->get_where('kesan', ['id_tamu' => $id_tamu])->result();
    }


    public function update_status($id, $data)
    {
        $this->db->where('id', $id); // Pastikan id diteruskan dengan benar
        return $this->db->update('data_kunjungan', $data); // Update status di tabel yang sesuai
    }

    public function update_pengajuan($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('data_kunjungan', $data);
    }
    public function update_tamu($id_tamu, $data)
    {
        $this->db->where('id_tamu', $id_tamu);
        return $this->db->update('tamu', $data);
    }
}
