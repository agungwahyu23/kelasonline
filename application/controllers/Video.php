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

	public function store($section_id)
    {
        $this->form_validation->set_rules('title', 'Judul Video', 'required|min_length[3]');
        $this->form_validation->set_rules('video_url', 'URL Video');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('section/create/' . $section_id);
        }

        $data = [
            'section_id' => $section_id,
            'title' => $this->input->post('title'),
            'video_url' => $this->input->post('video_url'),
            'content' => $this->input->post('content'), // WYSIWYG content
            'sort' => $this->input->post('sort'),
            'duration' => $this->input->post('duration')
        ];

        $insert = $this->m_crud->save_return('videos', $data);

        if ($insert) {
            $this->session->set_flashdata('success', 'Video berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Video gagal ditambahkan');
        }

        redirect('section/index/' . $section_id);
    }

	/**
     * Upload image untuk WYSIWYG editor
     */
    public function upload_image()
    {
        if (!empty($_FILES['file']['name'])) {
            $image_name 	= 'imgclasses_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

			$config['upload_path'] = './upload/content_images/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|svg';
			$config['max_size'] = '2048'; //maksimum besar file 2M
			$config['file_name'] = $image_name;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $data = $this->upload->data();
                $image_url = base_url('upload/content_images/' . $data['file_name']);
                
                echo json_encode(['url' => $image_url]);
            } else {
                echo json_encode(['error' => $this->upload->display_errors()]);
            }
        }
    }

	/**
     * Get next sort number
     */
    public function get_next_sort($section_id)
    {
        $this->db->select_max('sort');
        $this->db->from('videos');
        $this->db->where('section_id', $section_id);
        
        $result = $this->db->get()->row();
        $next_sort = ($result->sort ?? 0) + 1;
        
        echo json_encode(['next_sort' => $next_sort]);
    }

	/**
     * Update video
     */
    public function update($video_id)
    {
        $video = $this->m_crud->getData('videos', ['get_by_id' => $video_id])->row();
        
        if (!$video) {
            show_404();
        }

        $this->form_validation->set_rules('title', 'Judul Video', 'required|min_length[3]');
        $this->form_validation->set_rules('video_url', 'URL Video', 'trim');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('section/formEdit/' . $video_id);
        }

        $data = [
            'title' => $this->input->post('title'),
            'video_url' => $this->input->post('video_url'),
            'content' => $this->input->post('content'),
            'sort' => $this->input->post('sort')
        ];

        $update = $this->m_crud->update_return('videos', $video_id, $data);

        if ($update) {
            $this->session->set_flashdata('success', 'Video berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Video gagal diupdate');
        }

        redirect('section/index/' . $video->section_id);
    }
}
