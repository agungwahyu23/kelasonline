<?php
class AuditLog
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('m_log');
    }

    public function save($action, $module, $description = '', $reference_id = null, $old_data = null, $new_data = null)
    {
        switch ($action) {
            case 'view':
                $act = 'melihat ';
                break;
            case 'create':
                $act = 'membuat ';
                break;
            case 'update':
                $act = 'mengubah ';
                break;
            case 'delete':
                $act = 'menghapus ';
                break;
            
            default:
                $act = ' ';
                break;
        }    

        $desc = ucwords($this->CI->session->userdata('username')) . '(' . $this->CI->session->userdata('user_id') .') ' . $act.$module;
        if ($description == null || $description == '') {
            $description = $desc;
        }

        $data = [
            'user_id'      => $this->CI->session->userdata('user_id'),
            'module'       => $module,
            'action'       => $action,
            'description'  => $description,
            'reference_id' => $reference_id,
            'old_data'     => $old_data ? json_encode($old_data) : null,
            'new_data'     => $new_data ? json_encode($new_data) : null,
            'ip_address'   => $this->CI->input->ip_address(),
            'user_agent'   => $this->CI->input->user_agent(),
            'created_at'   => date('Y-m-d H:i:s')
        ];

        return $this->CI->m_log->save('log_history', $data);
    }
}