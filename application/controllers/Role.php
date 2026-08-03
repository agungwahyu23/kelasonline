<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role extends CI_Controller {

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
		$this->db->order_by('name', 'ASC');
		$roles = $this->m_crud->getData('roles')->result();

		$data = array();
		$no = @$_POST['start'];
		foreach ($roles as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = '<div style="font-weight:600; vertical-align:top;">' . $dt->name . '</div>';

			$this->db->select('role_permissions.*, permissions.name as permission_name, permissions.module as permission_module');
			$this->db->from('role_permissions');
			$this->db->where('role_id', $dt->id);
			$this->db->join('permissions', 'permissions.id = role_permissions.permission_id','left');
			$this->db->order_by('permissions.module', 'ASC');
			$permission = $this->db->get()->result();

			// Group by module
			$grouped = [];
			foreach ($permission as $p) {
				$grouped[$p->permission_module][] = $p->permission_name;
			}

			$htmlPermission = '<div class="permission-scroll">';
			if (empty($grouped)) {
				$htmlPermission .= '<span class="text-muted" style="font-size:0.8em;">Tidak ada permission</span>';
			} else {
				foreach ($grouped as $module => $perms) {
					$htmlPermission .= '<div class="perm-group">';
					$htmlPermission .= '<div class="perm-module-label">[' . ucwords($module) . ']</div>';
					$htmlPermission .= '<ul class="perm-list">';
					foreach ($perms as $permName) {
						$htmlPermission .= '<li class="badge badge-primary">' . ucwords($permName) . '</li>';
					}
					$htmlPermission .= '</ul>';
					$htmlPermission .= '</div>';
				}
			}
			$htmlPermission .= '</div>';
			$row[] = $htmlPermission;

			$btn = '';
			if (can('update.roles')) {
				$btn .= anchor('roles/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.roles')) {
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
        $this->loadContent('backend/roles/index');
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

		$this->loadContent('backend/roles/create', $data);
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

		// ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('create', 'roles', null, $role_id, null, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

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
		$data['roles'] = $this->m_crud->getData('roles', $param)->row();

		$this->db->order_by('module', 'asc');
		$permissions = $this->m_crud->getData('permissions')->result();

		$permission_group = [];

		foreach ($permissions as $permission) {
		    $permission_group[$permission->module][] = $permission;
		}

		$data['permission_group'] = $permission_group;

		$this->db->select('permission_id');
		$this->db->from('role_permissions');
		$this->db->where('role_id', $id);
		$role_permissions_raw = $this->db->get()->result();

		// Buat flat array of permission IDs agar mudah di-cek dengan in_array()
		$role_permissions = array_column((array) $role_permissions_raw, 'permission_id');

		$data['role_permissions'] = $role_permissions;

		$this->loadContent('backend/roles/edit', $data);
	}

	public function update($id) 
	{
		$input = $_POST;

		$data = [
			'name'        => strtoupper($input['name']),
			'description' => $input['description'],
			'is_active'   => isset($input['is_active']) ? $input['is_active'] : 1,
		];

		// Permission IDs yang dikirim via form (cast ke int)
		$submitted = isset($input['permissions']) ? array_map('intval', $input['permissions']) : [];

		// Permission IDs yang sudah tersimpan di DB untuk role ini
		$this->db->select('permission_id');
		$this->db->from('role_permissions');
		$this->db->where('role_id', $id);
		$existing_raw = $this->db->get()->result();
		$existing = array_map('intval', array_column((array) $existing_raw, 'permission_id'));

		// Hitung diff
		$to_delete = array_diff($existing, $submitted); // ada di DB tapi tidak dikirim → hapus
		$to_insert = array_diff($submitted, $existing); // dikirim tapi belum di DB → buat baru

		// Mulai transaksi
		$this->db->trans_start();

		// Update data role
		$this->m_crud->update('roles', $data, ['id' => $id]);

		// Hapus permission yang tidak dikirim
		if (!empty($to_delete)) {
			$this->db->where('role_id', $id);
			$this->db->where_in('permission_id', array_values($to_delete));
			$this->db->delete('role_permissions');
		}

		// Insert permission baru
		if (!empty($to_insert)) {
			$insert_data = [];
			foreach ($to_insert as $permission_id) {
				$insert_data[] = [
					'role_id'       => $id,
					'permission_id' => $permission_id,
				];
			}
			$this->m_crud->add_batch('role_permissions', $insert_data);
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

		redirect(site_url('roles'));
	}

	public function delete($id) 
	{
		// hapus role permisison
		$this->db->where('role_id',$id);
		$this->db->delete('role_permissions');

		$result = $this->m_crud->delete('roles', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
