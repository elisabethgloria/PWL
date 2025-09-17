<?php
class Students_lessons_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Fungsi untuk mendapatkan data lessons berdasarkan username pengguna
    public function get_lessons_by_username($username) {
        $this->db->select('*');
        $this->db->from('lessons');
        $this->db->where('username', $username);
        $query = $this->db->get();
        return $query->result_array();
    }
}
