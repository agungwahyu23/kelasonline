<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_auth extends CI_Model {

    public function register($username, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $data = [
            'username' => $username,
            'password' => $hashed_password
        ];
        return $this->db->insert('users', $data);
    }

    public function get_user($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    public function get_by_verification_token($token)
    {
        return $this->db
            ->where('email_verification_token', $token)
            ->where('is_active', 0)
            ->get($this->table)
            ->row();
    }

    public function verify_email($userId)
    {
        return $this->db
            ->where('id', $userId)
            ->where('is_active', 0)
            ->update($this->table, [
                'is_active' => 1,
                'email_verified_at' => date('Y-m-d H:i:s'),
                'email_verification_token' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    }
}
?>
