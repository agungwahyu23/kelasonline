<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_master extends CI_Model {
    public function find($table, $id) 
    {
        $this->db->select('*');
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        return $query->row();
    }

    public function insert($table, $data, $audit = true) 
    {
        $this->db->insert($table,$data);  
        
        $id = $this->db->insert_id();

        if ($audit && !in_array($table, ['audit_logs'])) {
            $this->load->library('auditlog');
            $this->auditlog->save(
                'create',
                $this->table,
                null,
                $id,
                null,
                $data
            );
        }

        return $id;
    }

    public function update($table, $id, $data, $audit = true) 
    {
        $old = $this->db
            ->get_where($table, ['id'=>$id])
            ->row_array();

        $this->db->where('id',$id)->update($table,$data);

        if ($audit && !in_array($table, ['audit_logs'])) {
            $this->load->library('auditlog');
            $this->auditlog->save(
                'update',
                $this->table,
                null,
                $id,
                $old,
                $data
            );
        }

        return $id;
    }

    public function delete($table, $id, $audit = true) 
    {
        $old = $this->db
            ->get_where($table, ['id'=>$id])
            ->row_array();

        $this->db->where('id', $id);
        $result = $this->db->delete($table);

        if ($audit && !in_array($table, ['audit_logs'])) {
            $this->load->library('auditlog');
    
            $this->auditlog->save(
                'delete',
                $table,
                null,
                $id,
                $old,
                null
            );
        }

        return $result;
    }
}