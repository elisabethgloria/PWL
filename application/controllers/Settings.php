<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Setting_model'); // Memuat model Setting_model
        $this->load->helper('form'); // Memuat form helper untuk menggunakan set_value()
        $this->load->library('form_validation'); // Memuat form_validation library
    }

    // Menampilkan halaman pengaturan
    public function index() {
        $userId = $this->session->userdata('user_id'); // Ambil user_id dari session

        if (!$userId) {
            redirect('login'); // Arahkan ke halaman login jika tidak ada sesi
        }

        // Ambil data user dari database
        $data['user'] = $this->Setting_model->getUserById($userId);

        if (!$data['user']) {
            show_404(); // Tampilkan error 404 jika user tidak ditemukan
        }

        // Kirim data user ke view
        $data['username'] = $data['user']->username; // Ambil username dari objek user
        $data['email'] = $data['user']->email; // Ambil email dari objek user
        $data['id_role'] = $data['user']->id_role; // Ambil id_role dari objek user

        $this->load->view('setting', $data);
    }

    // Memperbarui data user
    public function update() {
        $userId = $this->session->userdata('user_id');

        if (!$userId) {
            redirect('login');
        }

        // Validasi form input
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('new_password', 'New Password', 'min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('settings');
        } else {
            // Data yang akan diupdate
            $updateData = [
                'username' => $this->input->post('username'),
                'email'    => $this->input->post('email'),
                'id_role'  => $this->input->post('id_role'),
            ];

            // Update password jika ada
            if ($this->input->post('new_password')) {
                $updateData['id_password'] = password_hash($this->input->post('new_password'), PASSWORD_DEFAULT);
            }

            // Update data melalui model
            $this->Setting_model->updateUser($userId, $updateData);

            $this->session->set_flashdata('success', 'Profile updated successfully.');
            redirect('settings');
        }
    }
}
