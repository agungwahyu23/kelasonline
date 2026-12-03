<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_controller extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('custom');
        $this->load->library('session');
        check_not_login();
        
        $this->load->model('m_crud');
        $this->load->model('Notification_model');
    }

    public function loadContent($page, $data = []) {
        $this->load->view('backend/partials/head', $data);
        $this->load->view('backend/partials/navbar', $data);
        $this->load->view('backend/partials/sidebar', $data);
        $this->load->view('backend/partials/js', $data);
        $this->load->view($page, $data);
        $this->load->view('backend/partials/footer', $data);
    }

    public function index() {
        // Check role: hanya admin, master, superadmin bisa kirim notif
        $role_name = strtolower((string) $this->session->userdata('role_name'));
        $is_admin = in_array($role_name, ['master', 'admin', 'superadmin'], true);
        
        $data['is_admin'] = $is_admin;
        $data['user_id'] = $this->session->userdata('user_id');
        
        if ($is_admin) {
            $data['students'] = $this->db->select('id, name, username, email')
                                         ->from('users')
                                         ->where('role_id', 1)
                                         ->order_by('name', 'ASC')
                                         ->get()->result();
            $data['notifications'] = $this->db->order_by('created_at', 'DESC')
                                              ->limit(50)
                                              ->get('notifications')
                                              ->result();
        } else {
            // Siswa hanya lihat notif punya mereka
            $data['notifications'] = $this->Notification_model->get_notifications($data['user_id'], 50);
        }
        
        $this->loadContent('backend/notifications/index', $data);
    }

    public function send() {
        // Check role: hanya admin, master, superadmin yang bisa kirim
        $role_name = strtolower((string) $this->session->userdata('role_name'));
        if (!in_array($role_name, ['master', 'admin', 'superadmin'], true)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses untuk mengirim notifikasi');
            redirect('admin/notification_controller');
            return;
        }
        
        $recipient = $this->input->post('recipient'); // 'all' or user_id
        $title = trim($this->input->post('title', TRUE));
        $message = trim($this->input->post('message'));
        $url = trim($this->input->post('url', TRUE));

        if (empty($title) || empty($message)) {
            $this->session->set_flashdata('error', 'Judul dan pesan wajib diisi');
            redirect('admin/notification_controller');
            return;
        }

        $data = [
            'title' => $title,
            'message' => $message,
            'type' => 'info',
            'url' => $url ? $url : NULL,
            'is_read' => 0,
        ];

        if ($recipient === 'all') {
            $students = $this->db->select('id')->from('users')->where('role_id', 1)->get()->result();
            $batch = [];
            foreach ($students as $s) {
                $row = $data;
                $row['user_id'] = (int) $s->id;
                $row['created_at'] = date('Y-m-d H:i:s');
                $batch[] = $row;
            }
            if (!empty($batch)) {
                $this->db->insert_batch('notifications', $batch);
            }
            $this->session->set_flashdata('success', 'Notifikasi berhasil dikirim ke semua siswa');
        } else {
            $data['user_id'] = (int) $recipient;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('notifications', $data);
            $this->session->set_flashdata('success', 'Notifikasi berhasil dikirim');
        }

        redirect('admin/notification_controller');
    }

    public function detail($notif_id) {
        $user_id = $this->session->userdata('user_id');
        $role_name = strtolower((string) $this->session->userdata('role_name'));
        $is_admin = in_array($role_name, ['master', 'admin', 'superadmin'], true);

        // Get notification
        $notif = $this->db->where('id', $notif_id)->get('notifications')->row();

        if (!$notif) {
            $this->session->set_flashdata('error', 'Notifikasi tidak ditemukan');
            redirect('admin/notification_controller');
            return;
        }

        // Security: siswa hanya bisa lihat notif punya mereka
        if (!$is_admin && $notif->user_id != $user_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke notifikasi ini');
            redirect('admin/notification_controller');
            return;
        }

        // Mark as read
        $this->Notification_model->mark_as_read($notif_id, $notif->user_id);

        $data['notification'] = $notif;
        $data['is_admin'] = $is_admin;
        $this->loadContent('backend/notifications/detail', $data);
    }
}
