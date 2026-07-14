<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends CI_Controller {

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
		$list = $this->m_crud->getStudent()->result();
		
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->name;
			$row[] = $dt->email;
			$row[] = $dt->phone;

			if ($dt->gender == 'male') {
				$gender = 'Laki-laki';
			}else{
				$gender = 'Perempuan';
			}
			$row[] = $gender;

			$btn = '';
			if (can('update.student')) {
				$btn .= anchor('student/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.student')) {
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
		$data['title']	= 'Data Siswa';

        $this->loadContent('backend/student/index', $data);
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/student/create', $data);
	}

	public function store() 
	{
		$this->db->trans_begin(); // Start transaction

		try {
			$input	= $_POST;
			$password = rand(1111,9999);

			$data_student = [
				'name'				=> $input['name'],
				'email'				=> $input['email'],
				'phone'				=> $input['phone'],
				'address'			=> $input['address'],
				'gender'			=> $input['gender'],
				'place_of_birth'	=> $input['place_of_birth'],
				'date_of_birth'		=> $input['date_of_birth'],
				'job'				=> $input['job'],
				'is_active'			=> 1,
				'username'			=> $input['email'],
				'password'			=> sha1($password),
				'role_id'				=> 1,
				'created_at'		=> date('Y-m-d H:i:s')
			];

			if ($_FILES['ktp']['error'] != 4 && isset($_FILES['ktp'])) {
				$image_name 	= 'ktp_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

				$config['upload_path'] = './upload/student/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
				$config['max_size'] = '2048'; // Maximum file size 2MB
				$config['file_name'] = $image_name;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if ($this->upload->do_upload('ktp')) {
					$gbr = $this->upload->data();
					$data_student['ktp'] = $gbr['file_name'];
				} else {
					throw new Exception('File upload failed');
				}
			}

			$this->m_crud->input('users', $data_student);

			// Commit transaction if everything is successful
			$this->db->trans_commit();
			redirect(site_url('student'));
		} catch (Exception $e) {
			// Rollback transaction if any error occurs
			$this->db->trans_rollback();
			log_message('error', $e->getMessage());
			redirect('student');
		}
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['student'] = $this->m_crud->getData('users', $param)->row();

		$sql = "SELECT
					enrollments.*,
					classes.title AS title,
					classes.description,
					classes.price,
					classes.thumbnail
				FROM
					enrollments
				LEFT JOIN classes ON enrollments.class_id = classes.id
				WHERE
					enrollments.user_id = ".$data['student']->id."";

		$query = $this->db->query($sql);
		$data['user_classes'] = $query->result();

		$this->loadContent('backend/student/edit', $data);
	}

	public function update() 
	{
		$this->db->trans_begin(); // Start transaction
		$id = $this->input->post('id');

		try {
			$input	= $_POST;

			$data_student = [
				'name'				=> $input['name'],
				'email'				=> $input['email'],
				'phone'				=> $input['phone'],
				'address'			=> $input['address'],
				'gender'			=> $input['gender'],
				'place_of_birth'	=> $input['place_of_birth'],
				'date_of_birth'		=> $input['date_of_birth'],
				'job'				=> $input['job'],
				'updated_at'		=> date('Y-m-d H:i:s')
			];
			
			if ($_FILES['ktp']['error'] != 4 && isset($_FILES['ktp'])) {
				$image_name 	= 'ktp_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

				$config['upload_path'] = './upload/student/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf';
				$config['max_size'] = '2048'; // Maximum file size 2MB
				$config['file_name'] = $image_name;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if ($this->upload->do_upload('ktp')) {
					$gbr = $this->upload->data();
					$data_student['ktp'] = $gbr['file_name'];
				} else {
					throw new Exception('File upload failed');
				}
			}

			$this->m_crud->update('users', $data_student, ['id' => $id]);

			// Commit transaction if everything is successful
			$this->db->trans_commit();
			redirect(site_url('student'));
		} catch (\Throwable $e) {
			//throw $th;
			// Rollback transaction if any error occurs
			$this->db->trans_rollback();
			log_message('error', $e->getMessage());
			redirect('student');
		}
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
}
