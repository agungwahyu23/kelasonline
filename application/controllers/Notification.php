<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Notification_model');
        $this->load->library('session');

        $allowed_roles = ['master', 'admin', 'superadmin'];
        $role_name = strtolower((string) $this->session->userdata('role_name'));

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }

        if (!in_array($role_name, $allowed_roles, true)) {
            if ($this->input->is_ajax_request()) {
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status' => 'error',
                        'message' => 'forbidden'
                    ]));
                return;
            }

            redirect('dashboard');
        }
    }

    // Endpoint AJAX: Ambil list notifikasi & count
    public function get_list() {
        $user_id = $this->session->userdata('user_id');
        $notifications = $this->Notification_model->get_notifications($user_id);
        $unread_count = $this->Notification_model->count_unread($user_id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'unread_count' => $unread_count,
                'data' => $notifications
            ]));
    }

    // Endpoint AJAX: Tandai semua sudah dibaca
    public function mark_all_read() {
        $user_id = $this->session->userdata('user_id');
        $this->Notification_model->mark_all_as_read($user_id);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'success']));
    }

    // Trik Redirect: Tandai 1 notif dibaca, lalu redirect ke URL tujuan
    public function redirect($id) {
        $user_id = $this->session->userdata('user_id');
        $notif = $this->db->where('id', $id)->where('user_id', $user_id)->get('notifications')->row();

        if ($notif) {
            $this->Notification_model->mark_as_read($id, $user_id);
            redirect($notif->url); // Redirect ke halaman detail
        } else {
            redirect('/'); // Fallback
        }
    }
}