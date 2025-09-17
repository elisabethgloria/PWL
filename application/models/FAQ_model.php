<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class FAQ_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getAllFAQs()
    {
        return [
            'common_questions' => [
                ['question' => 'Apa saja bahasa yang bisa dipelajari?', 'answer' => 'Anda dapat mempelajari bahasa Jerman, Spanyol, Prancis, dan Inggris.'],
                ['question' => 'Apakah ada materi untuk pemula?', 'answer' => 'Ya, semua kursus kami menyediakan materi dari tingkat pemula hingga lanjutan.'],
                ['question' => 'Apakah kursus ini bersertifikat?', 'answer' => 'Ya, Anda akan mendapatkan sertifikat setelah menyelesaikan kursus.'],
                ['question' => 'Berapa lama durasi kursus?', 'answer' => 'Durasi kursus bervariasi mulai dari 1 tahun hingga 6 bulan, tergantung pada program yang Anda pilih.']
            ]
        ];
    }

    public function getAllReviews()
    {
        $this->db->order_by('id', 'ASC');
        return $this->db->get('review')->result_array();
    }
    

    public function insertReview($data)
    {
        $this->db->select_max('id');
        $result = $this->db->get('review')->row_array();
    
        $data['id'] = isset($result['id']) ? $result['id'] + 1 : 1;
    
        $this->db->insert('review', $data);
    }
    

    public function get_review_by_id($id) {
        return $this->db->get_where('review', ['id' => $id])->row_array();
    }
    

    public function delete_review($id) {
        return $this->db->delete('review', ['id' => $id]);
    }
    

    public function update_review($id, $comment) {
        $this->db->where('id', $id);
        return $this->db->update('review', ['comment' => $comment]);
    }
    



}