<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_enrollment_model extends CI_Model {

    public function get_all_enrollments() {
        return $this->db->get('enrollments')->result_array();
    }

    public function get_enrollment_by_id($id) {
        return $this->db->get_where('enrollments', ['id' => $id])->row_array();
    }

    public function insert_enrollment($data) {
        $this->db->insert('enrollments', $data);
    }

    public function update_enrollment($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('enrollments', $data);
    }

    public function delete_enrollment($id) {
        $this->db->where('id', $id);
        $this->db->delete('enrollments');
    }
}
