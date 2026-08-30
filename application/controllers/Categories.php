<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
        $this->load->library('session');
		$this->load->library('Approval');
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
		$list = $this->m_crud->getData('categories')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->name;

			$btn = '';
			if (can('update.categories')) {
				$btn .= anchor('categories/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.categories')) {
				$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>';
			}
			$row[] = $btn;
			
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
		// echo "<pre>";
		// var_dump(strtolower($this->session->userdata('role_name')));
		// die;
		// echo "</pre>";
        $this->loadContent('backend/categories/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/categories/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'name'			=> $input['name'],
			'description'	=> $input['description']
		];

		$this->approval->create('categories',$data);
		// $this->m_crud->input('categories', $data);

		redirect(site_url('categories'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['categories'] = $this->m_crud->getData('categories', $param)->row();

		$this->loadContent('backend/categories/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'name'			=> $input['name'],
			'description'	=> $input['description']
		];

		$this->approval->update('categories', $id, $data);
		// $this->m_crud->update('categories', $data, ['id' => $id]);
		redirect(site_url('categories'));
	}

	public function delete($id) 
	{
		$result = $this->approval->delete('categories', $id);
		// $result = $this->m_crud->delete('categories', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
