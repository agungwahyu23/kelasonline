<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Section extends CI_Controller {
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

	public function list($class_id = null)
	{
		$param = [
			'get_by_class_id' => $class_id
		];

		$list_raw = $this->m_crud->getDataSection('sections', $param)->result();
		
		$sections_with_videos = [];
		foreach ($list_raw as $dt) {
			if (!isset($sections_with_videos[$dt->id])) {
				$sections_with_videos[$dt->id] = [
					'id' => $dt->id,
					'no' => $dt->no,
					'title' => $dt->title,
					'videos' => []
				];
			}
			
			if ($dt->video_id !== null) {
				$sections_with_videos[$dt->id]['videos'][] = [
					'id' => $dt->video_id,
					'title' => $dt->video_title,
					'url' => $dt->video_url,
					'parent_id' => $dt->parent_id
				];
			}
		}

		// Ubah kembali ke array biasa untuk perulangan
		$list = array_values($sections_with_videos);

		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt['no'];
			$row[] = $dt['title'];
			// Ini adalah bagian untuk menampilkan list video
			$video_list_html = '';
			if (!empty($dt['videos'])) {
				$video_list_html .= '<ul>';
				foreach ($dt['videos'] as $video) {
					// Tentukan class button berdasarkan parent_id
					$btn_class = ($video['parent_id'] === null) ? 'btn-danger' : 'btn-info';
					$video_list_html .= ' <a href="'.base_url('section/formEdit/'.$video['id']).'" class="btn btn-sm '.$btn_class.'">'.htmlspecialchars($video['title']).'</a>';
					$video_list_html .= '</li>';
				}
				$video_list_html .= '</ul>';
			}
			
			$row[] = $video_list_html;

			$btn = '';
			if (can('update.sections')) {
				$btn .= '  <button class="btn btn-warning btn-sm btn-edit" data-id=' . "'" . $dt['id'] . "'" . '>Edit</button> ';
			}
			if (can('create.sections')) {
				$btn .= anchor('section/create/' . $dt['id'], ' Materi ', ' class="btn btn-primary btn-sm" ');
			}
			if (can('delete.sections')) {
				$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt['id'] . "'" . '>Hapus</button>';
			}
			$row[] = $btn;

			$data[] = $row;
		}

		$output = array(
			"draw" => @$_POST['draw'],
			"data" => $data,
		);

		echo json_encode($output);
	}

	public function index($class_id)
	{
		$data['title']	= 'Data Section Kelas';

		$param = [
			'get_by_id' => $class_id
		];
		$data['classes'] = $this->m_crud->getData('classes', $param)->row();

        $this->loadContent('backend/section/index', $data);
	}

	public function create($section_id) 
	{
		$this->session->unset_userdata('materi_img_temp');
		$section = $this->m_crud->getData('sections', ['get_by_id' => $section_id])->row();
        
        if (!$section) {
            show_404();
        }

        $data['section'] = $section;
        $data['mode'] = 'create';
		$data['title'] = 'Tambah Data';
		$data['categories'] = $this->m_crud->getData('categories')->result();
		
		// Ambil list video dan quiz untuk parent options (exclude yang tidak punya parent)
		$data['parent_options'] = $this->get_parent_options($section_id);

		$this->loadContent('backend/section/form', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'class_id'		=> $input['class_id'],
			'no'			=> $input['no'],
			'title'			=> $input['title'],
			'created_at'	=> date('Y-m-d h:i:s')
		];
		$this->m_crud->input('sections', $data);

		redirect(site_url('section/index/'.$input['class_id']));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['sections'] = $this->m_crud->getData('sections', $param)->row();

		$output = array(
			"data" => $data,
		);

		echo json_encode($output);
	}

	public function formEdit($video_id)
    {
		$this->session->unset_userdata('materi_img_temp');
        $video = $this->m_crud->getData('videos', ['get_by_id' => $video_id])->row();
        
        if (!$video) {
            show_404();
        }

        $section = $this->m_crud->getData('sections', ['get_by_id' => $video->section_id])->row();

        $data['title'] = 'Edit Video';
        $data['section'] = $section;
        $data['video'] = $video;
        $data['mode'] = 'edit';
		$data['parent_options'] = $this->get_parent_options($video->section_id);

		$param = [ 
				'get_by_custom' => $video->id, 
				'custom_param'  => 'video_id' 
			]; 
		$data['video_files'] = $this->m_crud->getData('video_files', $param)->result();

       	$this->loadContent('backend/section/form_edit', $data);
    }

	public function update() 
	{
		$input	= $_POST;

		$data = [
			'class_id'			=> $input['class_id'],
			'no'				=> $input['no'],
			'title'				=> $input['title']
		];

		$this->m_crud->update('sections', $data, ['id' => $input['id']]);

		$output = array(
			"data" => $input,
			"status" => true
		);

		echo json_encode($output);
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('sections', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function delete_thumbnail($id) 
	{
		$class = $this->m_crud->getData('classes', ['get_by_id' => $id])->row();
		if ($class && !empty($class->thumbnail)) {
			$this->m_crud->update('classes', ['thumbnail' => null], ['id' => $id]);
			$out['status'] = 'success';
		} else {
			$out['status'] = 'gagal';
		}
		echo json_encode($out);
	}

	public function deleteFile($file_id)
	{
		// Check if it's an AJAX request
		if (!$this->input->is_ajax_request() && !$this->input->server('HTTP_X_REQUESTED_WITH')) {
			header('HTTP/1.1 403 Forbidden');
			echo json_encode(['success' => false, 'message' => 'Access denied']);
			return;
		}

		// Get file details
		$file = $this->m_crud->getData('video_files', ['get_by_id' => $file_id])->row();

		if (!$file) {
			header('HTTP/1.1 404 Not Found');
			echo json_encode(['success' => false, 'message' => 'File tidak ditemukan']);
			return;
		}

		// Delete physical file
		$file_path = './upload/materi_download/' . $file->attachment;
		if (file_exists($file_path)) {
			@unlink($file_path);
		}

		// Delete from database
		$this->db->where('id', $file_id);
		$this->db->delete('video_files');
		$affected_rows = $this->db->affected_rows();

		if ($affected_rows > 0) {
			// ====== LOG HISTORY =========
			try {
				$this->auditlog->save('delete', 'video_files', null, $file_id, $file, null);
			} catch (\Throwable $th) {
				log_message('error', 'Audit log gagal: ' . $th->getMessage());
			}

			header('Content-Type: application/json');
			echo json_encode(['success' => true, 'message' => 'File berhasil dihapus']);
		} else {
			header('Content-Type: application/json');
			echo json_encode(['success' => false, 'message' => 'Gagal menghapus file']);
		}
	}

	/**
	 * Get parent options (video/quiz yang bisa dijadikan parent)
	 * Ambil hanya video/quiz level 0 (parent_id = NULL) agar bisa dijadikan parent
	 */
	private function get_parent_options($section_id)
	{
		$options = [];

		// Ambil video yang parent_id NULL (level 0) untuk parent options
		$videos = $this->db->where('section_id', $section_id)
							// ->where('parent_id', NULL)
							->order_by('sort', 'ASC')
							->get('videos')
							->result_array();

		foreach ($videos as $video) {
			$options[] = [
				'id' => $video['id'],
				'title' => '[Video] ' . $video['title'],
				'type' => 'video'
			];
		}

		// Ambil quiz yang parent_id NULL (level 0) untuk parent options
		$quizzes = $this->db->where('section_id', $section_id)
							 ->where('parent_id', NULL)
							 ->order_by('sort', 'ASC')
							 ->get('quiz')
							 ->result_array();

		foreach ($quizzes as $quiz) {
			$options[] = [
				'id' => $quiz['id'],
				'title' => '[Quiz] ' . $quiz['title'],
				'type' => 'quiz'
			];
		}

		// Sort by sort order
		usort($options, function($a, $b) {
			// Cari sort dari masing-masing type
			$a_sort = ($a['type'] === 'video') 
				? $this->db->where('id', $a['id'])->get('videos')->row()->sort
				: $this->db->where('id', $a['id'])->get('quiz')->row()->sort;
			$b_sort = ($b['type'] === 'video') 
				? $this->db->where('id', $b['id'])->get('videos')->row()->sort
				: $this->db->where('id', $b['id'])->get('quiz')->row()->sort;
			return $a_sort - $b_sort;
		});

		return $options;
	}
}
