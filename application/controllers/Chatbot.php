<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Chatbot_model', 'chatbot');
        $this->load->model('m_crud');
        $this->load->library('session');
		$this->load->library('Approval');
        $this->load->helper(['form', 'url', 'custom']);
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
        check_not_login();

		$list = $this->m_crud->getData('chatbot_faq')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->question;
			$row[] = $dt->keywords;

            if ($dt->is_active == 0) {
                $status = 'Tidak aktif';
            }elseif ($dt->is_active == 1) {
                $status = 'Aktif';
            }
			$row[] = $status;

			$btn = '';
            $btn .= anchor('chatbot/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			
			$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>';
			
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
        $this->loadContent('backend/chatbot/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/chatbot/create', $data);
	}

    public function store() 
	{
		$input	= $_POST;

        $sort_order = (int) ($input['sort_order'] ?? 0);
        $sort_order = $this->chatbot->updateSortOrder($sort_order);

		$data = [
			'question'			=> $input['question'],
			'answer'	=> $input['answer'],
			'keywords'	=> $input['keywords'],
			'is_active'	=> $input['is_active'],
			'sort_order' => $sort_order,
		];

		$this->approval->create('chatbot_faq',$data);

		redirect(site_url('chatbot'));
	}

    public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['chatbot'] = $this->m_crud->getData('chatbot_faq', $param)->row();

		$this->loadContent('backend/chatbot/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'question'	=> $input['question'],
			'answer'	=> $input['answer'],
			'keywords'	=> $input['keywords'],
			'is_active'	=> $input['is_active'],
		];

		$this->approval->update('chatbot_faq', $id, $data);
		redirect(site_url('chatbot'));
	}

	public function delete($id) 
	{
		$result = $this->approval->delete('chatbot_faq', $id);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

    // ========================================================================

    /**
     * Handle chatbot question.
     */
    public function ask()
    {
        // Pastikan hanya menerima AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $question = trim($this->input->post('question', TRUE));

        if ($question === '') {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Pertanyaan tidak boleh kosong.'
            ], 400);
        }

        // Batasi panjang input
        if (mb_strlen($question) > 500) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Pertanyaan terlalu panjang.'
            ], 422);
        }

        $result = $this->chatbot->findBestAnswer($question);

        if (!$result) {
            return $this->jsonResponse([
                'success' => true,
                'found'   => false,
                'message' => 'Maaf, saya belum menemukan jawaban untuk pertanyaan tersebut.'
            ]);
        }

        return $this->jsonResponse([
            'success' => true,
            'found'   => true,
            'data'    => [
                'question' => $result['question'],
                'answer'   => $result['answer'],
            ]
        ]);
    }

    /**
     * Return JSON response.
     */
    private function jsonResponse(array $data, int $statusCode = 200)
    {
        return $this->output
            ->set_status_header($statusCode)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    /**
     * Return active FAQ suggestions for the widget.
     */
    public function suggestions()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        // $limit = (int) ($this->input->get('limit', TRUE) ?: 5);
        // $limit = max(1, min($limit, 10));

        $questions = $this->chatbot->getSuggestedQuestions();

        return $this->jsonResponse([
            'success' => true,
            'data' => $questions,
        ]);
    }
}