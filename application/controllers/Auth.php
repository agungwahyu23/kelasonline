<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->library('session');
		$this->load->library('permission');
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
			// var_dump($user['role']);die;

			// ============ old code ===============
            // if ($user && sha1($password) === $user['password']) {
			// 	// cek role user
			// 	if ($user['role_id'] == '2' || $user['role_id'] == '3') {
			// 		$data_session = array(
			// 			'username' => $user['username'],
			// 			'name' => $user['name'],
			// 			'email' => $user['email'],
			// 			'status' => "login",
			// 			'role' => $user['role_id'],
			// 			'roles' => 'admin'
			// 		);
		 
			// 		$this->session->set_userdata($data_session);
	
			// 		redirect('dashboard');
			// 	} else {
			// 		$data_session = array(
			// 			'username' => $user['username'],
			// 			'name' => $user['name'],
			// 			'email' => $user['email'],
			// 			'status' => "login",
			// 			'role' => $user['role_id'],
			// 			'roles' => 'siswa'
			// 		);
		 
			// 		$this->session->set_userdata($data_session);
	
			// 		redirect(site_url('/'));
			// 	}
				
				
            // } else {
            //     $this->session->set_flashdata('error', 'Username atau password salah');
            //     redirect('login');
            // }
			// ============ old code ===============

			if (!$user) {
    			$this->session->set_flashdata('error', 'Username atau password salah');
                redirect('login');
			}

			if (sha1($password) === $user['password']) {
				$this->session->set_userdata([
					'user_id'  => $user['id'],
					'username' => $user['username'],
					'name'     => $user['name'],
					'email'    => $user['email'],
					'status'   => 'login'
				]);

				// Load permission sekali
				$this->permission->loadUserPermissions($user['id']);

				redirect('dashboard');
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
		$this->db->trans_begin(); // Start transaction
		try {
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
			}else {
				$name 		= $this->input->post('name');
				$email 		= $this->input->post('email');
				$phone 		= $this->input->post('phone_code') . $this->input->post('phone');
				$gender 	= $this->input->post('gender');
				$username 	= $this->input->post('username');
				$password 	= $this->input->post('password');
	
				$data_user = [
					'name'			=> $name,
					'email'			=> $email,
					'username'		=> $username,
					'password'		=> sha1($password),
					'role_id'		=> 1, //role sebagai siswa
					'created_at'	=> date('Y-m-d H:i:s'),
					'phone'			=> $phone,
					'gender'		=> $gender,
					'is_active'		=> 1, //active
				];
	
				$this->m_crud->input('users', $data_user);
				// Commit transaction if everything is successful
				$this->db->trans_commit();
	
				$this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
				redirect('login');
			}
		} catch (\Throwable $e) {
			// Rollback transaction if any error occurs
			$this->db->trans_rollback();
			log_message('error', $e->getMessage());
			redirect('register');
		}
    }

	public function logout(){
		$this->session->sess_destroy();
		redirect(base_url('login'));
	}

	public function logout_member(){
		$this->session->sess_destroy();
		redirect(site_url('/'));
	}
}
