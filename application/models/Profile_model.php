<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model {

    public function get_profile($userId) {
        return $this->db->get_where('users', ['id' => $userId])->row_array();
    }

    public function update_profile($userId, $data) {
        $this->db->where('id', $userId);
        return $this->db->update('users', $data);
    }
}
