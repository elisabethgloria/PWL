<?php
class Jadwal_model extends CI_Model {
    public function getAllJadwals() {
        $query = $this->db->get('sessions');
        return $query->result_array();
    }

    public function getJadwalById($id) {
        $query = $this->db->get_where('sessions', ['id' => $id]);
        return $query->row_array();
    }

    public function tambahJadwal($data) {
        $this->db->insert('sessions', $data);
    }

    public function updateJadwal($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('sessions', $data);
    }

    public function hapusJadwal($id) {
        $this->db->where('id', $id);
        $this->db->delete('sessions');
    }
    
    
    
}
?>