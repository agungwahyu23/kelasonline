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
}
?>
