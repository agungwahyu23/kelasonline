<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Report extends CI_Model {

    public function get_report_transaction($start_date = null, $end_date = null, $order = 'ASC')
    {
        $this->db->select('transactions.*, users.name as user_name');
        $this->db->from('transactions');
        $this->db->join('users', 'transactions.user_id = users.id', 'left');
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(transactions.created_at) >=', $start_date);
            $this->db->where('DATE(transactions.created_at) <=', $end_date);
        }

        if ($order == 'ASC') {
            $this->db->order_by('transactions.code', 'ASC');
        } else {
            $this->db->order_by('transactions.code', 'DESC');
        }

        return $this->db->get();
    }

    public function get_report_user($start_date = null, $end_date = null, $order = 'ASC')
    {
        $this->db->from('users');
        
        if ($start_date && $end_date) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }

        if ($order == 'ASC') {
            $this->db->order_by('name', 'ASC');
        } else {
            $this->db->order_by('name', 'DESC');
        }

        return $this->db->get();
    }
}
