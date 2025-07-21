<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_crud extends CI_Model {

    // fungsi mengambil data dengan berbagai parameter
    public function getData($table, $param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select('*');
        $this->db->from($table);

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }

         // cek apakah terdapat parameter get_by_custom
        if (isset($param['get_by_custom']) && !is_null($param['get_by_custom'])) {
            $this->db->where($param['custom_param'], $param['get_by_custom']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        if (isset($param['get_by_custom2']) && isset($param['custom_param2'])) {
            $this->db->where($param['custom_param2'], $param['get_by_custom2']);
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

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

    public function input($table, $data) 
    {
        $this->db->insert($table,$data);    
    }

    // fungsi untuk update data pada database
    public function update($table, $data, $where) 
    {
        $this->db->where($where);
		$this->db->update($table,$data);
    }
    
    // fungsi untuk hapus data pada database
    public function delete($table, $where) 
    {
        $this->db->where($where);
		$this->db->delete($table);
    }

    public function add_batch($table, $data) {
		return $this->db->insert_batch($table, $data);
	}

    // fungsi mengambil data kelas dengan berbagai parameter
    public function getDataClasses($table, $param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select(
            'classes.*,
            categories.name as category_name'
        );
        $this->db->from($table);
        $this->db->join('categories', 'categories.id = classes.category_id', 'left');

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('id', $param['get_by_id']); //jika ya maka tambahkan klausa where berdasarkan id
        }

         // cek apakah terdapat parameter get_by_custom
        if (isset($param['get_by_custom']) && !is_null($param['get_by_custom'])) {
            $this->db->where($param['custom_param'], $param['get_by_custom']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    // fungsi untuk mengambil data cart
    public function getDataCart($table, $param = [])
    {
        $auth = $this->session->userdata('username');
        $user = $this->get_user($auth);

        $this->db->select(
            'cart.class_id,
            cart.id,
            classes.title as class_title,
            classes.price,
            classes.thumbnail,
            COUNT(cart.class_id) as qty,
            (COUNT(cart.class_id) * classes.price) AS total'
        );
        $this->db->from($table);
        $this->db->join('classes', 'classes.id = cart.class_id', 'left');
        $this->db->where('cart.user_id', $user['id']);

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_ids']) && !is_null($param['get_by_ids'])) {
            $this->db->where_in('cart.id', $param['get_by_ids']); //jika ya maka tambahkan klausa where berdasarkan id
        }

        $this->db->group_by(['cart.class_id', 'cart.id', 'classes.title', 'classes.price']);
        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data siswa
    public function getStudent()
    {

        $this->db->select(
            'users.*,
            role.name as role_name'
        );
        $this->db->from('users');
        $this->db->join('role', 'role.id = users.role_id', 'left');
        $this->db->where('role.name', 'student');
        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data transaksi
    public function getDataTransaction($param = []) 
    {
        $this->db->select(
            'transactions.*,
            users.name'
        );    
        $this->db->from('transactions');
        $this->db->join('users', 'users.id = transactions.user_id', 'left');

        // cek apakah terdapat parameter get_by_id
        if (isset($param['get_by_id']) && !is_null($param['get_by_id'])) {
            $this->db->where('transactions.id', $param['get_by_id']);
        }

        $query = $this->db->get();

        return $query;
    }

    // fungsi untuk mengambil data transaksi
    public function getDetailTransaction($id) 
    {
        $this->db->select(
            'detail_transaction.*,
            classes.title'
        );    
        $this->db->from('detail_transaction');
        $this->db->join('classes', 'classes.id = detail_transaction.class_id', 'left');
        $this->db->where('detail_transaction.transaction_id', $id);

        $query = $this->db->get();

        return $query;
    }
}
?>
