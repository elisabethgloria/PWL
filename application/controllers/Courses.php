<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Courses extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memuat model Courses_model
        $this->load->model('Courses_model');
    }

    public function index()
    {
        // Mendapatkan user_id dari sesi login
        $user_id = $this->session->userdata('user_id'); // Sesuaikan dengan cara Anda menyimpan user_id

        // Ambil kursus yang terdaftar untuk user_id
        $data['courses'] = $this->Courses_model->get_courses_by_user($user_id);

        // Memuat tampilan dengan data kursus
        $this->load->view('courses_view', $data);
    }
}
