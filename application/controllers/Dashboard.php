<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('custom');
		$this->load->model('m_crud');
		$this->load->model('cms/Cms_model');
		if ($this->router->fetch_method() !== 'view_certificate') {
			check_not_login();
		}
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

	public function my_certificates()
	{
		check_not_login();
		$user_id = $this->session->userdata('user_id');

		$certs = $this->db->select('c.*, cl.title as class_name, ct.name as template_name')
						  ->from('certificates c')
						  ->join('classes cl', 'cl.id = c.class_id', 'left')
						  ->join('certificates_template ct', 'ct.id = c.template_id', 'left')
						  ->where('c.user_id', $user_id)
						  ->where('c.assigned_at IS NOT NULL', null, false)
						  ->order_by('c.assigned_at', 'DESC')
						  ->get()->result();

		$data['certificates'] = $certs;
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
		$data['setting'] = $this->m_crud->getData('setting')->row();
		$this->loadContentHome('frontend/course/my_certificates', $data);
	}

	public function my_notifications()
	{
		check_not_login();
		$user_id = $this->session->userdata('user_id');
		$notifs = $this->db->where('user_id', $user_id)
						   ->order_by('created_at', 'DESC')
						   ->get('notifications')
						   ->result();
		// mark all as read
		$this->db->where('user_id', $user_id)->where('is_read', 0)->update('notifications', ['is_read' => 1]);

		$data['notifications'] = $notifs;
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
		$data['setting'] = $this->m_crud->getData('setting')->row();
		$this->loadContentHome('frontend/course/my_notifications', $data);
	}

	public function view_certificate($cert_id)
	{
		$cert = $this->db->select('c.*, cl.title as class_name, cl.description as class_description, ct.name as template_name, ct.template_html, ct.file_path as template_file')
						 ->from('certificates c')
						 ->join('classes cl', 'cl.id = c.class_id', 'left')
						 ->join('certificates_template ct', 'ct.id = c.template_id', 'left')
						 ->where('c.id', $cert_id)
						 ->get()->row();

		if (!$cert) {
			show_404();
			return;
		}

		$student = $this->db->get_where('users', ['id' => $cert->user_id])->row();
		$template = (object) array(
			'template_html' => $cert->template_html,
			'file_path' => $cert->template_file
		);

		$html = '';
		if (empty($template->file_path)) {
			$html = str_replace(
				array('{{STUDENT_NAME}}', '{{CLASS_NAME}}', '{{SCORE}}', '{{CERTIFICATE_CODE}}', '{{DATE}}'),
				array($student->name, $cert->class_name, $cert->score, $cert->certificate_code, date('d-m-Y', strtotime($cert->created_at))),
				$template->template_html
			);
		}

		$data = array(
			'student_name' => $student->name,
			'class_name' => $cert->class_name,
			'score' => $cert->score,
			'certificate_code' => $cert->certificate_code,
			'cert_url' => site_url('certificate/view/' . $cert->id),
			'html' => $html,
			'template' => $template,
			'menu' => $this->Cms_model->get_menu(),
			'categories' => $this->m_crud->getData('categories')->result(),
			'setting' => $this->m_crud->getData('setting')->row()
		);
		$this->loadContentHome('frontend/course/certificate_view', $data);
	}
}
