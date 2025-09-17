<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('masuk_model');
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
    }

    public function index() {
        $data['users'] = $this->masuk_model->get_all_users();
        $this->load->view('anggota', $data);
    }

    public function tambah() {
        $this->load->view('tambah_anggota');
    }

    public function tambah_aksi() {
        $data = array(
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'id_password' => $this->input->post('password'),
            'id_role' => $this->input->post('role')
        );
        $this->masuk_model->tambah_anggota($data);
        redirect('anggota');
    }

    public function edit($id) {
        $data['user'] = $this->masuk_model->get_user_by_id($id);
        $this->load->view('edit_anggota', $data);
    }

    public function edit_aksi($id) {
        $data = array(
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'id_password' => $this->input->post('password'),
            'id_role' => $this->input->post('role')
        );
        $this->masuk_model->update_user($id, $data);
        redirect('anggota');
    }

    public function hapus($id) {
        $this->masuk_model->delete_user($id);
        $this->masuk_model->reset_id();
        redirect('anggota');
    }
}
