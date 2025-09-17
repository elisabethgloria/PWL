<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sesi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memuat model
        $this->load->model('Sesi_model');
    }

    public function index()
    {
        // Ambil username dari sesi login
        $username = $this->session->userdata('username'); // Sesuaikan dengan sesi login Anda

        // Jika username tidak ada di sesi, redirect ke halaman login
        if (!$username) {
            redirect('login');
        }

        // Ambil data sesi berdasarkan username
        $data['sesi'] = $this->Sesi_model->get_sesi_by_username($username);

        // Muat tampilan
        $this->load->view('sesi_view', $data);
    }
}
