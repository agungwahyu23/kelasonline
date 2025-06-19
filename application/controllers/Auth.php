<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct() {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->library('session');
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

            if ($user && sha1($password) === $user['password']) {
				// cek role user
				if ($user['role'] == 'admin') {
					$data_session = array(
						'username' => $user['username'],
						'name' => $user['name'],
						'email' => $user['email'],
						'status' => "login",
						'role' => $user['role_id']
					);
		 
					$this->session->set_userdata($data_session);
	
					redirect('dashboard');
				} else {
					$data_session = array(
						'username' => $user['username'],
						'name' => $user['name'],
						'email' => $user['email'],
						'status' => "login",
						'role' => $user['role_id']
					);
		 
					$this->session->set_userdata($data_session);
	
					redirect(site_url('/'));
				}
				
				
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah');
                redirect('login');
            }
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
			$this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        	$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

			if ($this->form_validation->run() == FALSE) {
				$this->load->view('register');
			}else {
				$name 		= $this->input->post('name');
				$email 		= $this->input->post('email');
				$phone 		= $this->input->post('phone');
				$gender 	= $this->input->post('gender');
				$username 	= $this->input->post('username');
				$password 	= $this->input->post('password');
	
				$data_user = [
					'name'			=> $name,
					'email'			=> $email,
					'username'		=> $username,
					'password'		=> sha1($password),
					'role'			=> 'student', //role sebagai siswa
					'created_at'	=> date('Y-m-d H:i:s')
				];
	
				$this->m_crud->input('users', $data_user);
				$user_id = $this->db->insert_id();
	
				$data_student = [
					'name'	=> $name,
					'user_id'	=> $user_id,
					'email'	=> $email,
					'phone'	=> $phone,
					'gender'	=> $gender,
					'is_active'	=> 1, //active
					'created_at'	=> date('Y-m-d')
				];
	
				$this->m_crud->input('student', $data_student);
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
