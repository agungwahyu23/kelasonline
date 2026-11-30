<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificate_controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('custom');
        check_not_login();
        $this->load->model('m_crud');
        $this->load->model('M_certificates');
    }

    public function loadContent($page, $data = []) 
    {
        $this->load->view('backend/partials/head', $data);
        $this->load->view('backend/partials/navbar', $data);
        $this->load->view('backend/partials/sidebar', $data);
        $this->load->view('backend/partials/js', $data);
        $this->load->view($page, $data);
        $this->load->view('backend/partials/footer', $data);
    }

    /**
     * List sertifikat yang sudah dibuat
     */
    public function index() {
        $data['certificates'] = $this->M_certificates->get_certificates();
        $data['templates'] = $this->M_certificates->get_templates();
        $this->loadContent('backend/certificates/index', $data);
    }

    /**
     * Form generate certificate
     */
    public function generate() {
        $data['students'] = $this->db->select('u.id, u.name, u.username, u.email')
                                     ->from('users u')
                                     ->group_by('u.id')
                                     ->get()->result();
        $data['templates'] = $this->M_certificates->get_templates();
        $this->loadContent('backend/certificates/generate', $data);
    }

    /**
     * Get kelas untuk student via AJAX
     */
    public function get_student_classes($user_id) {
        $classes = $this->db->select('e.id, c.id as class_id, c.title')
                            ->from('enrollments e')
                            ->join('classes c', 'c.id = e.class_id')
                            ->where('e.user_id', $user_id)
                            ->where('e.status', 'complete')
                            ->get()->result();
        echo json_encode($classes);
    }

    /**
     * Generate certificate POST
     */
    public function generate_post() {
        $user_id = $this->input->post('user_id');
        $class_id = $this->input->post('class_id');
        $template_id = $this->input->post('template_id', TRUE);
        
        if (!$user_id || !$class_id) {
            $this->session->set_flashdata('error', 'User dan Kelas harus dipilih');
            redirect('admin/certificate_controller/generate');
            return;
        }

        $student = $this->db->get_where('users', ['id' => $user_id])->row();
        $class = $this->db->get_where('classes', ['id' => $class_id])->row();
        
        if (!$student || !$class) {
            $this->session->set_flashdata('error', 'Data siswa atau kelas tidak ditemukan');
            redirect('admin/certificate_controller/generate');
            return;
        }

        // Get score
        $score_data = $this->M_certificates->get_user_score($user_id, $class_id);
        $score = $score_data ? $score_data->total_score : 0;

        // Get template
        if ($template_id) {
            $template = $this->M_certificates->get_template($template_id);
        } else {
            $template = $this->M_certificates->get_default_template();
        }

        // Generate certificate
        $cert_id = $this->M_certificates->generate_certificate($user_id, $class_id, $score);
        $cert = $this->db->get_where('certificates', ['id' => $cert_id])->row();

        // Parse template
        $html = '';
        if ($template && !empty($template->file_path)) {
            $pdf_url = base_url('upload/certificates/' . $template->file_path);
            $html = '<div class="text-center">'
                  . '<embed src="' . $pdf_url . '" type="application/pdf" width="100%" height="700px" />'
                  . '<p class="mt-2"><a href="' . $pdf_url . '" target="_blank" class="btn btn-sm btn-outline-primary">Buka/Download PDF</a></p>'
                  . '</div>';
        } elseif ($template) {
            $html = $this->M_certificates->parse_template(
                $template->template_html,
                $student->name,
                $class->title,
                $score,
                $cert->certificate_code
            );
        }

        $data = [
            'student_name' => $student->name,
            'class_name' => $class->title,
            'score' => $score,
            'certificate_code' => $cert->certificate_code,
            'html' => $html,
            'template' => $template
        ];
        
        $this->loadContent('backend/certificates/preview', $data);
    }

    /**
     * View/Download certificate
     */
    public function download($cert_id) {
        $cert = $this->db->get_where('certificates', ['id' => $cert_id])->row();
        if (!$cert) {
            show_404();
            return;
        }

        $student = $this->db->get_where('users', ['id' => $cert->user_id])->row();
        $class = $this->db->get_where('classes', ['id' => $cert->class_id])->row();
        $template = $this->M_certificates->get_template($cert->template_id);

        $html = $this->M_certificates->parse_template(
            $template->template_html,
            $student->name,
            $class->title,
            $cert->score,
            $cert->certificate_code
        );

        $data = [
            'student_name' => $student->name,
            'class_name' => $class->title,
            'score' => $cert->score,
            'certificate_code' => $cert->certificate_code,
            'html' => $html,
            'template' => $template
        ];
        
        $this->loadContent('backend/certificates/preview', $data);
    }

    /**
     * Template Management - List
     */
    public function templates() {
        $data['templates'] = $this->M_certificates->get_templates(FALSE);
        $this->loadContent('backend/certificates/templates_list', $data);
    }

    /**
     * Template Management - Create/Edit form
     */
    public function template_form($template_id = NULL) {
        if ($template_id) {
            $data['template'] = $this->M_certificates->get_template($template_id);
        } else {
            $data['template'] = NULL;
        }
        $data['default_template_html'] = $this->M_certificates->get_default_template_html();
        $this->loadContent('backend/certificates/template_form', $data);
    }

    /**
     * Template Management - Save
     */
    public function template_save() {
        $template_id = $this->input->post('id');
        $name = $this->input->post('name', TRUE);
        $description = $this->input->post('description', TRUE);
        $template_html = $this->input->post('template_html');
        $is_active = $this->input->post('is_active') ? 1 : 0;

        $existing = $template_id ? $this->M_certificates->get_template($template_id) : null;

        $upload_dir = './upload/certificates/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, TRUE);
        }

        $file_path = $existing ? $existing->file_path : null;

        // Upload template PDF (opsional)
        if (!empty($_FILES['template_file']['name'])) {
            $config['upload_path']   = $upload_dir;
            $config['allowed_types'] = 'pdf';
            $config['max_size']      = 5120; // 5 MB
            $config['file_name']     = 'cert_template_' . date('ymd') . '_' . substr(md5(rand()), 0, 8);
            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('template_file')) {
                $upload_data = $this->upload->data();
                // hapus file lama bila ada
                if ($existing && $existing->file_path && file_exists($upload_dir . $existing->file_path)) {
                    @unlink($upload_dir . $existing->file_path);
                }
                $file_path = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Upload PDF gagal: ' . $this->upload->display_errors('', ''));
                redirect('admin/certificate_controller/templates');
                return;
            }
        }

        if (!$name) {
            $this->session->set_flashdata('error', 'Nama template wajib diisi');
            redirect('admin/certificate_controller/templates');
            return;
        }

        if (empty($template_html) && empty($file_path)) {
            $this->session->set_flashdata('error', 'Template HTML atau file PDF wajib diisi');
            redirect('admin/certificate_controller/templates');
            return;
        }

        $data = array(
            'name' => $name,
            'description' => $description,
            'template_html' => $template_html ? $template_html : ($existing ? $existing->template_html : ''),
            'is_active' => $is_active,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('user_id')
        );

        if ($file_path !== null) {
            $data['file_path'] = $file_path;
        }

        if ($template_id) {
            $data['id'] = $template_id;
        }

        if ($this->M_certificates->save_template($data)) {
            $this->session->set_flashdata('success', 'Template berhasil disimpan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan template');
        }

        redirect('admin/certificate_controller/templates');
    }

    /**
     * Template Management - Set as default
     */
    public function template_set_default($template_id) {
        if ($this->M_certificates->set_default_template($template_id)) {
            $this->session->set_flashdata('success', 'Template berhasil diatur sebagai default');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengatur template default');
        }
        redirect('admin/certificate_controller/templates');
    }

    /**
     * Template Management - Delete
     */
    public function template_delete($template_id) {
        if ($this->M_certificates->delete_template($template_id)) {
            $this->session->set_flashdata('success', 'Template berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Tidak bisa menghapus template default atau template tidak ditemukan');
        }
        redirect('admin/certificate_controller/templates');
    }

    /**
     * Assign sertifikat ke dashboard siswa
     */
    public function assign($cert_id) {
        $cert = $this->db->get_where('certificates', ['id' => $cert_id])->row();
        if (!$cert) {
            $this->session->set_flashdata('error', 'Sertifikat tidak ditemukan');
            redirect('admin/certificate_controller');
            return;
        }

        $this->db->where('id', $cert_id);
        $this->db->update('certificates', ['assigned_at' => date('Y-m-d H:i:s')]);
        $this->session->set_flashdata('success', 'Sertifikat berhasil di-assign ke dashboard siswa');
        redirect('admin/certificate_controller');
    }

    /**
     * Kirim sertifikat ke email siswa
     */
    public function send_email($cert_id) {
        $cert = $this->db->get_where('certificates', ['id' => $cert_id])->row();
        if (!$cert) {
            $this->session->set_flashdata('error', 'Sertifikat tidak ditemukan');
            redirect('admin/certificate_controller');
            return;
        }

        $student = $this->db->get_where('users', ['id' => $cert->user_id])->row();
        $class = $this->db->get_where('classes', ['id' => $cert->class_id])->row();

        if (!$student || !$student->email) {
            $this->session->set_flashdata('error', 'Email siswa tidak tersedia');
            redirect('admin/certificate_controller');
            return;
        }

        $this->load->library('email');
        $config['mailtype'] = 'html';
        $this->email->initialize($config);
        $this->email->from('admin@kelasonline.local', 'Kelasonline');
        $this->email->to($student->email);
        $this->email->subject('Sertifikat Kelas ' . ($class ? $class->title : ''));

        $link = site_url('certificate/view/' . $cert_id);
        $message = $this->load->view('frontend/emails/certificate', [
            'student_name' => $student->name,
            'class_name' => $class ? $class->title : '',
            'score' => $cert->score,
            'certificate_code' => $cert->certificate_code,
            'date' => date('d-m-Y', strtotime($cert->created_at)),
            'link' => $link,
        ], TRUE);
        $this->email->message($message);

        if ($this->email->send()) {
            $this->db->where('id', $cert_id);
            $this->db->update('certificates', ['emailed_at' => date('Y-m-d H:i:s')]);
            $this->session->set_flashdata('success', 'Sertifikat berhasil dikirim ke email siswa');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim email: ' . $this->email->print_debugger(['headers']));
        }

        redirect('admin/certificate_controller');
    }

    /**
     * Upload template PDF langsung
     */
    public function upload_template() {
        $name = $this->input->post('name', TRUE);
        $upload_dir = './upload/certificates/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, TRUE);
        }

        if (empty($_FILES['template_file']['name'])) {
            $this->session->set_flashdata('error', 'Pilih file PDF template terlebih dahulu');
            redirect('admin/certificate_controller/templates');
            return;
        }

        $config['upload_path']   = $upload_dir;
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5120;
        $config['file_name']     = 'cert_template_' . date('ymd') . '_' . substr(md5(rand()), 0, 8);
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('template_file')) {
            $this->session->set_flashdata('error', 'Upload PDF gagal: ' . $this->upload->display_errors('', ''));
            redirect('admin/certificate_controller/templates');
            return;
        }

        $upload_data = $this->upload->data();
        $data = array(
            'name' => $name ? $name : pathinfo($upload_data['file_name'], PATHINFO_FILENAME),
            'description' => 'Template PDF yang diupload',
            'file_path' => $upload_data['file_name'],
            'template_html' => '',
            'is_default' => 0,
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->session->userdata('user_id')
        );

        if ($this->db->insert('certificates_template', $data)) {
            $this->session->set_flashdata('success', 'Template PDF berhasil diupload');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan template PDF');
        }

        redirect('admin/certificate_controller/templates');
    }
}
