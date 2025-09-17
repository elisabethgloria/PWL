<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');  // Memuat model User_model
        $this->load->library('session');   // Memuat session library
    }

    // Menampilkan profil pengguna
    public function index() {
        // Ambil user_id dari session (seharusnya diambil dari session yang aktif)
        $user_id = $this->session->userdata('user_id'); 

        if (!$user_id) {
            // Jika tidak ada user_id di session, redirect ke login
            redirect('login');
        }

        // Ambil data user berdasarkan ID
        $data['user'] = $this->User_model->get_user($user_id);

        if (!$data['user']) {
            show_404(); // Tampilkan error 404 jika data user tidak ditemukan
        }

        // Muat halaman profile dengan data user
        $this->load->view('profile', $data);
    }

    // Menyimpan perubahan data profil pengguna
    public function save() {
        $user_id = $this->session->userdata('user_id');  // ID pengguna yang sedang login

        if (!$user_id) {
            // Jika tidak ada user_id di session, redirect ke login
            redirect('login');
        }

        // Validasi input
        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, redirect kembali ke halaman profile
            $this->session->set_flashdata('error', validation_errors());
            redirect('profile');
        } else {
            // Ambil data input pengguna
            $data = [
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'role' => $this->input->post('role'),
            ];

            // Cek apakah password diubah
            if (!empty($this->input->post('password'))) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            // Update data di model
            $this->User_model->update_user($user_id, $data);

            // Set flash message sukses dan redirect ke halaman profile
            $this->session->set_flashdata('success', 'Profile updated successfully!');
            redirect('profile');
        }
    }
}
