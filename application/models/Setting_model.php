<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {

    // Ambil data user berdasarkan ID
    public function getUserById($id) {
        // Menggunakan row() untuk mengembalikan hasil sebagai objek
        return $this->db->get_where('users', ['id' => $id])->row(); 
    }

    // Update data user berdasarkan ID
    public function updateUser($id, $data) {
        // Melakukan pengecekan apakah data yang akan diupdate valid
        if (empty($data)) {
            log_message('error', 'Data yang akan diupdate kosong.');
            return false; // Mengembalikan false jika data kosong
        }

        $this->db->where('id', $id);
        $this->db->update('users', $data);
        
        // Mengecek apakah ada baris yang terpengaruh
        if ($this->db->affected_rows() > 0) {
            return true; // Pembaruan berhasil
        } else {
            log_message('error', 'Update gagal atau tidak ada perubahan.');
            return false; // Jika tidak ada perubahan atau update gagal
        }
    }
}
