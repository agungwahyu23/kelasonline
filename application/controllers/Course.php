<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Course extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
		$this->load->helper('custom');
		$this->load->model('m_crud');
		check_not_login();
	}

    public function loadContent($page, $data = []) 
    {
        $this->load->view('frontend/course/partials/head', $data);
		$this->load->view('frontend/course/partials/navbar', $data);
		$this->load->view('frontend/course/partials/sidebar', $data);

		$this->load->view($page, $data);
        
		$this->load->view('frontend/course/partials/footer', $data);
		$this->load->view('frontend/course/partials/js', $data);
    }

    public function learn($class_id, $section_id = null, $video_id = null)
    {
        $auth = $this->session->userdata('username'); 
        $param = [ 
            'get_by_custom' => $auth, 
            'custom_param'  => 'username' 
        ]; 
        $user = $this->m_crud->getData('users', $param)->row(); 
        $user_id = $user->id;

        // ambil semua section + video dalam kelas
        $sections = $this->db->where('class_id', $class_id)
                             ->order_by('no', 'ASC')
                             ->get('sections')
                             ->result_array();
    
        $nested_sections = [];
        foreach ($sections as $key => $section) {
            $videos = $this->db->where('section_id', $section['id'])
                                          ->order_by('sort', 'ASC')
                                          ->get('videos')
                                          ->result_array();

            $sections[$key]['videos'] = $videos;
            $nested_sections[] = [
                'id'     => $section['id'],
                'title'  => $section['title'],
                'videos' => $videos
            ];
        }
    
        if (!$section_id || !$video_id) {
            if (empty($sections)) {
                show_error('Kelas ini belum punya section atau video.', 404);
                return;
            }

            $first_section = $sections[0];

            if (empty($first_section['videos'])) {
                show_error('Section pertama belum punya video.', 404);
                return;
            }

            $first_video = $first_section['videos'][0];

            redirect("course/learn/$class_id/{$first_section['id']}/{$first_video['id']}");
            return;
        }
    
        // ambil video aktif
        $current_video = $this->db->get_where('videos', ['id' => $video_id])->row_array();
        $next_video = $this->get_next_video($class_id, $section_id, $video_id);

        // ambil materi download
        $download_materials = $this->db->get_where('video_files', [
            'video_id' => $video_id,
            'file_type' => 'download'
        ])->result();

        // ambil progress user
        $progress = $this->db->select('video_id')
                            ->where('user_id', $user_id)
                            ->get('progress')
                            ->result_array();
        $progress_ids = array_column($progress, 'video_id');
    
        $data = [
            'sections'          => $sections,
            'progress_ids'      => $progress_ids,
            'nested_sections'   => $nested_sections,
            'current_video'     => $current_video,
            'class_id'          => $class_id,
            'section_id'        => $section_id,
            'video_id'          => $video_id,
            'next_video'        => $next_video,
            'download_materials' => $download_materials
        ];
    
        $this->loadContent('frontend/course/learn', $data);
    }

    private function get_next_video($class_id, $section_id, $video_id)
    {
        // ambil semua section + video
        $sections = $this->db->where('class_id', $class_id)
                            ->order_by('no', 'ASC')
                            ->get('sections')
                            ->result_array();

        foreach ($sections as $idx => $s) {
            $sections[$idx]['videos'] = $this->db->where('section_id', $s['id'])
                                    ->order_by('sort', 'ASC')
                                    ->get('videos')
                                    ->result_array();
        }

        // cari posisi sekarang
        foreach ($sections as $i => $s) {
            foreach ($s['videos'] as $j => $v) {
                if ($v['id'] == $video_id) {
                    // kalau masih ada video di section sama
                    if (isset($s['videos'][$j+1])) {
                        return [
                            'section_id' => $s['id'],
                            'video_id'   => $s['videos'][$j+1]['id']
                        ];
                    }

                    // kalau sudah habis, cari section berikutnya yang punya video
                    for ($k = $i+1; $k < count($sections); $k++) {
                        if (!empty($sections[$k]['videos'])) {
                            return [
                                'section_id' => $sections[$k]['id'],
                                'video_id'   => $sections[$k]['videos'][0]['id']
                            ];
                        }
                    }

                    // kalau sudah tidak ada section lagi
                    return null;
                }
            }
        }

        return null; // tidak ditemukan
    }


    public function complete($class_id, $section_id, $video_id)
    {
        $auth = $this->session->userdata('username'); 
        $param = [ 
            'get_by_custom' => $auth, 
            'custom_param'  => 'username' 
        ]; 
        $user = $this->m_crud->getData('users', $param)->row(); 
        $user_id = $user->id;

        // simpan progres
        $this->mark_as_completed($user_id, $video_id, $class_id, $section_id);

        // cari video berikutnya
        $next = $this->get_next_video($class_id, $section_id, $video_id);

        if ($next) {
            // redirect ke video berikutnya
            redirect("course/learn/$class_id/{$next['section_id']}/{$next['video_id']}");
        } else {
            // kalau sudah habis semua → finish course
            redirect("course/finish/$class_id");
        }
    }

    private function mark_as_completed($user_id, $video_id, $class_id, $section_id)
    {
        $exists = $this->db->where('user_id', $user_id)
                        ->where('video_id', $video_id)
                        ->get('progress')
                        ->row();

        if (!$exists) {
            $this->db->insert('progress', [
                'user_id'      => $user_id,
                'class_id'     => $class_id,
                'section_id'   => $section_id,
                'video_id'     => $video_id,
                'status'       => 'complete',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
    }

    public function finish($id) 
    {
        $auth = $this->session->userdata('username'); 
        $param = [ 
            'get_by_custom' => $auth, 
            'custom_param'  => 'username' 
        ]; 
        $user = $this->m_crud->getData('users', $param)->row(); 
        $user_id = $user->id;

        $this->db->set('status', 'complete');
        $this->db->where('user_id',$user_id);
        $this->db->where('class_id',$id);
	    $this->db->update('enrollments');

        $this->load->view('frontend/course/success');    
    }
}