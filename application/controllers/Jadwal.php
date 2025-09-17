<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Jadwal_model');
    }

    public function index() {
        $data['jadwals'] = $this->Jadwal_model->getAllJadwals();
        $this->load->view('jadwalListView', $data);
    }

    public function detail($id) {
        $data['jadwal'] = $this->Jadwal_model->getJadwalById($id);
        $this->load->view('jadwalDetailView', $data);
    }

    public function tambah() {
        $this->load->view('jadwalTambahView');
    }
    
    public function simpan() {
        $data = array(
            'course_id' => $this->input->post('course_id'),
            'username' => $this->input->post('username'),
            'date_time' => $this->input->post('date_time'),
            'day' => $this->input->post('day'),
            'Title' => $this->input->post('title'),
            'teacher_id' => $this->input->post('teacher_id')
        );
        $this->Jadwal_model->tambahJadwal($data);
        redirect('jadwal');
    }

    public function edit($id) {
        $data['jadwal'] = $this->Jadwal_model->getJadwalById($id);
        $this->load->view('jadwalEditView', $data);
    }
    
    public function update($id) {
        $data = array(
            'course_id' => $this->input->post('course_id'),
            'date_time' => $this->input->post('date_time'),
            'day' => $this->input->post('day'),
            'Title' => $this->input->post('title'),
            'teacher_id' => $this->input->post('teacher_id')
        );
        $this->Jadwal_model->updateJadwal($id, $data);
        redirect('jadwal');
    }

    public function hapus($id) {
        $this->Jadwal_model->hapusJadwal($id);
        redirect('jadwal');
    }
    
    
    
}
?>