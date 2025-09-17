<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lessons extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Load model Lessons_model
        $this->load->model('Lessons_model');
    }

    // Method untuk menampilkan halaman lessons
    public function index() {
        // Ambil data dari model
        $data['lessons'] = $this->Lessons_model->get_all_lessons();
        // Load view dengan data
        $this->load->view('lessons_view', $data);
    }

    public function tambah() {
        $this->load->view('tambah_lessons');
    }

    public function simpan() {
        $data = [
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'resource_url' => $this->input->post('resource_url'),
            'course_id' => $this->input->post('course_id'), // Pastikan nilai course_id ada
        ];
        $this->Lessons_model->tambahLessons($data);
        $this->Lessons_model->reset_id();
        redirect('lessons');
    }

    public function edit($id) {
        $data['lesson'] = $this->Lessons_model->get_lesson_by_id($id);
        $this->load->view('edit_lessons', $data);
    }

    public function update($id) {
        $data = array(
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'resource_url' => $this->input->post('resource_url')
        );
        $this->Lessons_model->update_lesson($id, $data);
        redirect('lessons');
    }

    public function hapus($id) {
        $this->Lessons_model->delete_lesson($id);
        redirect('lessons');
    }
}

