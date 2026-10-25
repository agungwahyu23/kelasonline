<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->library('session');
		$this->load->library('permission');
		$this->load->library('email');
        $this->load->helper(['form', 'url']);
    }

    public function loadContent($page, $data = []) 
    {
        $this->load->view('frontend/partials/head', $data);
		$this->load->view('frontend/partials/header', $data);

		$this->load->view($page, $data);
        
		$this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
    }

	public function index()
	{
        $this->loadContent('frontend/index');
	}
	
    public function login()
	{
        $this->load->view('login');
	}

	// Proses login
    public function process_login() {
		
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('login');
        } else {
            $username 	= $this->input->post('username');
            $password 	= $this->input->post('password');
            $user 		= $this->m_crud->get_user($username);

			if (!$user) {
    			$this->session->set_flashdata('error', 'Username atau password salah');
                redirect('login');
			}

			if (sha1($password) === $user['password']) {
				if ($user['is_active'] != "1") {
					$this->session->set_flashdata('error', 'Akun Anda belum diverifikasi. Silakan cek email Anda.');
					redirect('login');
				}

				$this->session->set_userdata([
					'is_logged_in' => TRUE,
					'user_id'      => $user['id'],
					'username'     => $user['username'],
					'name'         => $user['name'],
					'email'        => $user['email'],
					'status'       => 'login',
					'role'         => $user['role_id'],
					'roles'        => $user['u_role_id'] == 1 ? 'siswa' : '',
					'role_name'    => $user['role_name'],
				]);

				// Load permission sekali
				$this->permission->loadUserPermissions($user['id']);
				if ($user['role_id'] ==  1) {
					redirect(site_url('/'));
				}else{
					redirect('dashboard');
				}
			}

			$this->session->set_flashdata('error', 'Username atau password salah');
            redirect('login');
        }
    }

	public function register() 
	{
		$this->load->view('register');	
	}

	// Proses register
    public function process_register() {
		$this->form_validation->set_rules('name', 'Nama', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('phone', 'Nomor Telepon', 'required|numeric');
		$this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('retype_password', 'Ulangi Password', 'required|matches[password]',
			array('matches' => 'Password tidak sama!')
		);

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('register');
			return;
		}
	
		$name 		= $this->input->post('name');
		$email 		= $this->input->post('email');
		$phone 		= $this->input->post('phone_code') . $this->input->post('phone');
		$gender 	= $this->input->post('gender');
		$username 	= $this->input->post('username');
		$password 	= $this->input->post('password');

		// Generate token verifikasi
		$token = bin2hex(random_bytes(32));

		$data_user = [
			'name'			=> $name,
			'email'			=> $email,
			'username'		=> $username,
			'password'		=> sha1($password),
			'role_id'		=> 1, //role sebagai siswa
			'created_at'	=> date('Y-m-d H:i:s'),
			'phone'			=> $phone,
			'gender'		=> $gender,
			'is_active'		=> 0, //active
			
			// Token verifikasi email
			'email_verification_token' => $token,
			
			// Jika kolom ini sudah ditambahkan
			'email_verification_expires_at' => date(
				'Y-m-d H:i:s',
				strtotime('+24 hours')
			),
		];

		$this->db->trans_begin();
		try {
			$this->m_crud->save_return('users', $data_user);

			if ($this->db->trans_status() === false) {
				throw new Exception('Gagal menyimpan data user.');
			}

			$this->db->trans_commit();
		} catch (\Throwable $e) {
			$this->db->trans_rollback();

			log_message(
				'error',
				'Register gagal: ' . $e->getMessage()
			);

			$this->session->set_flashdata(
				'error',
				'Registrasi gagal. Silakan coba lagi.'
			);

			redirect('register');
			return;
		}
		
		// ==========================
		// KIRIM EMAIL
		// ==========================
			$verification_url = site_url(
			'auth/verify_email/' . $token
		);

		$message = $this->load->view(
			'frontend/emails/verify_email',
			[
				'name' => $name,
				'verification_url' => $verification_url,
			],
			true
		);

		$this->email->from(
			$this->config->item('smtp_user'),
			'Foreneco'
		);

		$this->email->to($email);

		$this->email->subject(
			'Verifikasi Email'
		);

		$this->email->message($message);

		if (!$this->email->send()) {

			log_message(
				'error',
				'Gagal mengirim email verifikasi ke ' .
				$email . ': ' .
				$this->email->print_debugger()
			);

			$this->session->set_flashdata(
				'warning',
				'Registrasi berhasil, tetapi email verifikasi gagal dikirim. Silakan coba kirim ulang verifikasi.'
			);

			redirect('login');
			return;
		}

		// ==========================
		// SUCCESS
		// ==========================

		$this->session->set_flashdata(
			'success',
			'Registrasi berhasil! Silakan cek email Anda untuk melakukan verifikasi.'
		);

		redirect('login');
    }

	public function logout(){
		$this->session->sess_destroy();
		redirect(base_url('login'));
	}

	public function logout_member(){
		$this->session->sess_destroy();
		redirect(site_url('/'));
	}

	public function verify_email($token)
	{
		if (empty($token)) {
			show_error('Token verifikasi tidak ditemukan.');
			return;
		}

		$user = $this->db
			->where('email_verification_token', $token)
			->where('is_active', 0)
			->where(
				'email_verification_expires_at >=',
				date('Y-m-d H:i:s')
			)
			->get('users')
			->row();

		if (!$user) {
			show_error(
				'Link verifikasi tidak valid atau sudah kadaluarsa.'
			);
			return;
		}

		$this->db
			->where('id', $user->id)
			->update('users', [
				'is_active' => 1,
				'email_verified_at' => date('Y-m-d H:i:s'),
				'email_verification_token' => null,
				'email_verification_expires_at' => null,
				'updated_at' => date('Y-m-d H:i:s'),
			]);

		$this->session->set_flashdata(
			'success',
			'Email berhasil diverifikasi. Silakan login.'
		);

		redirect('login');
	}
}
