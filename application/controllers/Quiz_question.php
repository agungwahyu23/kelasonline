<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quiz_question extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['m_crud', 'm_quiz']);
        $this->load->library(['form_validation','session']);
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

    /**
     * List pertanyaan berdasarkan quiz
     */
    public function index($quiz_id)
    {
        // Get quiz detail
        $quiz = $this->m_crud->getData('quiz', ['get_by_id' => $quiz_id])->row();
        
        if (!$quiz) {
            show_404();
        }

        $data['title'] = 'Daftar Pertanyaan - ' . $quiz->title;
        $data['quiz'] = $quiz;
        $data['questions'] = $this->m_quiz->get_questions_with_answers($quiz_id);

        $this->loadContent('backend/quiz_question/index', $data);
    }

    /**
     * Form tambah pertanyaan
     */
    public function create($quiz_id)
    {
        $quiz = $this->m_crud->getData('quiz', ['get_by_id' => $quiz_id])->row();
        
        if (!$quiz) {
            show_404();
        }

        $data['title'] = 'Tambah Pertanyaan';
        $data['quiz'] = $quiz;
        $data['mode'] = 'create';

        $this->loadContent('backend/quiz_question/form', $data);
    }

    /**
     * Simpan pertanyaan dan jawaban
     */
    public function store($quiz_id)
    {
        // $input = $this->input->post();
        // if (is_null($input['correct_answers'])) {
        //      var_dump("looo");
        // }
        // var_dump($input);die;

        // Validation
        $this->form_validation->set_rules('question', 'Pertanyaan', 'required');
        $this->form_validation->set_rules('point', 'Point', 'required|greater_than[0]');
        $this->form_validation->set_rules('type', 'Tipe Soal', 'required|in_list[pilihan_ganda,multi_select,essay]');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('quiz_question/create/' . $quiz_id);
        }

        $type = $this->input->post('type');

        // Validasi jawaban untuk pilihan_ganda dan multi_select
        if (in_array($type, ['pilihan_ganda', 'multi_select'])) {
            $answers = $this->input->post('answers');
            $correct_answers = $this->input->post('correct_answers');

            if (empty($answers) || count($answers) < 2) {
                $this->session->set_flashdata('error', 'Minimal harus ada 2 pilihan jawaban');
                redirect('quiz_question/create/' . $quiz_id);
            }

            if (is_null($correct_answers)) {
                $this->session->set_flashdata('error', 'Pilih minimal 1 jawaban yang benar');
                redirect('quiz_question/create/' . $quiz_id);
            }

            // Validasi pilihan_ganda hanya boleh 1 jawaban benar
            if ($type == 'pilihan_ganda' && count([$correct_answers]) > 1) {
                $this->session->set_flashdata('error', 'Pilihan ganda hanya boleh memilih 1 jawaban benar');
                redirect('quiz_question/create/' . $quiz_id);
            }
        }

        // Start transaction
        $this->db->trans_start();

        // Insert question
        $question_data = [
            'quiz_id' => $quiz_id,
            'question' => $this->input->post('question'),
            'point' => $this->input->post('point'),
            'type' => $type,
            'sort' => $this->input->post('sort')
        ];

        $this->m_crud->save_return('quiz_question', $question_data);
        $question_id = $this->db->insert_id();

        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('create', 'quiz_question', null, $question_id, null, $question_data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        // Insert answers untuk pilihan_ganda dan multi_select
        if (in_array($type, ['pilihan_ganda', 'multi_select'])) {
            $answers = $this->input->post('answers');
            $correct_answers = [$this->input->post('correct_answers')] ?: [];

            foreach ($answers as $index => $answer_text) {
                if (!empty(trim($answer_text))) {
                    $answer_data = [
                        'quiz_question_id' => $question_id,
                        'answer' => trim($answer_text),
                        'is_correct' => in_array($index, $correct_answers) ? 1 : 0,
                        'sort' => $index + 1
                    ];
                    $this->m_crud->save_return('question_answer', $answer_data);

                    // ====== LOG HISTORY =========
                    try {
                        // param = action, module, description, reference_id, old_data, new_data
                        $answer_id = $this->db->insert_id();
                        $this->auditlog->save('create', 'question_answer', null, $answer_id, null, $answer_data);
                    } catch (\Throwable $th) {
                        log_message('error', 'Audit log gagal: ' . $th->getMessage());
                    }
                }
            }

        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menyimpan pertanyaan');
        } else {
            $this->session->set_flashdata('success', 'Pertanyaan berhasil ditambahkan');
        }

        redirect('quiz_question/index/' . $quiz_id);
    }

    public function edit($question_id)
    {
        $question = $this->m_crud->getData('quiz_question', ['get_by_id' => $question_id])->row();
        
        if (!$question) {
            show_404();
        }

        $quiz = $this->m_crud->getData('quiz', ['get_by_id' => $question->quiz_id])->row();
        $answers = $this->m_quiz->get_answers_by_question($question_id);

        $data['title'] = 'Edit Pertanyaan';
        $data['quiz'] = $quiz;
        $data['question'] = $question;
        $data['answers'] = $answers;
        $data['mode'] = 'edit';

        $this->loadContent('backend/quiz_question/form_edit', $data);
    }

    /**
     * Update pertanyaan dan jawaban
     */
    public function update($question_id)
    {
        $question = $this->m_crud->getData('quiz_question', ['get_by_id' => $question_id])->row();
        
        if (!$question) {
            show_404();
        }

        // Validation
        $this->form_validation->set_rules('question', 'Pertanyaan', 'required');
        $this->form_validation->set_rules('point', 'Point', 'required|greater_than[0]');
        $this->form_validation->set_rules('type', 'Tipe Soal', 'required|in_list[pilihan_ganda,multi_select,essay]');
        $this->form_validation->set_rules('sort', 'Urutan', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('quiz_question/edit/' . $question_id);
        }

        $type = $this->input->post('type');

        // Validasi jawaban
        if (in_array($type, ['pilihan_ganda', 'multi_select'])) {
            $answers = $this->input->post('answers');
            $correct_answers = $this->input->post('correct_answers');

            if (empty($answers) || count($answers) < 2) {
                $this->session->set_flashdata('error', 'Minimal harus ada 2 pilihan jawaban');
                redirect('quiz_question/edit/' . $question_id);
            }

            if (empty($correct_answers) && $correct_answers < 0) {
                $this->session->set_flashdata('error', 'Pilih minimal 1 jawaban yang benar');
                redirect('quiz_question/edit/' . $question_id);
            }

            // if ($type == 'pilihan_ganda') {
            //     $this->session->set_flashdata('error', 'Pilihan ganda hanya boleh memilih 1 jawaban benar');
            //     redirect('quiz_question/edit/' . $question_id);
            // }
        }

        // Start transaction
        $this->db->trans_start();

        // Update question
        $question_data = [
            'question' => $this->input->post('question'),
            'point' => $this->input->post('point'),
            'type' => $type,
            'sort' => $this->input->post('sort')
        ];

        $this->m_crud->update_return('quiz_question', $question_id, $question_data);

        // ====== LOG HISTORY =========
        try {
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('update', 'quiz_question', null, $question_id, $question, $question_data);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        // Hapus jawaban lama dan insert yang baru
        if (in_array($type, ['pilihan_ganda', 'multi_select'])) {
            // Delete old answers
            $this->db->where('quiz_question_id', $question_id);
            $this->db->delete('question_answer');

            // Insert new answers
            $answers = $this->input->post('answers');
            $correct_answers = [$this->input->post('correct_answers')] ?: [];

            foreach ($answers as $index => $answer_text) {
                if (!empty(trim($answer_text))) {
                    $answer_data = [
                        'quiz_question_id' => $question_id,
                        'answer' => trim($answer_text),
                        'is_correct' => in_array($index, $correct_answers) ? 1 : 0,
                        'sort' => $index + 1
                    ];
                    $this->m_crud->save_return('question_answer', $answer_data);

                    // ====== LOG HISTORY =========
                    try {
                        // param = action, module, description, reference_id, old_data, new_data
                        $answer_id = $this->db->insert_id();
                        $this->auditlog->save('create', 'question_answer', null, $answer_id, null, $answer_data);
                    } catch (\Throwable $th) {
                        log_message('error', 'Audit log gagal: ' . $th->getMessage());
                    }
                }
            }
        } else {
            // Hapus jawaban jika type essay
            $this->db->where('quiz_question_id', $question_id);
            $this->db->delete('question_answer');
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal mengupdate pertanyaan');
        } else {
            $this->session->set_flashdata('success', 'Pertanyaan berhasil diupdate');
        }

        redirect('quiz_question/index/' . $question->quiz_id);
    }

    /**
     * Hapus pertanyaan
     */
    public function delete($question_id)
    {
        $question = $this->m_crud->getData('quiz_question', ['get_by_id' => $question_id])->row();

        if (!$question) {
            $this->session->set_flashdata('error', 'Pertanyaan tidak ditemukan');
            redirect('quiz');
        }

        $quiz_id = $question->quiz_id;

        // Hapus jawaban terlebih dahulu
        $this->db->where('quiz_question_id', $question_id);
        $this->db->delete('question_answer');

        // Hapus pertanyaan
        $delete = $this->m_crud->delete_return('quiz_question', $question_id);

        // ====== LOG HISTORY =========
        try {
			// $old_data = $this->m_crud->getData('quiz', ['get_by_id' => $id])->row();
            // param = action, module, description, reference_id, old_data, new_data
            $this->auditlog->save('delete', 'quiz_question', null, $question->id, $question, null);
        } catch (\Throwable $th) {
            log_message('error', 'Audit log gagal: ' . $th->getMessage());
        }

        if ($delete) {
            $this->session->set_flashdata('success', 'Pertanyaan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Pertanyaan gagal dihapus');
        }

        redirect('quiz_question/index/' . $quiz_id);
    }
}