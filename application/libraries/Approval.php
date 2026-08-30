<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval
{
    protected $CI;

    /**
     * Mapping module -> model
     */
    protected $modules = [

        'appointments'      => ['model' => 'appointments'],
        'cart'              => ['model' => 'cart'],
        'categories'        => ['model' => 'categories'],
        'classes'           => ['model' => 'classes'],
        'cms_components'    => ['model' => 'cms_components'],
        'cms_menu'          => ['model' => 'cms_menu'],
        'cms_pages'         => ['model' => 'cms_pages'],
        'cms_section'       => ['model' => 'cms_section'],
        'detail_transaction'=> ['model' => 'detail_transaction'],
        'discount'          => ['model' => 'discount'],
        'enrollments'       => ['model' => 'enrollments'],
        'footer'            => ['model' => 'footer'],
        'log_history'       => ['model' => 'log_history'],
        'mentor_availabilities'     => ['model' => 'mentor_availabilities'],
        'permissions'       => ['model' => 'permissions'],
        'progress'          => ['model' => 'progress'],
        'question_answer'   => ['model' => 'question_answer'],
        'quiz'              => ['model' => 'quiz'],
        'quiz_question'     => ['model' => 'quiz_question'],
        'role'              => ['model' => 'role'],
        'roles'             => ['model' => 'roles'],
        'role_permissions'  => ['model' => 'role_permissions'],
        'sections'          => ['model' => 'sections'],
        'setting'           => ['model' => 'setting'],
        'settings'          => ['model' => 'settings'],
        'setting_footer'    => ['model' => 'setting_footer'],
        'setting_slider'    => ['model' => 'setting_slider'],
        'transactions'      => ['model' => 'transactions'],
        'users'             => ['model' => 'users'],
        'user_answer'       => ['model' => 'user_answer'],
        'user_quiz'         => ['model' => 'user_quiz'],
        'user_roles'        => ['model' => 'user_roles'],
        'videos'            => ['model' => 'videos'],
        'video_files'       => ['model' => 'video_files'],
        'chatbot_faq'       => ['model' => 'chatbot_faq'],

    ];

    public function __construct()
    {
        $this->CI =& get_instance();

        $this->CI->load->model('Approval_model');
        $this->CI->load->model('M_master');
    }

    /**
     * apakah superadmin
     */
    private function isSuperAdmin()
    {
        $role_name = strtolower($this->CI->session->userdata('role_name'));
        return $role_name == 'superadmin' || $role_name == 'master';
    }

    /**
     * CREATE
     */
    public function create($table, $data)
    {
        if ($this->isSuperAdmin()) {
            return $this->CI->M_master->insert($table,$data);
        }

        return $this->CI->Approval_model->insert([

            'module' => $table,

            'action' => 'create',

            'new_data' => json_encode($data),

            'requested_by' => $this->CI->session->userdata('user_id')

        ]);

    }

    /**
     * UPDATE
     */
    public function update($module, $id, $newData)
    {
        $table = $this->modules[$module]['model'];

        $oldData = $this->CI->M_master->find($table, $id);

        if($this->isSuperAdmin()){

            return $this->CI->M_master->update($table, $id, $newData);

        }

        return $this->CI->Approval_model->insert([

            'module'=>$module,
            'record_id'=>$id,
            'action'=>'update',
            'old_data'=>json_encode($oldData),
            'new_data'=>json_encode($newData),
            'requested_by'=>$this->CI->session->userdata('user_id')

        ]);

    }

    /**
     * DELETE
     */
    public function delete($module, $id)
    {
        $table = $this->modules[$module]['model'];

        $oldData = $this->CI->M_master->find($table, $id);

        if($this->isSuperAdmin()){
            return $this->CI->M_master->delete($table, $id);
        }

        return $this->CI->Approval_model->insert([

            'module'=>$module,

            'record_id'=>$id,

            'action'=>'delete',

            'old_data'=>json_encode($oldData),

            'requested_by'=>$this->CI->session->userdata('user_id')

        ]);

    }

    /**
     * APPROVE
     */
    public function approve($approvalId)
    {

        $approval = $this->CI->Approval_model->find($approvalId);

        if(!$approval){
            return false;
        }

        $module = $approval->module;

        $table = $this->modules[$module]['model'];

        switch($approval->action){

            case 'create':
                $data = json_decode($approval->new_data,true);

                $this->CI->M_master->insert($table, $data);
                // $this->CI->$model->insert($data);
            break;

            case 'update':
                $data = json_decode($approval->new_data,true);
                $this->CI->M_master->update($table, $approval->record_id, $data);
                // $this->CI->$model->update($approval->record_id,$data);

            break;

            case 'delete':

                $this->CI->M_master->delete($table, $approval->record_id);

            break;

        }

        $this->CI->Approval_model->updateStatus($approvalId,[

            'status'=>'approved',

            'approved_by'=>$this->CI->session->userdata('user_id'),

            'approved_at'=>date('Y-m-d H:i:s')

        ]);

        return true;

    }

    /**
     * REJECT
     */
    public function reject($id, $reason='')
    {

        return $this->CI->Approval_model->updateStatus($id,[

            'status'=>'rejected',

            'reject_reason'=>$reason,

            'approved_by'=>$this->CI->session->userdata('user_id'),

            'approved_at'=>date('Y-m-d H:i:s')

        ]);

    }

}