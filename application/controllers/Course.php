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

    public function learn($class_id, $section_id = null, $content_type = null, $content_id = null)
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
            // ========== STEP 2: Ambil Videos per Section ==========
            $videos = $this->db->where('section_id', $section['id'])
                                          ->order_by('sort', 'ASC')
                                          ->get('videos')
                                          ->result_array();

            // ========== STEP 3: Ambil Quiz per Section ==========
            $quizzes = $this->db->where('section_id', $section['id'])
                            ->order_by('sort', 'ASC')
                            ->get('quiz')
                            ->result_array();

            // ========== STEP 4: Merge Videos & Quiz dengan Sort Logic ==========
            $merged_contents = $this->merge_contents_by_sort($videos, $quizzes);

            // Simpan ke sections array (backward compatible)
            $sections[$key]['videos'] = $videos;
            $sections[$key]['quizzes'] = $quizzes; // Tambahan untuk quiz
            $sections[$key]['contents'] = $merged_contents; // Gabungan terurut

            $nested_sections[] = [
                'id'     => $section['id'],
                'title'  => $section['title'],
                'videos' => $videos,
                'quizzes'  => $quizzes, // Tambahan
                'contents' => $merged_contents // Merged & sorted
            ];
        }
    
        if (!$section_id || !$content_type || !$content_id) {
            if (empty($sections)) {
                show_error('Kelas ini belum punya section atau konten.', 404);
                return;
            }

            // Gunakan flat list agar redirect ke leaf node pertama,
            // bukan ke parent yang tidak punya isi.
            $flat = $this->get_all_flat_contents($sections);

            if (empty($flat)) {
                show_error('Kelas ini belum punya konten.', 404);
                return;
            }

            $first = $flat[0];
            redirect("course/learn/$class_id/{$first['section_id']}/{$first['type']}/{$first['id']}");
            return;
        }

        // Validasi content_type
        if (!in_array($content_type, ['video', 'quiz'])) {
            show_error('Tipe konten tidak valid', 404);
            return;
        }

        // Ambil konten berdasarkan type
        if ($content_type === 'video') {
            $current_video = $this->db->get_where('videos', [
                'id' => $content_id,
                // 'section_id' => $section_id
            ])->row_array();
        } else {
            $current_video = $this->db->get_where('quiz', [
                'id' => $content_id,
                // 'section_id' => $section_id
            ])->row_array();
        }
    
        if (!$current_video) {
            show_error('Konten tidak ditemukan', 404);
            return;
        }

        // Pastikan section_id sesuai dengan konten yang ditemukan
        $section_id = $current_video['section_id'];

        $current_video['content_type'] = $content_type;
        
        // Get next content
        $next_video = $this->get_next_content_v2($class_id, $section_id, $content_id, $content_type, $sections);
        $prev_video = $this->get_prev_content_v2($class_id, $section_id, $content_id, $content_type, $sections);

        // Download materials
        $download_materials = [];
        if ($content_type == 'video') {
            $download_materials = $this->db->get_where('video_files', [
                'video_id' => $content_id,
                'file_type' => 'download'
            ])->result();
        }

        // Progress
        $progress = $this->db->select('video_id')
                            ->where('user_id', $user_id)
                            ->get('progress')
                            ->result_array();
        $progress_ids = array_column($progress, 'video_id');
        
        $completed_quizzes = $this->db->select('quiz_id')
                                    ->where('user_id', $user_id)
                                    ->where('is_passed', 1)
                                    ->get('user_quiz')
                                    ->result_array();
        $completed_quiz_ids = array_column($completed_quizzes, 'quiz_id');

        $data = [
            'sections'          => $sections,
            'progress_ids'      => $progress_ids,
            'completed_quiz_ids' => $completed_quiz_ids,
            'nested_sections'   => $nested_sections,
            'current_video'     => $current_video,
            'class_id'          => $class_id,
            'section_id'        => $section_id,
            'video_id'          => $content_id,
            'prev_video'        => $prev_video,
            'next_video'        => $next_video,
            'download_materials' => $download_materials
        ];
    
        $this->loadContent('frontend/course/learn2', $data);
    }

    /**
     * Build nested menu structure secara rekursif
     * Mengubah flat array menjadi tree dengan multi-level support
     */
    private function build_nested_menu($items, $parent_id = NULL)
    {
        $branch = [];
        
        foreach ($items as $item) {
            // Filter berdasarkan parent_id (compare dengan ===, bukan ==)
            if ($item['parent_id'] === $parent_id) {
                // Recursive: ambil children
                $item['children'] = $this->build_nested_menu($items, $item['id']);
                
                $branch[] = $item;
            }
        }
        
        // Sort by sort number
        usort($branch, function($a, $b) {
            return $a['sort'] - $b['sort'];
        });
        
        return $branch;
    }

    /**
     * Merge videos dan quizzes menjadi satu array flat dengan type flag
     * Lalu build nested structure
     */
    private function merge_contents_by_sort($videos, $quizzes)
    {
        $contents = [];
        
        // Add videos dengan type flag
        foreach ($videos as $video) {
            $contents[] = [
                'id'        => $video['id'],
                'parent_id' => $video['parent_id'] ?? NULL,
                'title'     => $video['title'],
                'sort'      => $video['sort'],
                'type'      => 'video',
                'level'     => $video['level'] ?? 0
            ];
        }
        
        // Add quizzes dengan type flag
        foreach ($quizzes as $quiz) {
            $contents[] = [
                'id'        => $quiz['id'],
                'parent_id' => $quiz['parent_id'] ?? NULL,
                'title'     => $quiz['title'],
                'sort'      => $quiz['sort'],
                'type'      => 'quiz',
                'level'     => $quiz['level'] ?? 0
            ];
        }
        
        // Build nested structure
        return $this->build_nested_menu($contents, NULL);
    }

    /**
     * Flatten nested tree contents menjadi flat array secara depth-first.
     * Setiap item di-tag dengan section_id agar bisa digunakan untuk navigasi.
     * 
     * @param array $contents   Nested contents (hasil merge_contents_by_sort)
     * @param int   $section_id Section yang memiliki contents ini
     * @return array            Flat list of all content nodes
     */
    private function flatten_contents($contents, $section_id)
    {
        $flat = [];
        foreach ($contents as $item) {
            if (!empty($item['children'])) {
                // Ini parent/header — masuk ke dalamnya, jangan tambahkan ke flat list
                $flat = array_merge($flat, $this->flatten_contents($item['children'], $section_id));
            }else{
                $flat[] = [
                    'id'         => $item['id'],
                    'section_id' => $section_id,
                    'title'      => $item['title'],
                    'type'       => $item['type'],
                ];
            }
        }
        return $flat;
    }

    /**
     * Ambil semua konten dari semua section sebagai flat list terurut.
     * 
     * @param array $sections
     * @return array
     */
    private function get_all_flat_contents($sections)
    {
        $all = [];
        foreach ($sections as $section) {
            if (empty($section['contents'])) continue;
            $all = array_merge($all, $this->flatten_contents($section['contents'], $section['id']));
        }
        return $all;
    }

    private function get_next_content_v2($class_id, $current_section_id, $current_id, $current_type, $sections)
    {
        $flat = $this->get_all_flat_contents($sections);
        $found = false;

        foreach ($flat as $item) {
            if ($found) {
                return $item;
            }
            if ($item['section_id'] == $current_section_id &&
                $item['id']         == $current_id &&
                $item['type']       == $current_type) {
                $found = true;
            }
        }

        return null;
    }

    private function get_prev_content_v2($class_id, $current_section_id, $current_id, $current_type, $sections)
    {
        $flat = $this->get_all_flat_contents($sections);
        $previous = null;

        foreach ($flat as $item) {
            if ($item['section_id'] == $current_section_id &&
                $item['id']         == $current_id &&
                $item['type']       == $current_type) {
                return $previous;
            }

            $previous = $item;
        }

        return null;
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

    /**
     * Mark content (video/quiz) as complete via AJAX
     * Method: POST
     */
    public function mark_complete()
    {
        // Get user_id from session
        $auth = $this->session->userdata('username'); 
        $param = [ 
            'get_by_custom' => $auth, 
            'custom_param'  => 'username' 
        ]; 
        $user = $this->m_crud->getData('users', $param)->row(); 
        
        if (!$user) {
            echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
            return;
        }
        
        $user_id = $user->id;

        // Get data from POST
        $video_id = $this->input->post('video_id');
        $content_type = $this->input->post('content_type') ?? 'video'; // default video untuk backward compatibility
        // $class_id = 1;
        $class_id = $this->input->post('class_id');
        // $section_id = $this->input->post('section_id');

        // Validasi input
        if (empty($video_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid parameters']);
            return;
        }

        // Jika content_type = video, mark di tabel progress (existing)
        if ($content_type === 'video') {
            // Cek apakah sudah pernah di-mark
            $exists = $this->db->where('user_id', $user_id)
                            ->where('video_id', $video_id)
                            ->get('progress')
                            ->row();

            if ($exists) {
                echo json_encode([
                    'status' => 'info', 
                    'message' => 'Video sudah ditandai selesai'
                ]);
                return;
            }

            // Insert ke tabel progress
            $insert_data = [
                'user_id'    => $user_id,
                'video_id'   => $video_id,
                'status'     => 'complete',
                'created_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->db->insert('progress', $insert_data);
        } 
        // Jika content_type = quiz, mark di tabel user_quiz
        else if ($content_type === 'quiz') {
            // Cek apakah quiz sudah passed
            $exists = $this->db->where('user_id', $user_id)
                            ->where('quiz_id', $video_id)
                            ->where('is_passed', 1)
                            ->get('user_quiz')
                            ->row();

            if ($exists) {
                echo json_encode([
                    'status' => 'info', 
                    'message' => 'Quiz sudah lulus'
                ]);
                return;
            }

            // Note: Untuk quiz biasanya di-mark dari halaman hasil quiz
            // Tapi jika ingin manual mark (misal untuk testing):
            echo json_encode([
                'status' => 'warning', 
                'message' => 'Quiz harus diselesaikan melalui halaman quiz'
            ]);
            return;
        }

        // Response
        if ($result) {
            echo json_encode([
                'status' => 'success', 
                'message' => 'Berhasil ditandai selesai',
            ]);
        } else {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Gagal menyimpan progress'
            ]);
        }
    }
}