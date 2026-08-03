<?php

class Approval_model extends CI_Model
{

    protected $table='approval_requests';

    public function insert($data)
    {
        return $this->db->insert($this->table,$data);
    }

    public function find($id)
    {
        return $this->db

        ->where('id',$id)

        ->get($this->table)

        ->row();
    }

    public function updateStatus($id,$data)
    {
        return $this->db

        ->where('id',$id)

        ->update($this->table,$data);
    }

    public function pending()
    {
        return $this->db

        ->where('status','pending')

        ->order_by('id','DESC')

        ->get($this->table)

        ->result();
    }

}