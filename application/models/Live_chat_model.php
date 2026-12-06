<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Live_chat_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Create new live chat session (student atau guest)
     */
    public function create_chat($subject, $initial_message, $user_id = null, $guest_name = null, $guest_email = null) {
        $data = [
            'subject' => $subject,
            'initial_message' => $initial_message,
            'status' => 'pending',
            'is_read_by_admin' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($user_id) {
            $data['user_id'] = (int) $user_id;
        } else {
            $data['user_id'] = null;
            $data['guest_name'] = $guest_name;
            $data['guest_email'] = $guest_email;
        }

        $this->db->insert('live_chats', $data);
        $chat_id = $this->db->insert_id();

        // JANGAN simpan initial_message sebagai message pertama
        // Initial_message hanya untuk history/reference, bukan untuk tampil di chat

        return $chat_id;
    }

    /**
     * Get all pending chats for admin
     */
    public function get_pending_chats() {
        return $this->db
            ->select('lc.*, 
                COALESCE(u.name, lc.guest_name) as student_name, 
                COALESCE(u.email, lc.guest_email) as student_email,
                CASE WHEN lc.user_id IS NOT NULL THEN "Student" ELSE "Guest" END as sender_type', FALSE)
            ->from('live_chats lc')
            ->join('users u', 'u.id = lc.user_id', 'left')
            ->where('lc.status', 'pending')
            ->order_by('lc.created_at', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Get all open chats for admin
     */
    public function get_open_chats() {
        return $this->db
            ->select('lc.*, 
                COALESCE(u.name, lc.guest_name) as student_name, 
                COALESCE(u.email, lc.guest_email) as student_email,
                a.name as admin_name,
                CASE WHEN lc.user_id IS NOT NULL THEN "Student" ELSE "Guest" END as sender_type', FALSE)
            ->from('live_chats lc')
            ->join('users u', 'u.id = lc.user_id', 'left')
            ->join('users a', 'a.id = lc.admin_id', 'left')
            ->where('lc.status', 'open')
            ->order_by('lc.updated_at', 'DESC')
            ->get()
            ->result();
    }

    /**
     * Get chat detail with messages
     */
    public function get_chat_detail($chat_id) {
        $chat = $this->db
            ->select('lc.*, 
                COALESCE(u.name, lc.guest_name) as student_name, 
                COALESCE(u.email, lc.guest_email) as student_email,
                a.name as admin_name,
                CASE WHEN lc.user_id IS NOT NULL THEN "Student" ELSE "Guest" END as sender_type', FALSE)
            ->from('live_chats lc')
            ->join('users u', 'u.id = lc.user_id', 'left')
            ->join('users a', 'a.id = lc.admin_id', 'left')
            ->where('lc.id', $chat_id)
            ->get()
            ->row();

        if ($chat) {
            $messages = $this->db
                ->select('lcm.*, COALESCE(u.name, "Guest") as sender_name', FALSE)
                ->from('live_chat_messages lcm')
                ->join('users u', 'u.id = lcm.sender_id', 'left')
                ->where('lcm.chat_id', $chat_id)
                ->order_by('lcm.created_at', 'ASC')
                ->get()
                ->result();
            $chat->messages = $messages;
        }

        return $chat;
    }

    /**
     * Add message to chat
     */
    public function add_message($chat_id, $sender_id, $sender_type, $message, $is_guest = false) {
        $data = [
            'chat_id' => (int) $chat_id,
            'sender_id' => $sender_id ? (int) $sender_id : null,
            'sender_type' => $sender_type,
            'guest_sender' => $is_guest ? 1 : 0,
            'message' => $message,
            'is_read' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $this->db->insert('live_chat_messages', $data);
        
        // Update chat updated_at
        $this->db->where('id', $chat_id)->update('live_chats', [
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return $this->db->insert_id();
    }

    /**
     * Accept chat by admin
     */
    public function accept_chat($chat_id, $admin_id) {
        return $this->db
            ->where('id', $chat_id)
            ->update('live_chats', [
                'admin_id' => (int) $admin_id,
                'status' => 'open',
                'is_read_by_admin' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    /**
     * Close chat
     */
    public function close_chat($chat_id) {
        return $this->db
            ->where('id', $chat_id)
            ->update('live_chats', [
                'status' => 'closed',
                'closed_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }

    /**
     * Mark messages as read
     */
    public function mark_messages_read($chat_id) {
        return $this->db
            ->where('chat_id', $chat_id)
            ->where('is_read', 0)
            ->update('live_chat_messages', [
                'is_read' => 1,
            ]);
    }

    /**
     * Get unread count for admin
     */
    public function get_unread_count_for_admin() {
        return $this->db
            ->where('status', 'pending')
            ->where('is_read_by_admin', 0)
            ->count_all_results('live_chats');
    }

    /**
     * Get chat by ID
     */
    public function get_chat_by_id($chat_id) {
        return $this->db
            ->where('id', $chat_id)
            ->get('live_chats')
            ->row();
    }
}
