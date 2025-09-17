<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('masuk_model');
    }

    public function index() {
        $this->load->view('login');
    }

    public function login_action() {
        $username = $this->input->post('login_username');
        $password = $this->input->post('login_password');
    
        // Periksa username dan password
        $user = $this->masuk_model->check_login($username, $password);
    
        if ($user) {
            // Set data pengguna ke dalam session
            $this->session->set_userdata('user_id', $user['id']);
            $this->session->set_userdata('username', $user['username']);
            
            // Redirect berdasarkan role
            if ($user['username'] === 'admin') {
                redirect('home_admin'); // Halaman CRUD admin
            } else {
                redirect('home'); // Halaman untuk non-admin
            }
        } else {
            echo "Login gagal. Periksa username dan password.";
        }
    }
    
    // Fungsi untuk membatasi akses hanya untuk admin
    private function is_admin() {
        $role = $this->session->userdata('username');
        return $role === 'admin';
    }
    
    // Contoh penggunaan fungsi is_admin pada controller halaman CRUD
    public function crud_page() {
        if (!$this->is_admin()) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses Ditolak');
        }
    
        // Jika admin, lanjutkan ke proses CRUD
        $this->load->view('home_admin');
    }    

    public function register() {
        $this->load->view('register');
    }

    public function register_action() {
        $data = array(
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'id_password' =>$this->input->post('password'),
            'id_role' => $this->input->post('role')
        );

        $insert = $this->masuk_model->register_user($data);
        if ($insert) {
            $this->session->set_flashdata('success_message', 'Pendaftaran berhasil, silakan login.');
            redirect('auth');
        } else {
            $this->session->set_flashdata('error_message', 'Pendaftaran gagal, coba lagi.');
            redirect('auth/register');
        }
    }

    public function logout() {
        $this->session->unset_userdata('user_id');
        redirect('auth');
    }
}
