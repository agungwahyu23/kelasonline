<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_log extends CI_Model {

     // fungsi mengambil data dengan berbagai parameter
    public function getData($param = []) //berikan nilai parameter [] sbg default
    {
        // ambil data dengan join tabel
        $this->db->select('
                    log_history.*,
                    users.name as user_name'
                    );
        $this->db->join('users', 'users.id = log_history.user_id');
        $this->db->from('log_history');

        // cek parameter limit
        if (isset($param['limit'])) {
            if (isset($param['offset'])) {
                $this->db->limit($param['limit'], $param['offset']);
            } else {
                $this->db->limit($param['limit']);
            }
        }

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    public function getById($id) 
    {
        // ambil data dengan join tabel
        $this->db->select('
                    log_history.*,
                    users.name as user_name'
                    );
        $this->db->join('users', 'users.id = log_history.user_id');
        $this->db->from('log_history');
        $this->db->where('log_history.id', $id);

        // lakukan get data pada query dan masukkan dalam variable query
        $query = $this->db->get(); 

        // kembalikan hasil query yang ada pada variabel $query
        return $query;
    }

    public function save($table, $data) 
    {
        return $this->db->insert($table,$data);    
    }

    public function update($table, $id, $data) 
    {
        $this->db->where('id', $id);
        return $this->db->update($table, $data);
    }

    public function delete($table, $id) 
    {
        $this->db->where('id', $id);
        return $this->db->delete($table);
    }
}
?>