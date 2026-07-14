<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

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
		$list = $this->m_crud->getData('users')->result();
		$roles = $this->m_crud->getData('role')->result();

		$roleMap = [];
		foreach ($roles as $role) {
			$roleMap[$role->id] = $role->name;
		}
		
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->name ?? '-';
			$row[] = $dt->email ?? '-';
			$row[] = $dt->username ?? '-';
			$row[] = isset($roleMap[$dt->role_id]) ? $roleMap[$dt->role_id] : null;

			$btn = '';
			if (can('update.users')) {
				$btn .= anchor('user/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.users')) {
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
		$data['title']	= 'Data Pengguna';

        $this->loadContent('backend/user/index', $data);
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';
		$data['role'] = $this->m_crud->getData('role')->result();
		array_unshift($data['role'], (object)['id' => '', 'name' => '-- Pilih Role --']);

		$this->loadContent('backend/user/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'name'				=> $input['name'],
			'email'				=> $input['email'],
			'phone'				=> $input['phone'],
			'gender'			=> $input['gender'],
			'place_of_birth'	=> $input['place_of_birth'],
			'date_of_birth'		=> $input['date_of_birth'],
			'is_active'			=> $input['is_active'],
			'username'			=> $input['username'],
			'password'		=> sha1($input['password']),
			'role_id'			=> $input['role_id']
		];
		
		$this->m_crud->input('users', $data);

		redirect(site_url('user'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['user'] = $this->m_crud->getData('users', $param)->row();
		$data['role'] = $this->m_crud->getData('role')->result();
		array_unshift($data['role'], (object)['id' => '', 'name' => '-- Pilih Role --']);

		$this->loadContent('backend/user/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'name'				=> $input['name'],
			'email'				=> $input['email'],
			'phone'				=> $input['phone'],
			'gender'			=> $input['gender'],
			'place_of_birth'	=> $input['place_of_birth'],
			'date_of_birth'		=> $input['date_of_birth'],
			'is_active'			=> $input['is_active'],
			'username'			=> $input['username'],
			'role_id'			=> $input['role_id']
		];

		if (isset($input['password']) && $input['password'] != '') {
			$data['password'] = sha1($input['password']);
		}

		$this->m_crud->update('users', $data, ['id' => $id]);
		redirect(site_url('user'));
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('users', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function profile() 
	{
		$auth = $this->session->userdata('username');

		$data['title'] = 'Profil';
		$param = [
			'get_by_custom' => $auth,
			'custom_param'	=> 'username'
		];
		$data['user'] = $this->m_crud->getData('users', $param)->row();

		$this->loadContent('backend/user/profile', $data);
	}

	public function update_profile($id) 
	{
		$input	= $_POST;

		$data = [
			'name'				=> $input['name'],
			'email'				=> $input['email'],
			'phone'				=> $input['phone'],
			'gender'			=> $input['gender'],
			'place_of_birth'	=> $input['place_of_birth'],
			'date_of_birth'		=> $input['date_of_birth'],
			'is_active'			=> $input['is_active'],
			'username'			=> $input['username'],
			'role_id'			=> $input['role_id']
		];

		if (isset($input['password']) && $input['password'] != '') {
			$data['password'] = sha1($input['password']);
		}

		$this->m_crud->update('users', $data, ['id' => $id]);
		redirect(site_url('profile'));
	}
}
