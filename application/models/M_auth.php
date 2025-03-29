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
}
?>
