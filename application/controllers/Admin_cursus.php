<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_cursus extends CI_Controller {

    // Konstruktor untuk memuat model dan library
    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_cursus_model');  // Memuat model
        $this->load->helper('url');  // Memuat helper URL untuk pengalihan
        $this->load->library('session');  // Memuat library session untuk feedback
    }

    // Menampilkan daftar kursus
    public function index() {
        $data['courses'] = $this->Admin_cursus_model->get_courses();  // Mendapatkan data kursus dari model
        $this->load->view('Admin_cursus_view', $data);  // Menampilkan daftar kursus
    }

    // Menampilkan halaman tambah kursus
    public function tambah() {
        $this->load->view('tambah_course');  // Menampilkan form tambah kursus
    }

    // Menyimpan data kursus baru
    public function simpan() {
        $data = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'language' => $this->input->post('language'),
            'level' => $this->input->post('level'),
            'teacher_id' => $this->input->post('teacher_id'),
        ];

        // Menyimpan kursus menggunakan model
        $insert_result = $this->Admin_cursus_model->insert_course($data);
        
        // Reset ID setelah insert jika perlu
        if ($insert_result) {
            $this->Admin_cursus_model->reset_id();  // Reset ID jika diperlukan
            $this->session->set_flashdata('message', 'Kursus berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menambahkan kursus.');
        }

        redirect('admin_cursus');  // Redirect ke halaman daftar kursus
    }

    // Menampilkan halaman untuk mengedit kursus
    public function edit($id) {
        $data['course'] = $this->Admin_cursus_model->get_course_by_id($id);  // Mendapatkan data kursus berdasarkan ID

        // Jika kursus ditemukan, tampilkan form edit
        if ($data['course']) {
            $this->load->view('edit_course', $data);  // Menampilkan form edit kursus
        } else {
            // Jika kursus tidak ditemukan, tampilkan pesan error
            $this->session->set_flashdata('error', 'Kursus tidak ditemukan.');
            redirect('admin_cursus');  // Redirect kembali ke daftar kursus
        }
    }

    // Proses pembaruan kursus
    public function update($id) {
        $data = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'language' => $this->input->post('language'),
            'level' => $this->input->post('level'),
            'teacher_id' => $this->input->post('teacher_id'),
        ];

        // Memperbarui kursus menggunakan model
        $update_result = $this->Admin_cursus_model->update_course($id, $data);

        // Memberikan feedback sesuai hasil update
        if ($update_result) {
            $this->session->set_flashdata('message', 'Kursus berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat memperbarui kursus.');
        }

        redirect('admin_cursus');  // Redirect kembali ke halaman daftar kursus
    }

    // Menghapus kursus berdasarkan ID
    public function hapus($id) {
        // Menghapus kursus menggunakan model
        $delete_result = $this->Admin_cursus_model->delete_course($id);

        // Memberikan feedback sesuai hasil hapus
        if ($delete_result) {
            $this->session->set_flashdata('message', 'Kursus berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Terjadi kesalahan saat menghapus kursus.');
        }

        redirect('admin_cursus');  // Redirect kembali ke halaman daftar kursus
    }
}
