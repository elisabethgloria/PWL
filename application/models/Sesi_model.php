<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sesi_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    // Mendapatkan sesi berdasarkan username
    public function get_sesi_by_username($username)
    {
        $this->db->select('sessions.id, sessions.username, sessions.course_id, sessions.date_time, sessions.day, sessions.title, sessions.teacher_id');
        $this->db->from('sessions');
        $this->db->join('users', 'users.username = sessions.username');
        $this->db->where('users.username', $username);
        $query = $this->db->get();
        return $query->result_array();
    }
}
