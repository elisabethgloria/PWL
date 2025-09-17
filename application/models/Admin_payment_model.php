<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_payment_model extends CI_Model {

    public function get_all_payments() {
        return $this->db->get('payments')->result_array();
    }

    public function get_payment_by_id($id) {
        return $this->db->get_where('payments', ['id' => $id])->row_array();
    }

    public function insert_payment($data) {
        $this->db->insert('payments', $data);
    }

    public function update_payment($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('payments', $data);
    }

    public function delete_payment($id) {
        $this->db->where('id', $id);
        $this->db->delete('payments');
    }
}
