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

		// ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $last_insert_id = $this->db->insert_id();
        	$this->auditlog->save('create', 'videos', null, $last_insert_id, null, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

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
		$old_data = $this->m_crud->getData('videos', ['get_by_id' => $id])->row();
		$data_video = array(
			'section_id'	=> $this->input->post('section_id'),
			'sort' 			=> $this->input->post('sort'),
			'title' 		=> $this->input->post('title'),
			'video_url' 			=> $this->input->post('video_url'),
			'duration' 		=> $this->input->post('duration'),
		);
		
		$result = $this->m_crud->update_return('videos', $id, $data_video);

		// ====== LOG HISTORY =========
        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('update', 'videos', null, $id, $old_data, $data_video);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }
		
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
		
		$old_data = $this->m_crud->getData('videos', ['get_by_id' => $id])->row();
		$result = $this->m_crud->delete_return('videos', $id); // Buat method ini di model

		// ====== LOG HISTORY =========
        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('delete', 'videos', null, $old_data->id, $old_data, null);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }
		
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

		$content = $this->input->post('content');
		$file_download = $this->input->post('file_download');
		$parent_id = $this->input->post('parent_id');
		
        $data = [
            'section_id' => $section_id,
            'parent_id' => !empty($parent_id) ? $parent_id : NULL,
            'title' => $this->input->post('title'),
            'video_url' => $this->input->post('video_url'),
            'content' => $this->input->post('content'),
            'sort' => $this->input->post('sort'),
            'duration' => $this->input->post('duration')
        ];

        $insert = $this->m_crud->save_return('videos', $data);

		$video_id = $this->db->insert_id();

		// ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('create', 'videos', null, $video_id, null, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

		// Ambil data sementara
    	$tempFiles = $this->session->userdata('materi_img_temp') ?? [];

		// Map untuk update ID
    	$id_map = [];

		if (!empty($tempFiles)) {
			foreach ($tempFiles as $file) {
				// pindahkan file dari temp ke folder final
				rename(
					'./upload/materi_img_temp/' . $file['attachment'],
					'./upload/materi_img/' . $file['attachment']
				);

				// simpan ke tabel video_files
				$this->db->insert('video_files', [
					'video_id' => $video_id,
					'attachment' => $file['attachment'],
					'title' => $file['title'],
					'description' => $file['description'],
					'created_at' => date('Y-m-d H:i:s')
				]);
				$new_id = $this->db->insert_id();

				// Buat mapping antara temp_id dan id sebenarnya
				$id_map[$file['id']] = $new_id;
			}

			// Kosongkan session
			$this->session->unset_userdata('materi_img_temp');
		}

		// Update konten summernote agar data-materi-id pakai ID real
		foreach ($id_map as $tempId => $realId) {
			$content = preg_replace(
				'/data-materi-id=["\']' . preg_quote($tempId, '/') . '["\']/',
				'data-materi-id="' . $realId . '"',
				$content
			);
		}

		// Update content di tabel videos
		$this->db->where('id', $video_id)->update('videos', ['content' => $content]);

		// upload file download
		if (!empty($_FILES['file_download']['name'][0])) {
			$files = $_FILES['file_download'];
			$count = count($files['name']);

			// Konfigurasi upload
			$config['upload_path'] = './upload/materi_download/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|ppt|pptx';
			$config['max_size'] = '5000'; //maksimum besar file 5M

			$this->load->library('upload', $config);

			// Loop through each file
			for ($i = 0; $i < $count; $i++) {
				if (!empty($files['name'][$i])) {
					$_FILES['single_file']['name'] = $files['name'][$i];
					$_FILES['single_file']['type'] = $files['type'][$i];
					$_FILES['single_file']['tmp_name'] = $files['tmp_name'][$i];
					$_FILES['single_file']['error'] = $files['error'][$i];
					$_FILES['single_file']['size'] = $files['size'][$i];

					// Set nama file
					$file_name = 'file_download_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);
					$config['file_name'] = $file_name;

					$this->upload->initialize($config);

					if ($this->upload->do_upload('single_file')) {
						$upload_data = $this->upload->data();
						$data_file = [
							'video_id' => $video_id,
							'title' => $upload_data['file_name'],
							'attachment' => $upload_data['file_name'],
							'file_type' => 'download',
							'created_at' => date('Y-m-d H:i:s')
						];
						$this->m_crud->save_return('video_files', $data_file);

						// ====== LOG HISTORY =========
						try {
							// param = action, module, description, reference_id, old_data, new_data
							$last_insert_id = $this->db->insert_id();
							$this->auditlog->save('create', 'video_files', null, $last_insert_id, null, $data_file);
						} catch (\Throwable $th) {
							log_message('error', 'Audit log gagal: ' . $th->getMessage());
						}
					} else {
						$this->session->set_flashdata('error', 'File ' . $files['name'][$i] . ' gagal diupload: ' . $this->upload->display_errors('', ''));
					}
				}
			}
		}

        if ($insert) {
            $this->session->set_flashdata('success', 'Video berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Video gagal ditambahkan');
        }

		$section = $this->m_crud->getData('sections', ['get_by_id' => $section_id])->row();
        redirect('section/index/' . $section->class_id);
    }

	/**
     * Upload image untuk WYSIWYG editor
     */
    public function upload_image()
    {
        if (!empty($_FILES['file']['name'])) {
			$original_name = $_FILES['file']['name'] ?? '';
			$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
			$file_name_base = 'imgclasses_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);
			$image_name = $file_name_base . ($ext ? '.' . $ext : '');

            // $image_name 	= 'imgclasses_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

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

		$content = $this->input->post('content');

    	$tempFiles = $this->session->userdata('materi_img_temp') ?? [];
    	$id_map = [];

		// Simpan file baru dari session ke tabel video_files
		foreach ($tempFiles as $file) {
			$filePath = './upload/materi_img_temp/' . $file['attachment'];
			$newPath = './upload/materi_img/' . $file['attachment'];

			if (file_exists($filePath)) {
				rename($filePath, $newPath);
			}

			$this->db->insert('video_files', [
				'video_id' => $video_id,
				'attachment' => $file['attachment'],
				'title' => $file['title'],
				'description' => $file['description']
			]);
			$newId = $this->db->insert_id();

			$id_map[$file['id']] = $newId;
		}

		// Ganti semua data-materi-id temp ke id asli
		foreach ($id_map as $tempId => $realId) {
			$content = preg_replace(
				'/data-materi-id=["\']' . preg_quote($tempId, '/') . '["\']/',
				'data-materi-id="' . $realId . '"',
				$content
			);
		}

		// Update video
        $data = [
            'title' => $this->input->post('title'),
            'video_url' => !is_null($this->input->post('is_video')) ? $this->input->post('video_url') : null,
            'content' => $content,
            'sort' => $this->input->post('sort'),
            'parent_id' => !empty($this->input->post('parent_id')) ? $this->input->post('parent_id') : NULL
        ];

        $update = $this->m_crud->update_return('videos', $video_id, $data);

		// ====== LOG HISTORY =========
        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('update', 'videos', null, $video_id, $video, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

		// Hapus session temp
		$this->session->unset_userdata('materi_temp');

		// upload file download
		if (!empty($_FILES['file_download']['name'][0])) {
			$files = $_FILES['file_download'];
			$count = count($files['name']);

			// Konfigurasi upload
			$config['upload_path'] = './upload/materi_download/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg|pdf|doc|docx|ppt|pptx';
			$config['max_size'] = '5000'; //maksimum besar file 5M

			$this->load->library('upload', $config);

			// Loop through each file
			for ($i = 0; $i < $count; $i++) {
				if (!empty($files['name'][$i])) {
					$_FILES['single_file']['name'] = $files['name'][$i];
					$_FILES['single_file']['type'] = $files['type'][$i];
					$_FILES['single_file']['tmp_name'] = $files['tmp_name'][$i];
					$_FILES['single_file']['error'] = $files['error'][$i];
					$_FILES['single_file']['size'] = $files['size'][$i];

					// Set nama file
					$file_name = 'file_download_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);
					$config['file_name'] = $file_name;

					$this->upload->initialize($config);

					if ($this->upload->do_upload('single_file')) {
						$upload_data = $this->upload->data();
						$data_file = [
							'video_id' => $video_id,
							'title' => $upload_data['file_name'],
							'attachment' => $upload_data['file_name'],
							'file_type' => 'download',
							'created_at' => date('Y-m-d H:i:s')
						];
						$this->m_crud->save_return('video_files', $data_file);

						// ====== LOG HISTORY =========
						try {
							// param = action, module, description, reference_id, old_data, new_data
							$last_insert_id = $this->db->insert_id();
							$this->auditlog->save('create', 'video_files', null, $last_insert_id, null, $data_file);
						} catch (\Throwable $th) {
							log_message('error', 'Audit log gagal: ' . $th->getMessage());
						}
					} else {
						$this->session->set_flashdata('error', 'File ' . $files['name'][$i] . ' gagal diupload: ' . $this->upload->display_errors('', ''));
					}
				}
			}
		}

        if ($update) {
            $this->session->set_flashdata('success', 'Video berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Video gagal diupdate');
        }

		$section = $this->m_crud->getData('sections', ['get_by_id' => $video->section_id])->row();
        redirect('section/index/' . $section->class_id);
    }

	public function upload_audio()
	{
		$image_name 	= 'audiocontent_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

		$upload_path = './upload/content_audio/';
		
		// Create folder if not exists
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0755, true);
		}
		
		$config['upload_path']   = $upload_path;
		$config['allowed_types'] = 'mp3|wav|ogg';
		$config['max_size']      = 10020; // 10MB
		$config['file_name'] = $image_name;
		$this->load->library('upload', $config);
		$this->upload->initialize($config);
		
		if (!$this->upload->do_upload('audio')) {
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			$data = $this->upload->data();
			$url = base_url('upload/content_audio/' . $data['file_name']);
			echo json_encode(['url' => $url]);
		}
	}

	public function upload_materi_temp()
	{
		$oldId = $this->input->post('image_id');

		// ambil ekstensi file asli dan tambahkan ke nama file
		$original_name = $_FILES['file']['name'] ?? '';
		$ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
		$file_name_base = 'img_materi_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);
		$file_name = $file_name_base . ($ext ? '.' . $ext : '');

		$config['upload_path']   = './upload/materi_img/';
		$config['allowed_types'] = 'jpg|jpeg|png|gif';
		$config['max_size']      = 5120;
		$config['encrypt_name']  = FALSE; // harus false agar file_name dipakai
		$config['file_name'] = $file_name;

		$this->load->library('upload', $config);
		$this->upload->initialize($config);

		if (!$this->upload->do_upload('file')) {
			echo json_encode(['error' => $this->upload->display_errors()]);
		} else {
			$fileData = $this->upload->data();
			if ($oldId) {
				$tempFiles = $this->session->userdata('materi_img_temp') ?? [];
				if (count($tempFiles)<=0) {
					$fileInfo = [
						'id' => $oldId,
						'attachment' => $file_name,
						'title' => $this->input->post('title'),
						'description' => $this->input->post('description')
					];
		
					// Simpan di session
					$tempFiles[] = $fileInfo;
					$tes = $this->session->set_userdata('materi_img_temp', $tempFiles);
				}
				$tes = $this->session->set_userdata('materi_img_temp', $tempFiles);
				$mode = 'edit';
			}else{
				$fileInfo = [
					'id' => uniqid('temp_'), // buat ID sementara
					'attachment' => $file_name,
					'title' => $this->input->post('title'),
					'description' => $this->input->post('description')
				];
	
				// Simpan di session
				$tempFiles = $this->session->userdata('materi_img_temp') ?? [];
				$tempFiles[] = $fileInfo;
				$tes = $this->session->set_userdata('materi_img_temp', $tempFiles);
			}
			

			echo json_encode([
				'id' => $fileInfo['id'],
				'url' => base_url('upload/materi_img/' . $fileData['file_name']),
				'title' => $fileInfo['title'],
				'description' => $fileInfo['description'],
				'tempFiles' => $tempFiles,
				'tes' => $tes,
				'mode' => $mode ?? null,
			]);
		}
	}

	public function discard_temp_files()
	{
		$tempFiles = $this->session->userdata('materi_img_temp') ?? [];

		foreach ($tempFiles as $file) {
			$path = './upload/materi_img_temp/' . $file['file'];
			if (file_exists($path)) {
				unlink($path);
			}
		}

		$this->session->unset_userdata('materi_img_temp');
		echo json_encode(['status' => 'cleared']);
	}

	public function get_materi_detail($id)
	{
		$materi = $this->db->get_where('video_files', ['id' => $id])->row();
		echo json_encode($materi);
	}

	public function delete($id) 
	{
		$section_id = $_GET['section'];

		$this->m_crud->delete_return('videos', $id);

		return redirect(site_url('section/index/' . $section_id));
	}

	public function download($file_id)
	{
		// Get file details
		$file = $this->m_crud->getData('video_files', ['get_by_id' => $file_id])->row();

		if (!$file) {
			show_404();
		}

		$file_path = './upload/materi_download/' . $file->attachment;

		if (!file_exists($file_path)) {
			show_404();
		}

		// Force download
		header('Content-Type: application/octet-stream');
		header('Content-Disposition: attachment; filename="' . $file->title . '"');
		header('Content-Length: ' . filesize($file_path));
		readfile($file_path);
	}
}
