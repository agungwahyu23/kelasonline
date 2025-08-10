<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
        $this->load->library('session');
        $this->load->helper(['form', 'url', 'custom']);
		check_not_login();
	}

	public function upload() 
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}

		$input	= $_POST;
		$data = [
			'section_id'		=> $input['section_id'],
			'title'				=> $input['title'],
			'video_url'			=> $input['video_url']
		];

		$insert_result = $this->m_crud->save_return('videos', $data);

		if ($insert_result) {
			$response = array('success' => true, 'message' => 'Video berhasil disimpan.');
		} else {
			$response = array('success' => false, 'message' => 'Gagal menyimpan video.');
		}

		echo json_encode($response);
	}

	public function get_video($id) 
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}
		
		$param = [
			'get_by_id' => $id
		];
		
		$video = $this->m_crud->getData('videos', $param)->row();
		
		if ($video) {
			$response = array('success' => true, 'data' => $video);
		} else {
			$response = array('success' => false, 'message' => 'Video tidak ditemukan.');
		}
		
		echo json_encode($response);
	}

	public function update_video() 
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}
		
		$id = $this->input->post('id');
		$data_video = array(
			'section_id'	=> $this->input->post('section_id'),
			'sort' 			=> $this->input->post('sort'),
			'title' 		=> $this->input->post('title'),
			'video_url' 			=> $this->input->post('video_url'),
			'duration' 		=> $this->input->post('duration'),
		);
		
		$result = $this->m_crud->update_return('videos', $id, $data_video);
		
		if ($result) {
			$response = array('success' => true);
		} else {
			$response = array('success' => false);
		}
		
		echo json_encode($response);
	}

	public function delete_video($id) 
	{
		if (!$this->input->is_ajax_request()) {
			exit('No direct script access allowed');
		}
		
		$result = $this->m_crud->delete_return('videos', $id); // Buat method ini di model
		
		if ($result) {
			$response = array('success' => true);
		} else {
			$response = array('success' => false);
		}
		
		echo json_encode($response);
	}
}
