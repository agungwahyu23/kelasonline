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
					'url' => $dt->video_url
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
					$video_list_html .= ' <a href="'.base_url('section/formEdit/'.$video['id']).'" class="btn btn-sm btn-info">'.htmlspecialchars($video['title']).'</a>';
					$video_list_html .= '</li>';
				}
				$video_list_html .= '</ul>';
			}
			
			$row[] = $video_list_html;

			$row[] =  
			'  <button class="btn btn-warning btn-sm btn-edit" data-id=' . "'" . $dt['id'] . "'" . '>Edit</button> '.
			anchor('section/create/' . $dt['id'], ' Materi ', ' class="btn btn-primary btn-sm" ') .
			'  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt['id'] . "'" . '>Hapus</button>';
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
}
