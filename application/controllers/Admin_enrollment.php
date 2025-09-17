<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_enrollment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_enrollment_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['admin_enrollments'] = $this->Admin_enrollment_model->get_all_enrollments();
        $this->load->view('admin_enrollment_list', $data);
    }


    public function edit($id) {
        $data['admin_enrollment'] = $this->Admin_enrollment_model->get_enrollment_by_id($id);
        $this->load->view('admin_enrollment_edit', $data);
    }

    public function update($id) {
        $data = [
            'user_id' => $this->input->post('user_id'),
            'course_id' => $this->input->post('course_id'),
            'price' => $this->input->post('price'),
            'duration_month' => $this->input->post('duration_month'),
        ];
        $this->Admin_enrollment_model->update_enrollment($id, $data);
        redirect('admin_enrollment');
    }

    public function hapus($id) {
        $this->Admin_enrollment_model->delete_enrollment($id);
        redirect('admin_enrollment');
    }
}
