<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Courses_model extends CI_Model {

    public function get_courses_by_user($user_id)
    {
        // Query untuk mengambil kursus berdasarkan user_id dari tabel enrollments
        $this->db->select('courses.title, courses.description, courses.language, courses.level, courses.teacher_id');
        $this->db->from('courses');
        $this->db->join('enrollments', 'enrollments.course_id = courses.course_id');
        $this->db->where('enrollments.user_id', $user_id);
        $query = $this->db->get();

        // Kembalikan hasil query dalam bentuk array
        return $query->result_array();
    }
}
