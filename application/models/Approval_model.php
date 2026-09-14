<?php

class Approval_model extends CI_Model
{

    protected $table='approval_requests';

    public function insert($data, $audit = true)
    {
        $this->db->insert($this->table,$data);

        $id = $this->db->insert_id();

        $this->load->model('Notification_model');
        $this->Notification_model->create_for_roles([
            'type' => 'approval',
            'title' => 'Permohonan Persetujuan Baru',
            'message' => 'Permintaan ' . strtoupper($data['action']) . ' pada modul ' . $data['module'] . ' menunggu persetujuan master/superadmin.',
            'url' => 'approval_request/edit/' . $id,
        ], ['master', 'superadmin']);

        if ($audit && !in_array($data['module'], ['audit_logs'])) {
            $desc = ucwords($this->session->userdata('username')) . '(' . $this->session->userdata('user_id') .') telah mengajukan permohonan '.$data['action'].' pada modul ' .$data['module'];

            $this->load->library('auditlog');
            $this->auditlog->save(
                $data['action'],
                $data['module'],
                $desc,
                $id,
                null,
                json_decode($data['new_data'])
            );
        }

        // return $this->db->insert($this->table,$data);
        return $id;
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