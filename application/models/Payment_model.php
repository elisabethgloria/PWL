<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Fungsi untuk menyimpan data pembayaran ke tabel 'payments'
    public function insert_payment($data) {
        return $this->db->insert('payments', $data);
    }
    
    // Fungsi untuk mengambil data pembayaran berdasarkan user_id
    public function get_payment_by_user($user_id) {
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('payments');
        return $query->result_array();
    }

    public function reset_id() {
        // Reset penomoran ID
        $this->db->query("SET @num = 0;");
        $this->db->query("UPDATE payments SET id = @num := @num + 1;");
        $this->db->query("ALTER TABLE payments AUTO_INCREMENT = 1;");
    }
}
