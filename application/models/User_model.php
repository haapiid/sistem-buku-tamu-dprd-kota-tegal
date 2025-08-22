<?php
class User_model extends CI_Model {
    
    // Model untuk login admin
    public function login($username) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        
        return null;
    }


    public function get_user_by_email($email) {
        return $this->db->get_where('tamu', ['email' => $email])->row();
    }
    
    public function save_reset_token($email, $token) {
        $data = ['reset_token' => $token, 'token_expiry' => date("Y-m-d H:i:s", strtotime("+1 hour"))];
        $this->db->where('email', $email);
        $this->db->update('tamu', $data);
    }
    
    public function update_data($table, $data, $where)
	{
		return $this->db->update($table, $data, $where);
	}
}
