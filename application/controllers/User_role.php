<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_role extends CI_Controller {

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
		$this->db->query("SET sql_mode=''");
		$this->db->select('users.name, users.id, user_roles.user_id, user_roles.role_id');
		$this->db->from('users');
		$this->db->join('user_roles', 'users.id = user_roles.user_id','left');
		$this->db->group_by('users.id');
		$users = $this->db->get()->result();

		$data = array();
		$no = @$_POST['start'];
		foreach ($users as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = '<div style="font-weight:600; vertical-align:top;">' . $dt->name . '</div>';

			$this->db->select('roles.name');
			$this->db->from('user_roles');
			$this->db->join('roles', 'user_roles.role_id = roles.id', 'left');
			$this->db->where('user_id', $dt->id);
			$roles = $this->db->get()->result();

			$htmlPermission = '<div class="permission-scroll">';
			if (empty($roles)) {
				$htmlPermission .= '<span class="text-muted" style="font-size:0.8em;">Tidak ada role</span>';
			} else {
				foreach ($roles as $role) {
					$htmlPermission .= '<div class="perm-group">';
					$htmlPermission .= '<ul class="perm-list">';
					$htmlPermission .= '<li class="badge badge-primary">' . $role->name . '</li>';
					$htmlPermission .= '</ul>';
					$htmlPermission .= '</div>';
				}
			}
			$htmlPermission .= '</div>';
			$row[] = $htmlPermission;

			$btn = '';
			if (can('update.user_roles')) {
				$btn .= anchor('user-roles/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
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
        $this->loadContent('backend/user_roles/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';
		$this->db->order_by('module', 'asc');
		$permissions = $this->m_crud->getData('permissions')->result();

		$permission_group = [];

		foreach ($permissions as $permission) {
		    $permission_group[$permission->module][] = $permission;
		}

		$data['permission_group'] = $permission_group;

		$this->loadContent('backend/user_roles/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'name'			=> strtoupper($input['name']),
			'description'	=> $input['description'],
			'is_active'		=> $input['is_active'],
			'created_at'	=> date('Y-m-d H:i:s'),
		];

		// Start the smart transaction
		$this->db->trans_start();

		$this->m_crud->save_return('roles', $data);
		$role_id = $this->db->insert_id();

		$permission_data = [];
		foreach($input['permissions'] as $p)
			{
			$permission_data[] = [
				'role_id' => $role_id,
				'permission_id' => $p
			];
		}

		$this->m_crud->add_batch('role_permissions', $permission_data);

		// Complete the transaction (handles commit or rollback automatically)
		$this->db->trans_complete();

		// Check if the transaction succeeded
		if ($this->db->trans_status() === FALSE) {
		    $this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Role gagal ditambahkan.');
		} else {
		    $this->db->trans_commit();
			$this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
		}

		redirect(site_url('roles'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$this->db->select('
			users.id, 
			users.name, 
			user_roles.id as ur_id, 
			user_roles.user_id as ur_uid, 
			user_roles.role_id as ur_role_id,
			roles.name as role_name,
			');
		$this->db->from('users');
		$this->db->join('user_roles', 'user_roles.user_id = users.id','left');
		$this->db->join('roles', 'user_roles.role_id = roles.id','left');
		$this->db->where('users.id', $id);

		$data['user_roles'] = $this->db->get()->result();
		
		$data['roles'] = $this->m_crud->getData('roles')->result();

		$this->loadContent('backend/user_roles/edit', $data);
	}

	public function update($user_id) 
	{
		$input = $_POST;

		// Permission IDs yang dikirim via form (cast ke int)
		$submitted = isset($input['user_roles']) ? array_map('intval', $input['user_roles']) : [];

		// User Role IDs yang sudah tersimpan di DB untuk role ini
		$this->db->select('role_id');
		$this->db->from('user_roles');
		$this->db->where('user_id', $user_id);
		$existing_raw = $this->db->get()->result();
		$existing = array_map('intval', array_column((array) $existing_raw, 'role_id'));

		// Hitung diff
		$to_delete = array_diff($existing, $submitted); // ada di DB tapi tidak dikirim → hapus
		$to_insert = array_diff($submitted, $existing); // dikirim tapi belum di DB → buat baru

		// Mulai transaksi
		$this->db->trans_start();

		// Hapus permission yang tidak dikirim
		if (!empty($to_delete)) {
			$this->db->where('user_id', $user_id);
			$this->db->where_in('role_id', array_values($to_delete));
			$this->db->delete('user_roles');
		}

		// Insert permission baru
		if (!empty($to_insert)) {
			$insert_data = [];
			foreach ($to_insert as $role_id) {
				$insert_data[] = [
					'user_id'       => $user_id,
					'role_id' => $role_id,
				];
			}
			$this->m_crud->add_batch('user_roles', $insert_data);
		}

		// Selesaikan transaksi
		$this->db->trans_complete();

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$this->session->set_flashdata('error', 'Role gagal diperbarui.');
		} else {
			$this->db->trans_commit();
			$this->session->set_flashdata('success', 'Role berhasil diperbarui.');
		}

		redirect(site_url('user-roles'));
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('roles', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
