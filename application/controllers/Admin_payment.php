<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_payment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_payment_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['admin_payments'] = $this->Admin_payment_model->get_all_payments();
        $this->load->view('admin_payment_list', $data);
    }

    public function edit($id) {
        $data['admin_payment'] = $this->Admin_payment_model->get_payment_by_id($id);
        $this->load->view('admin_payment_edit', $data);
    }

    public function update($id) {
        $data = [
            'user_id' => $this->input->post('user_id'),
            'course_id' => $this->input->post('course_id'),
            'amount' => $this->input->post('amount'),
            'payment_date' => $this->input->post('payment_date'),
            'duration_month' => $this->input->post('duration_month'),
            'status' => $this->input->post('status')
        ];
        $this->Admin_payment_model->update_payment($id, $data);
        redirect('admin_payment');
    }

    public function hapus($id) {
        $this->Admin_payment_model->delete_payment($id);
        redirect('admin_payment');
    }
}
