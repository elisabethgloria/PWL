<?php
class Course_model extends CI_Model {

    public function get_courses() {
        $query = $this->db->get('courses');
        return $query->result_array();
    }

    public function get_course_by_id($id) {
        $query = $this->db->get_where('courses', ['id' => $id]);
        return $query->row_array();
    }

    public function insert_course($data) {
        return $this->db->insert('courses', $data);
    }

    public function update_course($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('courses', $data);
    }

    public function delete_course($id) {
        $this->db->where('id', $id);
        return $this->db->delete('courses');
    }
}
