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

			$row[] = $dt->title . '-'.$dt->class_name;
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
		$role = $this->session->userdata('roles');
		$user_id = $this->session->userdata('user_id'); 

		if ($role == 'siswa') {
			$this->db->select(
				'enrollments.class_id as id,
				enrollments.id as enroll_id,
				classes.title'
			);
			$this->db->from('enrollments');
			$this->db->join('classes', 'classes.id = enrollments.class_id', 'left');
			$this->db->where('user_id', $user_id);
			$classes = $this->db->get()->result();
		}else{
			$classes = $this->m_crud->getData('classes')->result();
		}
		$data['classes'] = $classes;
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
		if ($this->session->userdata('role_name') != "") 
		{
			if(
				(strtolower($this->session->userdata('role_name')) == "master") || 
				(strtolower($this->session->userdata('role_name')) == "superadmin"))
			{
				$student_id = $input['user_id'];
			}else{
				$student_id = $user->id;
			}
		}else{
			$student_id = $user->id;
		}

		$availabilities = $this->m_crud->getData('mentor_availabilities', ['get_by_id' => $input['availability_id']])->row();

		$attachment_path = null;

		// Handle file upload
		if (!empty($_FILES['attachment']['name'])) {
			$attachment_path = $this->handleAttachmentUpload($student_id);
		}

		$data = [
			'student_id'		=> $student_id,
			'mentor_id'			=> $availabilities->mentor_id,
			'availability_id'	=> $availabilities->id,
			'class_id'			=> $availabilities->class_id,
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'status'			=> $input['status'] ?? 'MENUNGGU',
			'url_zoom'			=> $input['url_zoom'] ?? null,
			'attachment'		=> $attachment_path,
		];

		// $this->m_crud->input('appointments', $data);
		
		$this->db->insert('appointments', $data);
        
        $appointment_id = $this->db->insert_id(); 

        // param = action, module, description, reference_id, old_data, new_data
		$this->auditlog->save('create', 'appointments', null, $appointment_id, null, $data);

		$this->load->model('Notification_model');
		$this->Notification_model->create_for_roles([
			'type'    => 'approval',
			'title'   => 'Permintaan Jadwal Baru',
			'message' => 'Jadwal "' . $data['title'] . '" menunggu persetujuan master/superadmin.',
			'url'     => 'schedule/edit/' . $appointment_id,
		], ['master', 'superadmin']);

		redirect(site_url('schedule'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['schedule'] = $this->m_crud->getAppointmentStudent($id, 'appointment')->row();

		$role = $this->session->userdata('roles');
		$user_id = $this->session->userdata('user_id'); 

		if ($role == 'siswa') {
			$this->db->select(
				'enrollments.class_id,
				enrollments.id,
				classes.title'
			);
			$this->db->from('enrollments');
			$this->db->join('classes', 'classes.id = enrollments.class_id', 'left');
			$this->db->where('user_id', $user_id);
			$classes = $this->db->get()->result();
		}else{
			$classes = $this->m_crud->getData('classes')->result();
		}
		$data['classes'] = $classes;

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

		// Get current appointment data
		$current_appointment = $this->m_crud->getAppointmentStudent($id, 'appointment')->row();
		$attachment_path = $current_appointment->attachment;

		// Handle file upload
		if (!empty($_FILES['attachment']['name'])) {
			$attachment_path = $this->handleAttachmentUpload($current_appointment->student_id);
		}

		$data = [
			'student_id'		=> $role == 'siswa' ? $user->id : $input['user_id'],
			'mentor_id'			=> $availabilities->mentor_id,
			'availability_id'	=> $availabilities->id,
			'class_id'			=> $availabilities->class_id,
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'status'			=> $input['status'] ?? 'MENUNGGU',
			'url_zoom'			=> $input['url_zoom'] ?? null,
			'attachment'		=> $attachment_path,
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
	 * AJAX endpoint mengambil daftar progress (section/video/quiz/status)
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

		// Query untuk videos dan progress
		$sql_videos = "SELECT
		            s.title as section_title,
		            v.id as content_id,
		            v.title as content_title,
		            'video' as content_type,
		            p.status,
		            NULL as quiz_score,
		            NULL as quiz_max_score,
		            NULL as quiz_percentage
		        FROM sections s
		        JOIN videos v ON v.section_id = s.id
		        LEFT JOIN progress p ON p.video_id = v.id AND p.user_id = ?
		        WHERE s.class_id = ? AND v.parent_id IS NULL
		        ORDER BY s.no ASC, v.sort ASC";

		// Query untuk quizzes dan user_quiz attempts
		$sql_quizzes = "SELECT
		            s.title as section_title,
		            q.id as content_id,
		            q.title as content_title,
		            'quiz' as content_type,
		            CASE 
		                WHEN uq.id IS NULL THEN 'not_started'
		                WHEN uq.status = 'completed' THEN 'completed'
		                ELSE 'in_progress'
		            END as status,
		            uq.total_score as quiz_score,
		            uq.max_score as quiz_max_score,
		            uq.percentage as quiz_percentage
		        FROM sections s
		        JOIN quiz q ON q.section_id = s.id
		        LEFT JOIN user_quiz uq ON uq.quiz_id = q.id AND uq.user_id = ? AND uq.status = 'completed'
		        WHERE s.class_id = ? AND q.parent_id IS NULL
		        ORDER BY s.no ASC, q.sort ASC";

		$videos = $this->db->query($sql_videos, [$student_id, $class_id])->result();
		$quizzes = $this->db->query($sql_quizzes, [$student_id, $class_id])->result();

		// Merge dan sort data
		$all_data = array_merge($videos, $quizzes);
		
		// Sort by section_title, then by content order
		usort($all_data, function($a, $b) {
			if ($a->section_title === $b->section_title) {
				return 0;
			}
			return strcmp($a->section_title, $b->section_title);
		});

		echo json_encode(['status' => 'success', 'data' => $all_data]);
	}

	/**
	 * Handle attachment upload untuk appointment
	 * Simpan di folder upload/appointment/{user_id}/
	 * Nama file: appointment_{user_id}_{YYYYMMDD}
	 */
	private function handleAttachmentUpload($student_id)
	{
		// Max file size: 2MB
		$max_size = 2097152; // 2MB in bytes

		// Allowed file types
		$allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];

		// Check if file exists and has valid size
		if (empty($_FILES['attachment']['name'])) {
			return null;
		}

		$file_size = $_FILES['attachment']['size'];
		if ($file_size > $max_size) {
			show_error('Ukuran file maksimal 2MB');
			return null;
		}

		// Get file extension
		$file_ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
		
		// Validate file extension
		if (!in_array($file_ext, $allowed_extensions)) {
			show_error('Format file harus: PDF, JPG, JPEG, atau PNG');
			return null;
		}

		// Create upload directory structure
		$upload_base = FCPATH . 'upload/appointment/' . $student_id;
		
		// Create directory if not exists (recursive)
		if (!is_dir($upload_base)) {
			@mkdir($upload_base, 0777, true);
		}

		// Generate filename: appointment_{user_id}_{YYYYMMDD}
		$date_suffix = date('Ymd');
		$new_filename = 'appointment_' . $student_id . '_' . $date_suffix . '.' . $file_ext;
		$upload_path = $upload_base . '/' . $new_filename;

		// Move uploaded file
		if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)) {
			// Return relative path for database storage
			return 'upload/appointment/' . $student_id . '/' . $new_filename;
		} else {
			show_error('Gagal mengunggah file');
			return null;
		}
	}
}