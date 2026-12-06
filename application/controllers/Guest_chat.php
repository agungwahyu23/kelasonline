<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guest_chat extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->model('Live_chat_model');
    }

    /**
     * Display guest chat page
     */
    public function index($chat_id) {
        $chat_id = (int) $chat_id;
        $guest_chats = $this->session->userdata('guest_chats') ?? [];

        // Validasi guest punya akses ke chat_id ini
        if (!in_array($chat_id, $guest_chats)) {
            show_404();
            return;
        }

        $chat = $this->Live_chat_model->get_chat_detail($chat_id);

        // Validasi chat adalah guest chat
        if (!$chat || !empty($chat->user_id)) {
            show_404();
            return;
        }

        $data['chat'] = $chat;
        $this->load->view('frontend/guest_chat', $data);
    }
}
