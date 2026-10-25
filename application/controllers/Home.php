<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
		$this->load->model('cms/Cms_model');
		$this->load->helper('custom');
	}
	
    public function loadContent($page, $data = []) 
    {
		$session = $this->session->userdata('status');

        $this->load->view('frontend/partials/head', $data);
		
		if ($session == 'login') {
			$this->load->view('frontend/partials/header_home', $data);
		} else {
			$this->load->view('frontend/partials/header', $data);
		}
		
		$data['setting'] = $this->db->get('setting')->row();
		$data['sliders'] = $this->db->order_by('sort', 'ASC')->get('setting_slider')->result();
		$this->load->view($page, $data);
        
		$this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
    }

	public function index()
	{
		$param = [
			'limit' => 3
		];

		$data['categories'] = $this->m_crud->getData('categories')->result();
		$data['classes'] = $this->m_crud->getDataClasses('classes', $param)->result();
		$data['setting'] = $this->db->get('setting')->row();
		$data['menu'] = $this->Cms_model->get_menu();
		$data['sliders'] = $this->db->get('setting_slider')->result();

        $this->loadContent('frontend/index', $data);
		// $this->load->view('frontend/coomingsoon');
	}

	public function about()
	{
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
		$this->loadContent('frontend/about', $data);	
	}
	
    public function course()
	{
		$query_param = isset($_GET['category']) ? $_GET['category'] : null;
		$fileterParam = [];
		if ($query_param != '' || $query_param != null) {
			$category = $this->db->like('name', $query_param)->get('categories')->row();
			$fileterParam = [
				'custom_param' => 'category_id',
				'get_by_custom' => $category->id
			];
		}

		$data['categories'] = $this->m_crud->getData('categories')->result();
		$data['classes']	= $this->m_crud->getDataClasses('classes', $fileterParam)->result();
		$data['menu'] = $this->Cms_model->get_menu();

        $this->loadContent('frontend/course', $data);
	}

	public function course_detail($id, $data = [])
	{
		$param = [
			'get_by_id' => $id
		];
		$data['detail'] = $this->m_crud->getData('classes', $param)->row();
		$auth = $this->session->userdata('username');
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();

		add_head_content('<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,700" rel="stylesheet" type="text/css">');
		add_head_content('<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4/jquery.min.js"></script>');
		add_head_content('<script src="' . base_url('assets/frontend/js/vendor/jquery-1.12.4.min.js') . '"></script>');
		add_head_content('<script type="text/javascript" src="https://www.elevateweb.co.uk/wp-content/themes/radial/jquery.elevatezoom.min.js"></script>');

		$this->load->view('frontend/partials/head', $data);

		// lakukan pengecekan untuk header
		if ($auth) {
			$this->load->view('frontend/partials/header_home', $data);
		} else {
			$this->load->view('frontend/partials/header', $data);
		}
		
        $this->load->view('frontend/course_detail', $data);

		$this->load->view('frontend/partials/js', $data);
	}

	public function syarat_ketentuan() 
	{
		$data['menu'] = $this->Cms_model->get_menu();
		$data['setting'] = $this->db->get('setting')->row();

		$this->loadContent('frontend/syarat_ketentuan', $data);
	}
	
	public function kebijakan_privasi() 
	{
		$data['menu'] = $this->Cms_model->get_menu();
		$data['setting'] = $this->db->get('setting')->row();

		$this->loadContent('frontend/kebijakan_privasi', $data);
	}

	public function submit_contact() 
	{
		
		$input = $this->input->post();
		$slug = $input['page'];
		
		$page = $this->Cms_model->get_page($slug);
        if (!$page) show_404();

		$data = [
			'name' => $input['name'],
			'phone' => $input['phone'],
			'email' => $input['email'],
			'content' => $input['content'],
		];

		$this->m_crud->save_return('contact', $data);

		$this->session->set_flashdata(
			'success',
			'Data berhasil dikirim.'
		);

		redirect('page/' . $slug);
	}
}
