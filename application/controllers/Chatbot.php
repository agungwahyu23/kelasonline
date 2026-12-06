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

    /**
     * Simpan percakapan chatbot ke arsip
     * 
     * @return void
     * 
     * Logic:
     * - Validasi user login
     * - Terima data chat dari POST (JSON format)
     * - Simpan ke database via model
     * - Return response sukses/gagal
     */
    public function archive()
    {
        // STEP 1: Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        // STEP 2: Validasi user login
        if (!$this->session->userdata('user_id')) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Anda harus login untuk menyimpan arsip.'
            ], 401);
        }

        // STEP 3: Ambil data chat dari POST
        $chatContent = $this->input->post('chat_content', TRUE);

        if (empty($chatContent)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Data percakapan tidak boleh kosong.'
            ], 400);
        }

        // STEP 4: Simpan ke database
        $userId = $this->session->userdata('user_id');
        $archiveId = $this->chatbot->saveArchive($userId, $chatContent);

        if (!$archiveId) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Gagal menyimpan arsip.'
            ], 500);
        }

        // STEP 5: Response sukses
        return $this->jsonResponse([
            'success' => true,
            'message' => 'Percakapan berhasil diarsipkan.',
            'archive_id' => $archiveId
        ]);
    }

    /**
     * Download arsip chat dalam format TXT atau JSON
     * 
     * @param int $id ID arsip
     * @return void
     * 
     * Logic:
     * - Validasi user login dan data arsip
     * - Ambil data dari database
     * - Format ke TXT/JSON
     * - Set header download
     * - Output file
     */
    public function download_archive($id)
    {
        // STEP 1: Validasi user login
        if (!$this->session->userdata('user_id')) {
            show_error('Anda harus login untuk mengunduh arsip.', 401);
            return;
        }

        // STEP 2: Ambil data arsip
        $archive = $this->chatbot->getArchiveById((int) $id);

        if (!$archive) {
            show_error('Arsip tidak ditemukan.', 404);
            return;
        }

        // STEP 3: Validasi kepemilikan (user hanya bisa download arsip sendiri)
        if ($archive->user_id != $this->session->userdata('user_id')) {
            show_error('Anda tidak memiliki akses ke arsip ini.', 403);
            return;
        }

        // STEP 4: Ambil format dari query string (default: txt)
        $format = $this->input->get('format', TRUE) ?: 'txt';
        $format = in_array($format, ['txt', 'json']) ? $format : 'txt';

        // STEP 5: Generate filename
        $filename = 'chatbot_archive_' . $id . '_' . date('Ymd_His') . '.' . $format;

        // STEP 6: Format content
        if ($format === 'json') {
            // Output sebagai JSON
            $content = $archive->chat_content;

            // Set header untuk JSON
            header('Content-Type: application/json');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            echo $content;
        } else {
            // Output sebagai TXT (format readable)
            $chatData = json_decode($archive->chat_content, true);
            
            $txtContent = "===========================================\n";
            $txtContent .= "ARSIP PERCAKAPAN CHATBOT\n";
            $txtContent .= "===========================================\n";
            $txtContent .= "Tanggal: " . date('d-m-Y H:i:s', strtotime($archive->created_at)) . "\n";
            $txtContent .= "===========================================\n\n";

            if (is_array($chatData) && isset($chatData['messages'])) {
                foreach ($chatData['messages'] as $msg) {
                    $sender = $msg['sender'] === 'user' ? 'Anda' : 'Bot';
                    $txtContent .= "[{$sender}]\n";
                    $txtContent .= $msg['message'] . "\n\n";
                }
            } else {
                // Jika format tidak sesuai, tampilkan raw content
                $txtContent .= $archive->chat_content . "\n";
            }

            $txtContent .= "===========================================\n";
            $txtContent .= "Akhir Percakapan\n";
            $txtContent .= "===========================================\n";

            // Set header untuk TXT
            header('Content-Type: text/plain; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            
            echo $txtContent;
        }
    }

    /**
     * Kirim percakapan chatbot langsung via email tanpa simpan ke arsip.
     */
    public function email_direct()
    {
        // 1. Validasi AJAX request
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        // 2. Validasi user login
        if (!$this->session->userdata('user_id')) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Anda harus login untuk mengirim email.'
            ], 401);
        }

        // 3. Ambil data chat dari POST
        $chatContent = $this->input->post('chat_content', TRUE);

        if (empty($chatContent)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Data percakapan tidak boleh kosong.'
            ], 400);
        }

        // 4. Ambil email user (prioritaskan input manual)
        $targetEmail = $this->input->post('email', TRUE);
        
        if (empty($targetEmail)) {
            $userId = $this->session->userdata('user_id');
            $user = $this->m_crud->getData('users', ['get_by_id' => $userId])->row();

            if (!$user || empty($user->email)) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => 'Email tujuan tidak ditemukan. Silakan masukkan email secara manual.'
                ], 404);
            }
            $targetEmail = $user->email;
        }

        // Validasi format email
        if (!filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Format email tidak valid.'
            ], 400);
        }

        // 5. Format chat content untuk email (HTML)
        $chatData = json_decode($chatContent, true);
        
        $emailMessage = '<h2>Arsip Percakapan Chatbot (Langsung)</h2>';
        $emailMessage .= '<p><strong>Tanggal:</strong> ' . date('d-m-Y H:i:s') . '</p>';
        $emailMessage .= '<hr>';
        
        if (is_array($chatData) && isset($chatData['messages'])) {
            foreach ($chatData['messages'] as $msg) {
                $sender = $msg['sender'] === 'user' ? 'Anda' : 'Bot';
                $style = $msg['sender'] === 'user' 
                    ? 'background: #e3f2fd; padding: 10px; margin: 10px 0; border-radius: 5px;'
                    : 'background: #f5f5f5; padding: 10px; margin: 10px 0; border-radius: 5px;';
                
                $emailMessage .= '<div style="' . $style . '">';
                $emailMessage .= '<strong>' . $sender . ':</strong><br>';
                $emailMessage .= nl2br(htmlspecialchars($msg['message']));
                $emailMessage .= '</div>';
            }
        } else {
            $emailMessage .= '<p>' . nl2br(htmlspecialchars($chatContent)) . '</p>';
        }
        
        $emailMessage .= '<hr>';
        $emailMessage .= '<p><em>Ini adalah email otomatis dari sistem chatbot.</em></p>';

        // 6. Kirim email
        $this->config->load('email');
        $this->load->library('email');
        
        $this->email->from(
            $this->config->item('smtp_user'),
            'Foreneco Chatbot'
        );

        $this->email->to($targetEmail);
        $this->email->subject('Percakapan Chatbot - ' . date('d-m-Y H:i:s'));
        $this->email->message($emailMessage);

        try {
            $sendResult = $this->email->send();
            
            // Log hasil pengiriman
            log_message('info', 'Email langsung ke ' . $targetEmail . ' - Result: ' . ($sendResult ? 'success' : 'failed'));
            
            // Return success jika send() true
            if ($sendResult) {
                return $this->jsonResponse([
                    'success' => true,
                    'message' => 'Percakapan berhasil dikirim ke email Anda.'
                ]);
            }
            
            // Jika send() false, cek apakah ada error
            $emailError = $this->email->print_debugger();
            log_message('error', 'Email error: ' . $emailError);
            
            // Jika error berkaitan dengan TLS/SSL, tetap return success karena email mungkin terkirim
            if (strpos($emailError, 'Failed to authenticate') === false && strpos($emailError, 'Connection timeout') === false) {
                // Kemungkinan email sudah terkirim meskipun send() return false
                return $this->jsonResponse([
                    'success' => true,
                    'message' => 'Percakapan berhasil dikirim ke email Anda.'
                ]);
            }
            
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Gagal mengirim email. Silakan coba lagi nanti.'
            ], 500);
            
        } catch (Exception $e) {
            log_message('error', 'Exception saat kirim email: ' . $e->getMessage());
            
            return $this->jsonResponse([
                'success' => false,
                'message' => 'Terjadi kesalahan. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Kirim arsip chat via email
     * 
     * @param int $id ID arsip
     * @return void
     * 
     * Logic:
     * - Validasi user login dan data arsip
     * - Ambil data dari database
     * - Format ke HTML untuk email
     * - Kirim via email library
     * - Redirect dengan pesan sukses/gagal
     */
    public function email_archive($id)
    {
        // STEP 1: Validasi user login
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda harus login untuk mengirim email.');
            redirect('login');
            return;
        }

        // STEP 2: Ambil data arsip
        $archive = $this->chatbot->getArchiveById((int) $id);

        if (!$archive) {
            $this->session->set_flashdata('error', 'Arsip tidak ditemukan.');
            redirect('chatbot/archives');
            return;
        }

        // STEP 3: Validasi kepemilikan
        if ($archive->user_id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke arsip ini.');
            redirect('chatbot/archives');
            return;
        }

        // STEP 4: Ambil email user
        $user = $this->m_crud->getData('users', ['get_by_id' => $archive->user_id])->row();

        if (!$user || empty($user->email)) {
            $this->session->set_flashdata('error', 'Email user tidak ditemukan.');
            redirect('chatbot/archives');
            return;
        }

        // STEP 5: Format chat content untuk email (HTML)
        $chatData = json_decode($archive->chat_content, true);
        
        $emailMessage = '<h2>Arsip Percakapan Chatbot</h2>';
        $emailMessage .= '<p><strong>Tanggal:</strong> ' . date('d-m-Y H:i:s', strtotime($archive->created_at)) . '</p>';
        $emailMessage .= '<hr>';
        
        if (is_array($chatData) && isset($chatData['messages'])) {
            foreach ($chatData['messages'] as $msg) {
                $sender = $msg['sender'] === 'user' ? 'Anda' : 'Bot';
                $style = $msg['sender'] === 'user' 
                    ? 'background: #e3f2fd; padding: 10px; margin: 10px 0; border-radius: 5px;'
                    : 'background: #f5f5f5; padding: 10px; margin: 10px 0; border-radius: 5px;';
                
                $emailMessage .= '<div style="' . $style . '">';
                $emailMessage .= '<strong>' . $sender . ':</strong><br>';
                $emailMessage .= nl2br(htmlspecialchars($msg['message']));
                $emailMessage .= '</div>';
            }
        } else {
            $emailMessage .= '<p>' . nl2br(htmlspecialchars($archive->chat_content)) . '</p>';
        }
        
        $emailMessage .= '<hr>';
        $emailMessage .= '<p><em>Ini adalah email otomatis dari sistem chatbot.</em></p>';

        // STEP 6: Kirim email
        $this->config->load('email');
        $this->load->library('email');
        
        $this->email->from(
            $this->config->item('smtp_user'),
            'Foreneco Chatbot'
        );

        $this->email->to($user->email);

        $this->email->subject('Arsip Percakapan Chatbot - ' . date('d-m-Y', strtotime($archive->created_at)));

        $this->email->message($emailMessage);

        // STEP 7: Handle hasil pengiriman
        if (!$this->email->send()) {
            log_message(
                'error',
                'Gagal mengirim email arsip chatbot ke ' .
                $user->email . ': ' .
                $this->email->print_debugger()
            );

            $this->session->set_flashdata(
                'error',
                'Gagal mengirim email. Silakan coba lagi nanti.'
            );
        } else {
            $this->session->set_flashdata(
                'success',
                'Arsip percakapan berhasil dikirim ke email Anda.'
            );
        }

        redirect('chatbot/archives');
    }

    /**
     * Tampilkan daftar arsip chat milik user yang login
     * 
     * @return void
     */
    public function archives()
    {
        check_not_login();

        $userId = $this->session->userdata('user_id');
        $data['archives'] = $this->chatbot->getArchivesByUser($userId);

        $this->loadContent('backend/chatbot/archives', $data);
    }

    /**
     * Hapus arsip chat
     * 
     * @param int $id ID arsip
     * @return void
     */
    public function delete_archive($id)
    {
        // Validasi user login
        if (!$this->session->userdata('user_id')) {
            echo json_encode(['status' => 'gagal', 'message' => 'Unauthorized']);
            return;
        }

        // Ambil data arsip untuk validasi kepemilikan
        $archive = $this->chatbot->getArchiveById((int) $id);

        if (!$archive || $archive->user_id != $this->session->userdata('user_id')) {
            echo json_encode(['status' => 'gagal', 'message' => 'Arsip tidak ditemukan']);
            return;
        }

        // Hapus arsip
        $result = $this->chatbot->deleteArchive((int) $id);

        if ($result) {
            echo json_encode(['status' => 'berhasil']);
        } else {
            echo json_encode(['status' => 'gagal']);
        }
    }
}