<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Enrollments_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function insert_enrollment($data) {
        // Simpan data ke tabel enrollments
        return $this->db->insert('enrollments', $data);
    }

    public function get_enrollments_by_user($user_id) {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('enrollments');
        return $query->result_array();
    }

    // Menampilkan data enrollment terakhir berdasarkan user_id
    public function get_last_enrollment($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('id', 'DESC'); // Urutkan berdasarkan id terakhir
        $query = $this->db->get('enrollments', 1); // Ambil hanya 1 baris data
        return $query->row_array(); // Mengembalikan data terakhir dalam bentuk array
    }

    public function reset_id() {
        // Reset penomoran ID
        $this->db->query("SET @num = 0;");
        $this->db->query("UPDATE enrollments SET id = @num := @num + 1;");
        $this->db->query("ALTER TABLE lessons AUTO_INCREMENT = 1;");
    }

}
