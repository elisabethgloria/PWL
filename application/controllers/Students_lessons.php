<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students_lessons extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Students_lessons_model');
        
        if (!$this->session->userdata('username')) {
            redirect('login');
        }
    }

    public function index() {
        $username = $this->session->userdata('username');
        $data['lessons'] = $this->Students_lessons_model->get_lessons_by_username($username);
        $this->load->view('students_lessons_view', $data);
    }
}
