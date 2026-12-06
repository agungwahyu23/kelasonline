<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Live_chat_controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('custom');
        $this->load->library('session');
        check_not_login();
        
        // Check role: hanya admin, master, superadmin yang bisa akses
        $role_name = strtolower((string) $this->session->userdata('role_name'));
        $allowed_roles = ['master', 'admin', 'superadmin'];
        
        if (!in_array($role_name, $allowed_roles, true)) {
            redirect('dashboard');
        }
        
        $this->load->model('Live_chat_model');
        $this->load->model('m_crud');
    }

    public function loadContent($page, $data = []) {
        $this->load->view('backend/partials/head', $data);
        $this->load->view('backend/partials/navbar', $data);
        $this->load->view('backend/partials/sidebar', $data);
        $this->load->view('backend/partials/js', $data);
        $this->load->view($page, $data);
        $this->load->view('backend/partials/footer', $data);
    }

    /**
     * List pending chats
     */
    public function index() {
        $data['pending_chats'] = $this->Live_chat_model->get_pending_chats();
        $data['open_chats'] = $this->Live_chat_model->get_open_chats();
        $data['unread_count'] = $this->Live_chat_model->get_unread_count_for_admin();
        
        $this->loadContent('backend/live_chat/index', $data);
    }

    /**
     * Chat detail dan reply
     */
    public function chat($chat_id) {
        $user_id = $this->session->userdata('user_id');
        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        if (!$chat) {
            $this->session->set_flashdata('error', 'Chat tidak ditemukan');
            redirect('admin/live_chat_controller');
            return;
        }

        // Accept chat jika belum di-accept
        if ($chat->status == 'pending') {
            $this->Live_chat_model->accept_chat($chat_id, $user_id);
        }

        // Mark as read
        $this->Live_chat_model->mark_messages_read($chat_id);

        $data['chat'] = $chat;
        $this->loadContent('backend/live_chat/chat', $data);
    }

    /**
     * Accept chat (manual button dari admin)
     */
    public function accept_chat() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $chat_id = (int) $this->input->post('chat_id');
        $admin_id = $this->session->userdata('user_id');

        $chat = $this->Live_chat_model->get_chat_by_id($chat_id);
        if (!$chat) {
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        if ($this->Live_chat_model->accept_chat($chat_id, $admin_id)) {
            return $this->json_response([
                'success' => true,
                'message' => 'Chat diterima'
            ]);
        } else {
            return $this->json_response([
                'success' => false,
                'message' => 'Gagal menerima chat'
            ], 500);
        }
    }

    /**
     * Send reply message
     */
    public function send_reply() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        ob_start();
        
        $chat_id = (int) $this->input->post('chat_id');
        $message = trim($this->input->post('message', TRUE));
        $admin_id = $this->session->userdata('user_id');

        if (empty($message)) {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong'
            ], 400);
        }

        $chat = $this->Live_chat_model->get_chat_by_id($chat_id);
        if (!$chat) {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        // Add message
        $msg_id = $this->Live_chat_model->add_message($chat_id, $admin_id, 'admin', $message);

        if ($msg_id) {
            // Send notification to student (hanya jika login user, bukan guest)
            if (!empty($chat->user_id)) {
                $this->send_notification_to_student($chat->user_id, 'Admin telah membalas pertanyaan Anda', 'admin/live_chat_controller/chat/' . $chat_id);
            }

            ob_end_clean();
            return $this->json_response([
                'success' => true,
                'message' => 'Pesan terkirim',
                'message_id' => $msg_id
            ]);
        } else {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Gagal mengirim pesan'
            ], 500);
        }
    }

    /**
     * Close chat
     */
    public function close_chat($chat_id) {
        $chat = $this->Live_chat_model->get_chat_by_id($chat_id);

        if (!$chat) {
            $this->session->set_flashdata('error', 'Chat tidak ditemukan');
            redirect('admin/live_chat_controller');
            return;
        }

        $this->Live_chat_model->close_chat($chat_id);
        $this->session->set_flashdata('success', 'Chat ditutup');
        redirect('admin/live_chat_controller');
    }

    /**
     * Send chat archive to email (admin action)
     */
    public function send_archive($chat_id) {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $chat_id = (int) $chat_id;
        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        if (!$chat) {
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        // Send archive email
        if ($this->send_chat_archive_email($chat)) {
            return $this->json_response([
                'success' => true,
                'message' => 'Arsip chat berhasil dikirim ke email'
            ]);
        } else {
            return $this->json_response([
                'success' => false,
                'message' => 'Gagal mengirim arsip chat'
            ], 500);
        }
    }

    /**
     * Send chat archive email
     */
    private function send_chat_archive_email($chat) {
        $recipient_email = $chat->student_email ?? $chat->guest_email;
        $recipient_name = $chat->student_name ?? $chat->guest_name;

        if (empty($recipient_email)) {
            log_message('error', 'Archive email skipped: no recipient email for chat ' . $chat->id);
            return false;
        }

        $this->config->load('email');
        $from = $this->config->item('smtp_user');

        if (empty($from) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'Archive email skipped: smtp_user tidak valid/kosong.');
            return false;
        }

        ob_start();
        try {
            $this->load->library('email');

            $this->email->from($from, 'Live Chat System');
            $this->email->to($recipient_email);
            $this->email->subject('Arsip Chat - ' . htmlspecialchars($chat->subject));

            $email_body = $this->build_chat_archive_html($chat);

            $this->email->message($email_body);
            $this->email->send();

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'Archive email error: ' . $e->getMessage());
            return false;
        }
        ob_end_clean();
    }

    /**
     * Build HTML email untuk chat archive
     */
    private function build_chat_archive_html($chat) {
        $html = '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; color: #333; line-height: 1.6; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
                .header h2 { margin: 0 0 10px 0; color: #333; }
                .info { font-size: 13px; color: #666; }
                .messages { background: white; border: 1px solid #e0e0e0; border-radius: 5px; padding: 20px; margin-bottom: 20px; }
                .message { margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; }
                .message:last-child { border-bottom: none; margin-bottom: 0; }
                .message-from { font-weight: bold; color: #667eea; font-size: 12px; margin-bottom: 5px; }
                .message-time { font-size: 11px; color: #999; margin-bottom: 8px; }
                .message-text { color: #333; word-wrap: break-word; }
                .admin-message .message-from { color: #17a2b8; }
                .footer { text-align: center; font-size: 12px; color: #999; margin-top: 20px; border-top: 1px solid #e0e0e0; padding-top: 15px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>' . htmlspecialchars($chat->subject) . '</h2>
                    <div class="info">
                        <p><strong>Status:</strong> ' . ucfirst($chat->status) . '</p>
                        <p><strong>Tanggal:</strong> ' . date('d-m-Y H:i', strtotime($chat->created_at)) . '</p>
                        <p><strong>Ditutup:</strong> ' . ($chat->closed_at ? date('d-m-Y H:i', strtotime($chat->closed_at)) : '-') . '</p>
                    </div>
                </div>

                <div class="messages">
                    <h3 style="margin-top: 0;">Riwayat Chat</h3>';

        if (!empty($chat->messages)) {
            foreach ($chat->messages as $msg) {
                $is_admin = $msg->sender_type === 'admin';
                $sender_name = $is_admin ? 'Admin' : htmlspecialchars($chat->guest_name ?? $chat->student_name);
                $time = date('d-m-Y H:i', strtotime($msg->created_at));

                $html .= '
                    <div class="message ' . ($is_admin ? 'admin-message' : '') . '">
                        <div class="message-from">' . $sender_name . '</div>
                        <div class="message-time">' . $time . '</div>
                        <div class="message-text">' . nl2br(htmlspecialchars($msg->message)) . '</div>
                    </div>';
            }
        } else {
            $html .= '<p style="color: #999; text-align: center;">Tidak ada pesan</p>';
        }

        $html .= '
                </div>

                <div class="footer">
                    <p>Arsip chat dari Foreneco Learning Platform</p>
                    <p>' . date('d-m-Y H:i:s') . '</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Send notification to student
     */
    private function send_notification_to_student($user_id, $message, $url = '') {
        $this->load->model('Notification_model');
        
        $data = [
            'user_id' => (int) $user_id,
            'title' => 'Balasan dari Admin',
            'message' => $message,
            'type' => 'info',
            'url' => $url ? base_url($url) : NULL,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->Notification_model->create($data);
    }

    /**
     * JSON response helper
     */
    private function json_response(array $data, int $statusCode = 200) {
        return $this->output
            ->set_status_header($statusCode)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}
