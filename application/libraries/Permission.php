<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission
{
    protected $CI;
    protected $permissions = [];

    public function __construct()
    {
        $this->CI =& get_instance();

        if (!$this->CI->session->userdata('user_id')) {
            return;
        }

        $this->loadPermissions();
    }

    public function loadUserPermissions($userId)
    {
        $this->CI->db
            ->select('permissions.name, permissions.key')
            ->from('permissions')
            ->join('role_permissions','role_permissions.permission_id = permissions.id')
            ->join('user_roles','user_roles.role_id = role_permissions.role_id')
            ->where('user_roles.user_id',$userId);

        $rows = $this->CI->db->get()->result();

        $permissions = [];
        $permission_name = [];

        foreach($rows as $row){
            $permission_name[$row->name] = true;
            $permissions[$row->key] = true;
        }

        $this->CI->session->set_userdata('permission_name', $permission_name);
        $this->CI->session->set_userdata('permissions', $permissions);
    }

    protected function loadPermissions()
    {
        $user_id = $this->CI->session->userdata('user_id');

        $this->CI->db
            ->select('permissions.name, permissions.key')
            ->from('permissions')
            ->join('role_permissions','role_permissions.permission_id = permissions.id')
            ->join('user_roles','user_roles.role_id = role_permissions.role_id')
            ->where('user_roles.user_id',$user_id);

        $result = $this->CI->db->get()->result();

        foreach($result as $row){
            $this->permissions[$row->key] = true;
        }
    }

    public function can($permission)
    {
        return isset($this->permissions[$permission]);
    }

    public function hasRole($role)
    {
        return $this->CI->session->userdata('role_name') == $role;
    }

    public function permissions()
    {
        return $this->permissions;
    }
}