<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_certificates extends CI_Model {

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get all templates
     */
    public function get_templates($is_active = TRUE)
    {
        $this->db->from('certificates_template');
        if ($is_active) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by('is_default', 'DESC');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get template by ID
     */
    public function get_template($template_id)
    {
        return $this->db->get_where('certificates_template', ['id' => $template_id])->row();
    }

    /**
     * Get default template
     */
    public function get_default_template()
    {
        return $this->db->get_where('certificates_template', ['is_default' => 1, 'is_active' => 1])->row();
    }

    /**
     * Save template
     */
    public function save_template($data)
    {
        if (isset($data['id']) && $data['id']) {
            $this->db->where('id', $data['id']);
            return $this->db->update('certificates_template', $data);
        } else {
            return $this->db->insert('certificates_template', $data);
        }
    }

    /**
     * Delete template
     */
    public function delete_template($template_id)
    {
        // Don't delete if it's default
        $template = $this->get_template($template_id);
        if ($template && $template->is_default) {
            return FALSE;
        }
        return $this->db->delete('certificates_template', ['id' => $template_id]);
    }

    /**
     * Set as default template
     */
    public function set_default_template($template_id)
    {
        // Remove default from others
        $this->db->update('certificates_template', ['is_default' => 0]);
        
        // Set this as default
        $this->db->where('id', $template_id);
        return $this->db->update('certificates_template', ['is_default' => 1]);
    }

    /**
     * Get certificates with related data
     */
    public function get_certificates($user_id = NULL, $class_id = NULL)
    {
        $this->db->select('c.*, u.name as student_name, u.email, cl.title as class_name, t.name as template_name');
        $this->db->from('certificates c');
        $this->db->join('users u', 'u.id = c.user_id', 'left');
        $this->db->join('classes cl', 'cl.id = c.class_id', 'left');
        $this->db->join('certificates_template t', 't.id = c.template_id', 'left');
        
        if ($user_id) {
            $this->db->where('c.user_id', $user_id);
        }
        if ($class_id) {
            $this->db->where('c.class_id', $class_id);
        }
        
        $this->db->order_by('c.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Generate certificate
     */
    public function generate_certificate($user_id, $class_id, $score)
    {
        $template = $this->get_default_template();
        $cert_code = 'CERT-' . date('YmdHis') . '-' . $user_id;

        $data = array(
            'user_id' => $user_id,
            'class_id' => $class_id,
            'certificate_code' => $cert_code,
            'score' => $score,
            'template_id' => $template ? $template->id : 1,
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->db->insert('certificates', $data);
        return $this->db->insert_id();
    }

    /**
     * Get user score for class
     */
    public function get_user_score($user_id, $class_id)
    {
        $this->db->select('uq.total_score, uq.percentage, uq.is_passed');
        $this->db->from('user_quiz uq');
        $this->db->join('quiz q', 'q.id = uq.quiz_id', 'left');
        $this->db->join('sections s', 's.id = q.section_id', 'left');
        $this->db->where('uq.user_id', $user_id);
        $this->db->where('s.class_id', $class_id);
        $this->db->where('uq.status', 'completed');
        $this->db->order_by('uq.completed_at', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row();
    }

    /**
     * Parse template dengan data
     */
    public function parse_template($template_html, $student_name, $class_name, $score, $certificate_code)
    {
        $html = str_replace('{{STUDENT_NAME}}', $student_name, $template_html);
        $html = str_replace('{{CLASS_NAME}}', $class_name, $html);
        $html = str_replace('{{SCORE}}', $score, $html);
        $html = str_replace('{{CERTIFICATE_CODE}}', $certificate_code, $html);
        $html = str_replace('{{DATE}}', date('d-m-Y'), $html);
        
        return $html;
    }

    /**
     * Get default template HTML untuk form
     */
    public function get_default_template_html()
    {
        return '<div style="border: 5px solid gold; padding: 40px; text-align: center; font-family: Arial, sans-serif; background-color: #f5f5dc; min-height: 600px; display: flex; flex-direction: column; justify-content: center;">
            <h1 style="color: #333; font-size: 48px; margin-bottom: 20px;">SERTIFIKAT</h1>
            <p style="color: #666; font-size: 16px; margin: 10px 0;">Diberikan kepada</p>
            <h2 style="color: #0066cc; font-size: 36px; margin: 20px 0; text-transform: uppercase;">{{STUDENT_NAME}}</h2>
            <p style="color: #666; font-size: 16px; margin: 20px 0;">Telah berhasil menyelesaikan kelas</p>
            <h3 style="color: #0066cc; font-size: 28px; margin: 20px 0;">{{CLASS_NAME}}</h3>
            <p style="color: #666; font-size: 14px; margin: 20px 0;">dengan nilai: <strong>{{SCORE}}/100</strong></p>
            <p style="color: #666; font-size: 12px; margin-top: 40px;">Tanggal: {{DATE}}</p>
            <p style="color: #666; font-size: 12px;">Nomor Sertifikat: {{CERTIFICATE_CODE}}</p>
        </div>';
    }
}
?>