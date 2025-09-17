<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Lessons_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Pastikan database sudah di-load
    }

    // Method untuk mendapatkan semua data lessons
    public function get_all_lessons() {
        $query = $this->db->get('lessons'); // 'lessons' adalah nama tabel
        return $query->result_array(); // Mengembalikan data dalam bentuk array
    }

    // Method untuk menambah data lessons
    public function tambahLessons($data) {
        // Pastikan course_id ada sebelum memasukkan data
        if (empty($data['course_id'])) {
            return false; // Jika course_id tidak ada, kembalikan false
        }

        // Menggunakan transaksi untuk memasukkan data
        $this->db->trans_start();
        $this->db->insert('lessons', $data); // 'lessons' adalah nama tabel
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        }

        return true; // Jika transaksi berhasil
    }

    // Method untuk mendapatkan data lesson berdasarkan ID
    public function get_lesson_by_id($id) {
        $query = $this->db->get_where('lessons', array('id' => $id));
        return $query->row_array();
    }

    // Method untuk memperbarui data lesson
    public function update_lesson($id, $data) {
        // Pastikan course_id ada sebelum memperbarui data
        if (empty($data['course_id'])) {
            return false; // Jika course_id tidak ada, kembalikan false
        }

        // Menggunakan transaksi untuk memperbarui data
        $this->db->where('id', $id);
        $this->db->trans_start();
        $this->db->update('lessons', $data);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        }

        return true; // Jika transaksi berhasil
    }

    // Method untuk menghapus data lesson
    public function delete_lesson($id) {
        $this->db->where('id', $id);
        // Menggunakan transaksi untuk menghapus data
        $this->db->trans_start();
        $this->db->delete('lessons');
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;  // Jika transaksi gagal
        }

        return true; // Jika transaksi berhasil
    }

    // Method untuk mereset ID
    public function reset_id() {
        // Reset penomoran ID
        $this->db->query("SET @num = 0;");
        $this->db->query("UPDATE lessons SET id = @num := @num + 1;");
        $this->db->query("ALTER TABLE lessons AUTO_INCREMENT = 1;");
    }
}
