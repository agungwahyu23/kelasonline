<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Schedule extends CI_Controller {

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
		$role = $this->session->userdata('roles');
		$profil = $this->session->userdata('username'); 
		if ($role == 'siswa') {
			$param = [ 
				'get_by_custom' => $profil, 
				'custom_param'  => 'username' 
			]; 
			$user = $this->m_crud->getData('users', $param)->row();

			$paramSchedule = [
				'custom_param' => 'student_id',
				'get_by_custom' => $user->id
			];
			$list = $this->m_crud->getAppointmentStudent($user->id, 'student')->result();
		}else{
			$list = $this->m_crud->getAppointmentStudent()->result();
		}

		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->title;
			$row[] = $dt->date . " (" . $dt->start_time ."-". $dt->end_time . ")";
			
			$status = '';
			if ($dt->status == 'DITOLAK') {
				$status = '<span class="badge bg-danger">'.ucwords($dt->status ?? '-').'</span>';
			}elseif ($dt->status == 'DISETUJUI') {
				$status = '<span class="badge bg-success">'.ucwords($dt->status ?? '-').'</span>';
			}else{
				$status = '<span class="badge bg-warning">'.ucwords($dt->status ?? '-').'</span>';
			}

			$row[] = $status;

			$btn_zoom = '';
			$btn_progress = '';

			if ($role != 'siswa') {
				$btn_progress .= '<a href="#" data-id="'.$dt->student_id.'" data-class="'.$dt->class_id.'" class="btn btn-primary btn-sm btn-progress" style="border:none;">Progress</a>';
			}

			if (isset($dt->url_zoom)) {
				$btn_zoom .= ' <a href="'.$dt->url_zoom.'" target="blank" class="btn btn-primary btn-sm" style="background: blue; border:none;">Zoom</a>';
			}

			$row[] =  $btn_progress. ' ' .anchor('schedule/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ') .
			
			'  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>' . $btn_zoom;
			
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
        $this->loadContent('backend/schedule/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$data['classes'] = $this->m_crud->getData('classes')->result();
		$data['student'] = $this->m_crud->getStudent()->result();
		
		$this->loadContent('backend/schedule/create', $data);
	}

	public function store() 
	{
		$role = $this->session->userdata('roles');
		$auth = $this->session->userdata('username'); 

		$param = [ 
			'get_by_custom' => $auth, 
			'custom_param'  => 'username' 
		]; 
		$user = $this->m_crud->getData('users', $param)->row();

		$input	= $_POST;

		$availabilities = $this->m_crud->getData('mentor_availabilities', ['get_by_id' => $input['availability_id']])->row();

		$data = [
			'student_id'		=> $user->id,
			'mentor_id'			=> $availabilities->mentor_id,
			'availability_id'	=> $availabilities->id,
			'class_id'			=> $availabilities->class_id,
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'status'			=> $input['status'] ?? 'MENUNGGU',
			'url_zoom'			=> $input['url_zoom'] ?? null,
		];

		$this->m_crud->input('appointments', $data);

		redirect(site_url('schedule'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['schedule'] = $this->m_crud->getAppointmentStudent($id, 'appointment')->row();
		$data['classes'] = $this->m_crud->getData('classes')->result();
		$data['student'] = $this->m_crud->getStudent()->result();

		$this->loadContent('backend/schedule/edit', $data);
	}

	public function update($id) 
	{
		$role = $this->session->userdata('roles');
		$auth = $this->session->userdata('username'); 

		$param = [ 
			'get_by_custom' => $auth, 
			'custom_param'  => 'username' 
		]; 
		$user = $this->m_crud->getData('users', $param)->row();

		$input	= $_POST;

		$availabilities = $this->m_crud->getData('mentor_availabilities', ['get_by_id' => $input['availability_id']])->row();

		$data = [
			'student_id'		=> $role == 'siswa' ? $user->id : $input['user_id'],
			'mentor_id'			=> $availabilities->mentor_id,
			'availability_id'	=> $availabilities->id,
			'class_id'			=> $availabilities->class_id,
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'status'			=> $input['status'] ?? 'MENUNGGU',
			'url_zoom'			=> $input['url_zoom'] ?? null,
		];

		$this->m_crud->update('appointments', $data, ['id' => $id]);
		redirect(site_url('schedule'));
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('appointments', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function get_availabilities_by_class()
	{
		$class_id = $this->input->post('class_id');
		
		if (!$class_id) {
			echo json_encode(['status' => 'error', 'message' => 'Class ID tidak ditemukan']);
			return;
		}

		$param = [
			'custom_param' => 'class_id',
			'get_by_custom' => $class_id
		];

		$availabilities = $this->m_crud->getData('mentor_availabilities', $param)->result();

		$options = '<option value="">Pilih Jadwal</option>';
		
		if (count($availabilities) > 0) {
			foreach ($availabilities as $av) {
				$options .= '<option value="' . $av->id . '">' . 
					$av->date . ' | ' . $av->start_time . ' - ' . $av->end_time . 
					'</option>';
			}
		} else {
			$options = '<option value="">Tidak ada jadwal tersedia</option>';
		}

		echo json_encode(['status' => 'success', 'options' => $options]);
	}

	/**
	 * AJAX endpoint mengambil daftar progress (section/video/status)
	 * untuk siswa tertentu dalam kelas tertentu.
	 */
	public function progress()
	{
		$student_id = $this->input->post('student_id');
		$class_id   = $this->input->post('class_id');

		if (empty($student_id) || empty($class_id)) {
			echo json_encode(['status' => 'error', 'message' => 'Parameter tidak lengkap']);
			return;
		}

		$sql = "SELECT
		            s.title as section_title,
		            v.title as video_title,
		            p.status
		        FROM sections s
		        JOIN videos v ON v.section_id = s.id
		        LEFT JOIN progress p ON p.video_id = v.id AND p.user_id = ?
		        WHERE s.class_id = ?
		        ORDER BY s.no ASC, v.id ASC";

		$query = $this->db->query($sql, [$student_id, $class_id])->result();

		echo json_encode(['status' => 'success', 'data' => $query]);
	}
}
