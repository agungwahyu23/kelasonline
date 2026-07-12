<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission_controller extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
        $this->load->library('session');
        $this->load->helper(['form', 'url', 'custom']);
		check_not_login();
	}

    public function loadContent($page, $data = []) 
    {
        $this->load->view('backend/partials/head', $data);
		$this->load->view('backend/partials/navbar', $data);
		$this->load->view('backend/partials/sidebar', $data);
		$this->load->view('backend/partials/js', $data);

		$this->load->view($page, $data);
        
		$this->load->view('backend/partials/footer', $data);
    }

	public function list()
	{
		$this->db->order_by('module', 'ASC');
		$list = $this->m_crud->getData('permissions')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->key;
			$row[] = $dt->name;
			$row[] = $dt->module;

			$row[] = '<button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>';
			
			$data[] = $row;
		}

		$output = array(
			"draw" => @$_POST['draw'],
			"data" => $data,
		);

		//output to json format
		echo json_encode($output);
	}

	public function index()
	{
        $this->loadContent('backend/permissions/index');
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('permissions', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function sync() 
	{
		$modules = module_list();
		$actions = [
			["name"=>'create', "description"=>"Buat"], 
			["name"=>'read', "description"=>"Lihat"], 
			["name"=>'update', "description"=>"Update"], 
			["name"=>'delete', "description"=>"Hapus"], 
			];

		$this->db->trans_start();
		foreach ($modules as $i => $module) {
			$moduleName = is_array($module) ? $module['name'] : $module;
			$moduleDescription = is_array($module) ? $module['description'] : ucwords(str_replace('_', ' ', $moduleName));
			foreach ($actions as $j => $action) {
				$data = [
					'key' => $action['name'].'.'.$moduleName,
					'name' => ucwords($action['name']).' '.ucwords(str_replace('_', ' ', $moduleName)),
					'module' => $moduleName,
					'description' => $action['description'].' '.$moduleDescription,
				];
				$this->m_crud->upsert('permissions', $data);
			}
		}

		if($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Permission gagal disinkronkan.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Permission berhasil disinkronkan.');
		}
		redirect(site_url('permissions'));
	}
}
