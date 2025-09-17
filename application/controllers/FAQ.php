<?php

class FAQ extends CI_Controller
{
    public function __construct()
{
    parent::__construct();
    $this->load->model('FAQ_model');
}


    public function index()
    {
        $this->load->model('FAQ_model');
        $data['faqs'] = $this->FAQ_model->getAllFAQs();
        $data['review'] = $this->FAQ_model->getAllReviews();
        $this->load->view('faq_view', $data);
    }

    public function update_review() {
        $id = $this->input->post('id');
        $comment = $this->input->post('comment');
    
        if (!$id || !$comment) {
            show_error('Data tidak valid.', 400);
        }
    
        $updated = $this->FAQ_model->update_review($id, $comment);
    
        if ($updated) {
            $this->session->set_flashdata('success', 'Ulasan berhasil diperbarui.');
            redirect('FAQ');
        } else {
            show_error('Gagal memperbarui ulasan.', 500);
        }
    }
    
  
    public function edit_review($id) {
    if (!$id) {
        show_404();
    }

    $data['review'] = $this->db->get_where('review', ['review_id' => $id])->row();

    if (!$data['review']) {
        show_404();
    }

    $this->load->view('faq_edit_review', $data);
}

    
    
    public function delete_confirm($id) {
        if (!$id) {
            show_404();
        }

        $this->FAQ_model->delete_review($id);

        $this->session->set_flashdata('success', 'Ulasan berhasil dihapus.');
        redirect('FAQ');
    }
    
    
    public function add_review()
    {
        if ($this->input->method() === 'post') {
            $comment = $this->input->post('comment');
            $user_id = 1; 
            $course_id = 1; 
    
            if (!$comment || !$course_id) {
                $this->session->set_flashdata('error', 'Data tidak boleh kosong.');
                redirect('FAQ/add_review');
            }
    
            $data = [
                'comment' => $comment,
                'course_id' => $course_id, 
            ];
    
            $this->FAQ_model->insertReview($data);
            $this->session->set_flashdata('success', 'Ulasan berhasil ditambahkan.');
            redirect('FAQ');
        }
    
        $this->load->view('faq_add_review');
    }
    

}

?>