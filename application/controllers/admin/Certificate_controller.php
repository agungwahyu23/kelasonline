<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificate_controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('custom');
        check_not_login();
        $this->load->model('m_crud');
    }

    public function index() {
        $data['students'] = $this->db->select('u.id, u.username, u.email')
                                     ->from('users u')
                                     ->join('enrollments e', 'u.id = e.user_id', 'left')
                                     ->group_by('u.id')
                                     ->get()->result();
        $this->load->view('backend/certificates/index', $data);
    }

    public function get_student_classes($user_id) {
        $classes = $this->db->select('c.id, c.title')
                            ->from('enrollments e')
                            ->join('classes c', 'c.id = e.class_id')
                            ->where('e.user_id', $user_id)
                            ->get()->result();
        echo json_encode($classes);
    }

    public function generate_post() {
        $user_id = $this->input->post('user_id');
        $class_id = $this->input->post('class_id');
        
        $student = $this->db->get_where('users', ['id' => $user_id])->row();
        $class = $this->db->get_where('classes', ['id' => $class_id])->row();
        
        $quiz = $this->db->select('total_score')
                         ->from('user_quiz')
                         ->where('user_id', $user_id)
                         ->where('status', 'completed')
                         ->order_by('completed_at', 'DESC')
                         ->get()->row();
        
        $score = $quiz ? $quiz->total_score : 0;
        
        // Cek template custom
        $template = $this->db->get_where('certificates_template', ['id' => 1])->row();
        
        $data = [
            'student_name' => $student->username,
            'class_name' => $class->title,
            'score' => $score,
            'template' => $template ? $template->file_path : null
        ];
        
        $this->load->view('backend/certificates/template', $data);
    }

    public function upload_template() {
        $config['upload_path']   = './application/uploads/certificates/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('template')) {
            $data = ['file_path' => $this->upload->data('file_name')];
            $this->db->replace('certificates_template', array_merge(['id' => 1], $data));
            $this->session->set_flashdata('message', 'Template berhasil diupload');
        }
        redirect('admin/certificate_controller');
    }
}
