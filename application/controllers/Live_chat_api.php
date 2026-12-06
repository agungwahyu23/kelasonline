<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Live_chat_api extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Live_chat_model');
        $this->load->helper('custom');
    }

    /**
     * Student/Guest request chat dengan admin
     */
    public function request_chat() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $user_id = $this->session->userdata('user_id');
        $subject = trim($this->input->post('subject', TRUE));
        $message = trim($this->input->post('message', TRUE));
        $guest_name = trim($this->input->post('guest_name', TRUE));
        $guest_email = trim($this->input->post('guest_email', TRUE));

        if (empty($subject) || empty($message)) {
            return $this->json_response([
                'success' => false,
                'message' => 'Subjek dan pesan tidak boleh kosong'
            ], 400);
        }

        // Validasi guest data jika tidak login
        if (!$user_id) {
            if (empty($guest_name) || empty($guest_email)) {
                return $this->json_response([
                    'success' => false,
                    'message' => 'Nama dan email harus diisi'
                ], 400);
            }

            if (!filter_var($guest_email, FILTER_VALIDATE_EMAIL)) {
                return $this->json_response([
                    'success' => false,
                    'message' => 'Format email tidak valid'
                ], 400);
            }

            // Create chat untuk guest
            $chat_id = $this->Live_chat_model->create_chat($subject, $message, null, $guest_name, $guest_email);
        } else {
            // Create chat untuk student
            $chat_id = $this->Live_chat_model->create_chat($subject, $message, $user_id);
        }

        if ($chat_id) {
            // Send email notification ke admin
            if ($user_id) {
                $this->send_email_to_admin($user_id, $subject, $message, $chat_id, false);
            } else {
                $this->send_email_to_admin(null, $subject, $message, $chat_id, true, $guest_name, $guest_email);
            }

            // Store chat_id di session untuk guest
            if (!$user_id) {
                $guest_chats = $this->session->userdata('guest_chats') ?? [];
                $guest_chats[] = $chat_id;
                $this->session->set_userdata('guest_chats', $guest_chats);
            }

            return $this->json_response([
                'success' => true,
                'message' => 'Permintaan chat berhasil dikirim. Admin akan segera merespon.',
                'chat_id' => $chat_id
            ]);
        } else {
            return $this->json_response([
                'success' => false,
                'message' => 'Gagal membuat permintaan chat'
            ], 500);
        }
    }

    /**
     * Student send message di live chat
     */
    public function send_message() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        if (!$this->session->userdata('user_id')) {
            return $this->json_response([
                'success' => false,
                'message' => 'Anda harus login'
            ], 401);
        }

        $user_id = $this->session->userdata('user_id');
        $chat_id = (int) $this->input->post('chat_id');
        $message = trim($this->input->post('message', TRUE));

        if (empty($message)) {
            return $this->json_response([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong'
            ], 400);
        }

        // Validasi chat ownership
        $chat = $this->Live_chat_model->get_chat_by_id($chat_id);
        if (!$chat || $chat->user_id != $user_id) {
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        // Add message
        $msg_id = $this->Live_chat_model->add_message($chat_id, $user_id, 'student', $message);

        if ($msg_id) {
            return $this->json_response([
                'success' => true,
                'message' => 'Pesan terkirim',
                'message_id' => $msg_id
            ]);
        } else {
            return $this->json_response([
                'success' => false,
                'message' => 'Gagal mengirim pesan'
            ], 500);
        }
    }

    /**
     * Get chat detail student
     */
    public function get_chat($chat_id) {
        if (!$this->session->userdata('user_id')) {
            return $this->json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $user_id = $this->session->userdata('user_id');
        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        if (!$chat || $chat->user_id != $user_id) {
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        return $this->json_response([
            'success' => true,
            'data' => $chat
        ]);
    }

    /**
     * Get chat detail untuk guest (via chat_id dari session)
     */
    public function get_guest_chat($chat_id) {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $chat_id = (int) $chat_id;
        $guest_chats = $this->session->userdata('guest_chats') ?? [];

        // Validasi guest_chats punya akses ke chat_id ini
        if (!in_array($chat_id, $guest_chats)) {
            return $this->json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        if (!$chat || !empty($chat->user_id)) {
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        return $this->json_response([
            'success' => true,
            'data' => $chat
        ]);
    }

    /**
     * Send message dari guest
     */
    public function send_guest_message() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        ob_start();

        $chat_id = (int) $this->input->post('chat_id');
        $message = trim($this->input->post('message', TRUE));

        if (empty($message)) {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Pesan tidak boleh kosong'
            ], 400);
        }

        $guest_chats = $this->session->userdata('guest_chats') ?? [];

        // Validasi guest_chats punya akses ke chat_id ini
        if (!in_array($chat_id, $guest_chats)) {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $chat = $this->Live_chat_model->get_chat_by_id($chat_id);
        if (!$chat || !empty($chat->user_id)) {
            ob_end_clean();
            return $this->json_response([
                'success' => false,
                'message' => 'Chat tidak ditemukan'
            ], 404);
        }

        // Add message - guest_sender = 1, sender_id = null
        $msg_id = $this->Live_chat_model->add_message($chat_id, null, 'student', $message, true);

        if ($msg_id) {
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
     * Send chat archive ke email (guest request)
     */
    public function send_guest_archive() {
        if (!$this->input->is_ajax_request()) {
            show_404();
            return;
        }

        $chat_id = (int) $this->input->post('chat_id');
        $guest_chats = $this->session->userdata('guest_chats') ?? [];

        // Validasi guest_chats punya akses ke chat_id ini
        if (!in_array($chat_id, $guest_chats)) {
            return $this->json_response([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        if (!$chat || !empty($chat->user_id)) {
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
     * Send email notification ke admin
     */
    private function send_email_to_admin($user_id, $subject, $message, $chat_id, $is_guest = false, $guest_name = '', $guest_email = '') {
        $this->load->model('m_crud');

        // Muat config email ke global config supaya smtp_user tersedia
        $this->config->load('email');

        // Get student/guest info
        if (!$is_guest) {
            $student = $this->m_crud->getData('users', ['get_by_id' => $user_id])->row();
            if (!$student) return;
            $sender_name = $student->name;
            $sender_email = $student->email;
        } else {
            $sender_name = $guest_name;
            $sender_email = $guest_email;
        }

        // Get admin email
        $admin = $this->db
            ->select('users.email, users.name')
            ->from('users')
            ->join('user_roles', 'user_roles.user_id = users.id')
            ->join('roles', 'roles.id = user_roles.role_id')
            ->where_in('roles.name', ['master', 'admin'])
            ->limit(1)
            ->get()
            ->row();

        if (!$admin || empty($admin->email)) return;

        // Sender harus email valid, kalau tidak skip (cegah from(null) warning)
        $from = $this->config->item('smtp_user');
        if (empty($from) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'Live chat email skipped: smtp_user tidak valid/kosong.');
            return;
        }

        // Tangkap output/warning dari library email agar tidak merusak JSON response
        ob_start();
        try {
            $this->load->library('email');

            $this->email->from($from, 'Live Chat System');
            $this->email->to($admin->email);
            $this->email->subject('Ada Pertanyaan Baru' . ($is_guest ? ' dari Guest' : ' dari Student') . ': ' . $subject);

            $email_body = '
            <h2>Pertanyaan Baru' . ($is_guest ? ' dari Guest' : ' dari Student') . '</h2>
            <p><strong>Dari:</strong> ' . htmlspecialchars($sender_name) . ' (' . htmlspecialchars($sender_email) . ')</p>
            <p><strong>Subjek:</strong> ' . htmlspecialchars($subject) . '</p>
            <hr>
            <h3>Pertanyaan:</h3>
            <p>' . nl2br(htmlspecialchars($message)) . '</p>
            <hr>
            <p><a href="' . base_url('admin/live_chat_controller/chat/' . $chat_id) . '" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Lihat Chat</a></p>
            ';

            $this->email->message($email_body);
            $this->email->send();
        } catch (\Throwable $e) {
            log_message('error', 'Live chat email error: ' . $e->getMessage());
        }
        $debug = ob_get_clean();
        if (!empty($debug)) {
            log_message('error', 'Live chat email debug output: ' . trim($debug));
        }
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
