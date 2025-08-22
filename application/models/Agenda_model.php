<?php
class Agenda_model extends CI_Model {
    public function get_all_agenda() {
        return $this->db->get('agenda')->result_array();
    }

    public function insert_agenda($data) {
        return $this->db->insert('agenda', $data);
    }
}

