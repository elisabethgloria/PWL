<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Enrollments_model');
        $this->load->model('Payment_model');
        // Pastikan user sudah login
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        // Ambil data enrollment terakhir berdasarkan user_id yang sedang login
        $user_id = $this->session->userdata('user_id');
        $enrollment = $this->Enrollments_model->get_last_enrollment($user_id);

        if (!$enrollment) {
            redirect('enrollments');
        }

        $data['enrollment'] = $enrollment;
        $this->load->view('payment_form', $data);
    }

    public function confirm_payment() {
        // Ambil data dari form
        $user_id = $this->session->userdata('user_id');
        $course_id = $this->input->post('course_id');
        $amount = $this->input->post('amount');
        $payment_date = date('Y-m-d H:i:s');
        $duration_month = $this->input->post('duration_month');
        $status = $this->input->post('status');

        // Simpan data pembayaran ke database
        $payment_data = array(
            'user_id' => $user_id,
            'course_id' => $course_id,
            'amount' => $amount,
            'payment_date' => $payment_date,
            'duration_month' => $duration_month,
            'status' => $status
        );

        if ($this->Payment_model->insert_payment($payment_data)) {
            // Set pesan sukses dan redirect ke halaman sukses
            $this->Enrollments_model->reset_id();
            $this->session->set_flashdata('message', 'Payment berhasil dilakukan!');
            redirect('payment/success');
        } else {
            $this->session->set_flashdata('error', 'Gagal melakukan pembayaran.');
            redirect('payment/fail');
        }
    }

    public function success() {
        $this->load->view('payment_success');
    }

    public function fail() {
        $this->load->view('payment_fail');
    }
}
