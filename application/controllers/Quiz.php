<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quiz extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(['m_crud', 'm_quiz']);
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

    public function loadContentHome($page, $data = []) 
    {
        $this->load->view('frontend/course/partials/head', $data);
		$this->load->view('frontend/course/partials/navbar', $data);
		// $this->load->view('frontend/course/partials/sidebar', $data);

		$this->load->view($page, $data);
        
		$this->load->view('frontend/course/partials/footer', $data);
		$this->load->view('frontend/course/partials/js', $data);
    }

	public function list()
	{
		$list = $this->m_quiz->getData('quiz')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->class_name;
			$row[] = $dt->section_name;
			$row[] = $dt->quiz_title;
			$row[] = $dt->quiz_order;

            $btn = '';
			if (can('update.quiz')) {
				$btn .= anchor('quiz/edit/' . $dt->quiz_id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('read.quiz_question')) {
				$btn .=  anchor('quiz_question/index/' . $dt->quiz_id, ' Kelola Soal ', ' class="ml-1 btn btn-primary btn-sm" ');
			}
			if (can('delete.quiz')) {
				$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->quiz_id . "'" . '>Hapus</button>';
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
        $this->loadContent('backend/quiz/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Quiz';
        $data['classes'] = $this->m_quiz->get_all_classes();
        $data['mode'] = 'create';

		$this->loadContent('backend/quiz/create', $data);
	}

	public function store() 
	{
		// Validation rules        
        $this->form_validation->set_rules('class_id', 'Kelas', 'required|numeric');
        $this->form_validation->set_rules('section_id', 'Section', 'required|numeric');
        $this->form_validation->set_rules('title', 'Judul Quiz', 'required|min_length[3]|max_length[255]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'max_length[1000]');
        $this->form_validation->set_rules('passing_score', 'Nilai Lulus', 'required|greater_than[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');
        $this->form_validation->set_rules('duration', 'Durasi', 'numeric');
        $this->form_validation->set_rules('max_attempts', 'Maksimal Percobaan', 'numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('quiz/create');
        }

        $data = [
            'section_id' => $this->input->post('section_id'),
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'passing_score' => $this->input->post('passing_score'),
            'sort' => $this->input->post('sort'),
            'duration' => $this->input->post('duration') ?: NULL,
            'max_attempts' => $this->input->post('max_attempts') ?: 3
        ];

        $insert = $this->m_crud->save_return('quiz',$data);

        // ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $quiz_id = $this->db->insert_id();
            $this->auditlog->save('create', 'quiz', null, $quiz_id, null, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        if ($insert) {
            $this->session->set_flashdata('success', 'Quiz berhasil ditambahkan');
            redirect(site_url('quiz'));
        } else {
            $this->session->set_flashdata('error', 'Quiz gagal ditambahkan');
            redirect(site_url('quiz/create'));
        }
	}

	public function edit($id) 
	{
		$quiz = $this->m_quiz->get_quiz_by_id($id);

        if (!$quiz) {
            show_404();
        }

        $data['title'] = 'Edit Quiz';
        $data['quiz'] = $quiz;
        $data['classes'] = $this->m_quiz->get_all_classes();
        $data['sections'] = $this->m_quiz->get_sections_by_class($quiz->class_id);
        $data['mode'] = 'edit';

		$this->loadContent('backend/quiz/edit', $data);
	}

	public function update($id) 
	{
		// Validation rules
        $this->form_validation->set_rules('class_id', 'Kelas', 'required|numeric');
        $this->form_validation->set_rules('section_id', 'Section', 'required|numeric');
        $this->form_validation->set_rules('title', 'Judul Quiz', 'required|min_length[3]|max_length[255]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'max_length[1000]');
        $this->form_validation->set_rules('passing_score', 'Nilai Lulus', 'required|greater_than[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');
        $this->form_validation->set_rules('duration', 'Durasi', 'numeric');
        $this->form_validation->set_rules('max_attempts', 'Maksimal Percobaan', 'numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('quiz/edit/' . $id);
        }

        $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();

        $data = [
            'section_id' => $this->input->post('section_id'),
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'passing_score' => $this->input->post('passing_score'),
            'sort' => $this->input->post('sort'),
            'duration' => $this->input->post('duration') ?: NULL,
            'max_attempts' => $this->input->post('max_attempts') ?: 3
        ];

        $update = $this->m_crud->update_return('quiz', $id, $data);

        // ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('update', 'quiz', null, $id, $old_data, $data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        if ($update) {
            $this->session->set_flashdata('success', 'Quiz berhasil diupdate');
            redirect(site_url('quiz'));
        } else {
            $this->session->set_flashdata('error', 'Quiz gagal diupdate');
            redirect(site_url('quiz/edit/' . $id));
        }
	}

	public function delete($id) 
	{
		$quiz = $this->m_quiz->get_quiz_by_id($id);

        if (!$quiz) {
            $this->session->set_flashdata('error', 'Quiz tidak ditemukan');
            redirect('quiz');
        }

        $delete = $this->m_crud->delete_return('quiz', $id);

        // ====== LOG HISTORY =========
        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('delete', 'quiz', null, $quiz->id, $quiz, null);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        if ($delete) {
            $this->session->set_flashdata('success', 'Quiz berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Quiz gagal dihapus');
        }

        redirect('quiz');
	}

	
	public function get_sections($class_id)
    {
        $sections = $this->m_quiz->get_sections_by_class($class_id);
        echo json_encode($sections);
    }

	public function get_next_sort($section_id)
    {
        $next_sort = $this->m_quiz->get_next_sort_number($section_id);
        echo json_encode(['next_sort' => $next_sort]);
    }

    public function take_quiz($quiz_id) 
    {
        // Get user
        $auth = $this->session->userdata('username');
        if (!$auth) {
            redirect('auth/login');
        }
        
        $param = ['get_by_custom' => $auth, 'custom_param' => 'username'];
        $user = $this->m_crud->getData('users', $param)->row();
        $user_id = $user->id;

        // Get quiz detail
        $quiz = $this->m_crud->getData('quiz', ['get_by_id' => $quiz_id])->row();
        
        if (!$quiz) {
            show_error('Quiz tidak ditemukan', 404);
        }

        // Get class_id dan section_id dari parameter
        $class_id = $this->input->get('class');
        $section_id = $this->input->get('section');
        $current_no = $this->input->get('no') ?: 1;

        // Get all questions dengan jawaban
        $questions = $this->m_quiz->get_questions_with_answers_array($quiz_id);
        
        if (empty($questions)) {
            show_error('Quiz ini belum memiliki soal', 404);
        }

        // Cek apakah sudah ada attempt yang sedang berjalan
        $active_attempt = $this->db->where('user_id', $user_id)
                                   ->where('quiz_id', $quiz_id)
                                   ->where('status', 'in_progress')
                                   ->order_by('id', 'DESC')
                                   ->get('user_quiz')
                                   ->row();

        // Jika belum ada, buat attempt baru
        if (!$active_attempt) {
            $attempt_data = [
                'user_id' => $user_id,
                'quiz_id' => $quiz_id,
                'status' => 'in_progress',
                'start_at' => date('Y-m-d H:i:s'),
                'max_score' => array_sum(array_column($questions, 'point'))
            ];
            
            $this->db->insert('user_quiz', $attempt_data);
            $attempt_id = $this->db->insert_id();
            
            // Hitung attempt number
            $total_attempts = $this->db->where('user_id', $user_id)
                                      ->where('quiz_id', $quiz_id)
                                      ->count_all_results('user_quiz');
            
            $this->db->where('id', $attempt_id)
                    ->update('user_quiz', ['attempt_number' => $total_attempts]);
        } else {
            $attempt_id = $active_attempt->id;
        }

        // Get jawaban user yang sudah disimpan
        $user_answers = $this->db->where('user_quiz_id', $attempt_id)
                                ->get('user_answer')
                                ->result_array();
        
        // Mapping jawaban user by question_id
        $answered_questions = [];
        foreach ($user_answers as $ans) {
            if (!isset($answered_questions[$ans['quiz_question_id']])) {
                $answered_questions[$ans['quiz_question_id']] = [];
            }
            $answered_questions[$ans['quiz_question_id']][] = $ans['quiz_answer_id'];
        }

        // Calculate time remaining
        $time_remaining = null;
        if ($quiz->duration) {
            $started_time = strtotime($active_attempt->start_at ?? date('Y-m-d H:i:s'));
            $elapsed_seconds = time() - $started_time;
            $duration_seconds = $quiz->duration * 60;
            $time_remaining = max(0, $duration_seconds - $elapsed_seconds);
        }

        $data = [
            'title' => $quiz->title,
            'quiz' => $quiz,
            'questions' => $questions,
            'current_no' => $current_no,
            'total_questions' => count($questions),
            'attempt_id' => $attempt_id,
            'answered_questions' => $answered_questions,
            'time_remaining' => $time_remaining,
            'class_id' => $class_id,
            'section_id' => $section_id
        ];

		$this->loadContentHome('frontend/quiz/take_quiz', $data);
    }

    /**
     * Save jawaban (AJAX)
     */
    public function save_answer()
    {
        // $this->load->helper('json');
        
        $user_quiz_id = $this->input->post('user_quiz_id');
        $question_id = $this->input->post('question_id');
        $answer_ids = $this->input->post('answer_ids'); // Array untuk multi_select
        
        if (!$user_quiz_id || !$question_id) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        // Get question detail
        $question = $this->m_crud->getData('quiz_question', ['get_by_id' => $question_id])->row();
        
        if (!$question) {
            echo json_encode(['success' => false, 'message' => 'Soal tidak ditemukan']);
            return;
        }

        // Hapus jawaban lama untuk question ini
        $this->db->where('user_quiz_id', $user_quiz_id)
                ->where('quiz_question_id', $question_id)
                ->delete('user_answer');

        // Insert jawaban baru
        $total_correct = 0;
        $correct_answers = $this->db->where('quiz_question_id', $question_id)
                                   ->where('is_correct', 1)
                                   ->count_all_results('question_answer');

        foreach ($answer_ids as $answer_id) {
            // Cek apakah jawaban benar
            $is_correct = $this->db->where('id', $answer_id)
                                  ->where('is_correct', 1)
                                  ->get('question_answer')
                                  ->num_rows() > 0;
            
            if ($is_correct) {
                $total_correct++;
            }

            $answer_data = [
                'user_quiz_id' => $user_quiz_id,
                'quiz_question_id' => $question_id,
                'quiz_answer_id' => $answer_id,
                'is_correct' => $is_correct ? 1 : 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert('user_answer', $answer_data);
        }

        // Hitung score untuk question ini
        $score = 0;
        if ($question->type == 'pilihan_ganda') {
            $score = $total_correct > 0 ? $question->point : 0;
        } else if ($question->type == 'multi_select') {
            // Scoring: (correct_selected / total_correct) * point
            $score = ($total_correct / $correct_answers) * $question->point;
        }

        // Update score_earned
        $this->db->where('user_quiz_id', $user_quiz_id)
                ->where('quiz_question_id', $question_id)
                ->update('user_answer', ['score' => $score]);

        echo json_encode(['success' => true, 'score' => $score]);
    }

    /**
     * Submit quiz
     */
    public function submit($user_quiz_id)
    {
        // Get attempt
        $attempt = $this->m_crud->getData('user_quiz', ['get_by_id' => $user_quiz_id])->row();
        
        if (!$attempt) {
            show_error('Attempt tidak ditemukan', 404);
        }

        // Calculate total score
        $total_score = $this->db->select_sum('score')
                               ->where('user_quiz_id', $user_quiz_id)
                               ->get('user_answer')
                               ->row()
                               ->score;

        $percentage = ($total_score / $attempt->max_score) * 100;

        // Get quiz
        $quiz = $this->m_crud->getData('quiz', ['get_by_id' => $attempt->quiz_id])->row();
        $is_passed = $percentage >= $quiz->passing_score ? 1 : 0;

        // Update user_quiz
        $this->db->where('id', $user_quiz_id)
                ->update('user_quiz', [
                    'status' => 'completed',
                    'total_score' => $total_score,
                    'percentage' => $percentage,
                    'is_passed' => $is_passed,
                    'completed_at' => date('Y-m-d H:i:s')
                ]);

        // Redirect ke hasil
        redirect('quiz/result/' . $user_quiz_id);
    }

    /**
     * Halaman hasil
     */
    public function result($user_quiz_id)
    {
        $attempt = $this->m_quiz->get_attempt_with_details($user_quiz_id);
        
        if (!$attempt) {
            show_error('Hasil tidak ditemukan', 404);
        }

        $data = [
            'title' => 'Hasil Quiz',
            'attempt' => $attempt
        ];

        $this->load->view('backend/partials/head', $data);
		$this->load->view('backend/partials/navbar', $data);
		$this->load->view('backend/partials/js', $data);

		$this->load->view('frontend/quiz/result', $data);
        
		$this->load->view('backend/partials/footer', $data);
    }
}
