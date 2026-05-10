<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('custom');
		$this->load->model('m_crud');
		$this->load->model('cms/Cms_model');
		check_not_login();
		$this->db->query("SET SQL_MODE=''");
	}

    public function loadContent($page, $data = []) 
    {
        $this->load->view('backend/partials/head', $data);
		$this->load->view('backend/partials/navbar', $data);
		$this->load->view('backend/partials/sidebar', $data);
		$data['setting'] = $this->db->get('setting')->row();

		$this->load->view($page, $data);
        
		$this->load->view('backend/partials/footer', $data);
		$this->load->view('backend/partials/js', $data);
    }

	public function loadContentHome($page, $data = []) 
    {
        $this->load->view('frontend/partials/head', $data);
		$this->load->view('frontend/partials/header_home', $data);

		$this->load->view($page, $data);
        
		$this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
    }

	public function index()
	{
		$data['top_class'] = $this->m_crud->getTopClass()->result();
		$tables_to_count = ['users', 'classes', 'transactions'];
		$data['total_data'] = $this->m_crud->getTotalDashboard($tables_to_count);

        $this->loadContent('backend/dashboard', $data);
	}
	
    public function login()
	{
        $this->load->view('login');
	}

	public function home() 
	{
		$this->loadContentHome('backend/home');
	}
	
	public function my_course() 
	{
		$auth = $this->session->userdata('username'); 
        $param = [ 
            'get_by_custom' => $auth, 
            'custom_param'  => 'username' 
        ]; 
        $user = $this->m_crud->getData('users', $param)->row(); 
 
        $paramClass = [ 
            'get_by_custom' => $user->id, 
            'custom_param'  => 'enrollments.user_id' 
        ]; 
        $data['classes'] = $this->m_crud->getUserClasses('enrollments', $paramClass)->result();
 
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
        $this->loadContentHome('frontend/course/my_course', $data); 
	}

	public function setting() 
	{
		$data['title'] = 'Pengaturan';
		$data['setting'] = $this->m_crud->getData('setting')->row();

		$this->loadContent('backend/setting/index', $data);
	}

	public function setting_store() 
	{
		$input	= $_POST;

		$data = [
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'email'				=> $input['email'],
			'phone'				=> $input['phone'],
			'instagram'			=> $input['instagram'],
			'facebook'			=> $input['facebook'],
			'twitter'			=> $input['twitter']
		];
		
		$setting = $this->db->get('setting')->row();
		if ($setting) {
			$this->db->where('id', $setting->id)->update('setting', $data);
		} else {
			$this->db->insert('setting', $data);
		}

		redirect(site_url('setting'));
	}
}
