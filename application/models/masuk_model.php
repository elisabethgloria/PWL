<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class masuk_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();  // Load database
    }
    public function register_user($data) {
        return $this->db->insert('users', $data);
    }

    public function check_login($username, $password) {
        return $this->db->where('username', $username)
                        ->where('id_password', $password)
                        ->get('users')
                        ->row_array();
    }

    public function get_all_users() {
        return $this->db->get('users')->result_array();
    }
    public function tambah_anggota($data) {
        return $this->db->insert('users', $data);
    }
    public function get_user_by_id($id) {
        return $this->db->where('id', $id)->get('users')->row_array();
    }
    
    public function update_user($id, $data) {
        return $this->db->where('id', $id)->update('users', $data);
    }
    
    public function delete_user($id) {
        return $this->db->where('id', $id)->delete('users');
    }
    public function reset_id() {
        $this->db->query("SET @num = 0;");
        $this->db->query("UPDATE users SET id = @num := @num + 1;");
        $this->db->query("ALTER TABLE users AUTO_INCREMENT = 1;");
    }
    
}
?>
