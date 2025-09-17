<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Enrollments extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Enrollments_model');
        // Pastikan user sudah login
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        $data['user_id'] = $this->session->userdata('user_id'); // Ambil user_id dari session
        $this->load->view('enrollments_form', $data); // Tampilkan form dengan user_id
    }

    public function save() {
        // Ambil data dari input form
        $data = array(
            'user_id' => $this->session->userdata('user_id'), // User ID tetap dari session
            'course_id' => $this->input->post('course_id'),
            'price' => $this->input->post('price'),
            'duration_month' => $this->input->post('duration_month')
        );

        // Simpan data ke database menggunakan model
        if ($this->Enrollments_model->insert_enrollment($data)) {
            // Reset ID hanya jika penyimpanan berhasil
            $this->Enrollments_model->reset_id();

            // Set pesan sukses dan redirect ke halaman success
            $this->session->set_flashdata('message', 'Enrollment berhasil disimpan!');
            redirect('enrollments/success'); // Redirect ke halaman success
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan enrollment.');
            redirect('enrollments/fail'); // Redirect ke halaman gagal
        }
    }

    public function success() {
        // Halaman notifikasi sukses
        $this->load->view('enrollments_success');
    }

    public function fail() {
        // Halaman notifikasi gagal
        $this->load->view('enrollments_fail');
    }
}
