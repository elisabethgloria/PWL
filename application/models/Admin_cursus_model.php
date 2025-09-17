<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_cursus_model extends CI_Model {

    // Mengambil semua kursus
    public function get_courses()
    {
        $query = $this->db->get('courses');
        if ($query) {
            return $query->result_array();  // Mengembalikan hasil query dalam bentuk array
        } else {
            return false;  // Jika query gagal
        }
    }

    // Mengambil kursus berdasarkan course_id
    public function get_course_by_id($course_id)
    {
        $query = $this->db->get_where('courses', ['course_id' => $course_id]);
        if ($query) {
            return $query->row_array();  // Mengembalikan satu baris data berdasarkan course_id
        } else {
            return false;  // Jika query gagal
        }
    }

    // Menyisipkan data kursus
    public function insert_course($data)
    {
        // Menggunakan transaksi untuk menyisipkan data
        $this->db->trans_start();
        $this->db->insert('courses', $data);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        } else {
            return true;  // Jika transaksi berhasil
        }
    }

    // Mengupdate data kursus berdasarkan course_id
    public function update_course($course_id, $data)
    {
        // Menentukan data yang akan diupdate berdasarkan course_id
        $this->db->where('course_id', $course_id);
        
        // Menggunakan transaksi untuk update
        $this->db->trans_start();
        $this->db->update('courses', $data);  // Melakukan update data
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        } else {
            return true;  // Jika transaksi berhasil
        }
    }

    // Menghapus data kursus berdasarkan course_id
    public function delete_course($course_id)
    {
        // Menentukan data yang akan dihapus berdasarkan course_id
        $this->db->where('course_id', $course_id);

        // Menggunakan transaksi untuk delete
        $this->db->trans_start();
        $this->db->delete('courses');  // Menghapus data berdasarkan course_id
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        } else {
            return true;  // Jika transaksi berhasil
        }
    }

    public function reset_id() {
        // Reset penomoran ID
        $this->db->query("SET @num = 0;");
        $this->db->query("UPDATE courses SET Course_id = @num := @num + 1;");
        $this->db->query("ALTER TABLE courses AUTO_INCREMENT = 1;");
    }
}
?>
