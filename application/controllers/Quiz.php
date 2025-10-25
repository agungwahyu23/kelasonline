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

			$row[] =  anchor('quiz/edit/' . $dt->quiz_id, ' Edit ', ' class="btn btn-warning btn-sm" ') .

            anchor('quiz_question/index/' . $dt->quiz_id, ' Kelola Soal ', ' class="ml-1 btn btn-primary btn-sm" ') .
			
			'  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->quiz_id . "'" . '>Hapus</button>';
			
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
}
