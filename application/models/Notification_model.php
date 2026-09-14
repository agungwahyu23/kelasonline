<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Ambil notifikasi untuk user tertentu (limit untuk dropdown)
    public function get_notifications($user_id, $limit = 5) {
        return $this->db->select('*')
                        // ->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get('notifications')
                        ->result();
    }

    // Hitung jumlah notifikasi belum dibaca
    public function count_unread($user_id) {
        return $this->db->where('is_read', 0)
                        // ->where('user_id', $user_id)
                        ->count_all_results('notifications');
    }

    // Tandai satu notifikasi sebagai sudah dibaca
    public function mark_as_read($id, $user_id) {
        return $this->db->where('id', $id)
                        // ->where('user_id', $user_id) // Keamanan: pastikan milik user tersebut
                        ->update('notifications', ['is_read' => 1]);
    }

    // Tandai semua notifikasi sebagai sudah dibaca
    public function mark_all_as_read($user_id) {
        return $this->db->where('is_read', 0)
                        // ->where('user_id', $user_id)
                        ->update('notifications', ['is_read' => 1]);
    }

    /**
     * Buat notifikasi ke seluruh user dengan role tertentu.
     * Digunakan untuk trigger approval / persetujuan master/superadmin.
     */
    public function create_for_roles($data, $roles = ['master', 'superadmin']) {
        $roles = array_map('strtolower', (array) $roles);

        $this->db->select('users.id');
        $this->db->from('users');
        $this->db->join('user_roles', 'user_roles.user_id = users.id', 'inner');
        $this->db->join('roles', 'roles.id = user_roles.role_id', 'inner');
        $this->db->where("LOWER(roles.name) IN ('" . implode("','", $roles) . "')", null, false);
        $users = $this->db->get()->result();

        if (empty($users)) {
            return false;
        }

        $notifications = [];
        foreach ($users as $user) {
            $notification = $data;
            $notification['user_id'] = (int) $user->id;
            $notification['created_at'] = date('Y-m-d H:i:s');
            $notifications[] = $notification;
        }

        return $this->db->insert_batch('notifications', $notifications);
    }

    // Helper: Membuat notifikasi baru (dipanggil dari controller/model lain)
    public function create($data) {
        return $this->db->insert('notifications', $data);
    }
}