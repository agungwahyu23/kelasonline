<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends CI_Controller {

    public function __construct()
	{
		parent::__construct();
        $this->load->model('cms/Cms_model');
		$this->load->model('m_crud');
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
		
		$this->load->view($page, $data);
        
		$this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
    }

    public function view($slug)
    {
        $page = $this->Cms_model->get_page($slug);
        if (!$page) show_404();

        $sections = $this->Cms_model->get_sections($page->id);

        foreach ($sections as &$section) {
            $section->components = $this->Cms_model->get_components($section->id);
        }

        $data['page'] = $page;
        $data['sections'] = $sections;
        $data['categories'] = $this->m_crud->getData('categories')->result();
        $data['classes'] = $this->m_crud->getDataClasses('classes', ['limit' => 6])->result();
        $data['menu'] = $this->Cms_model->get_menu();
        $data['setting'] = $this->db->get('setting')->row();

        $session = $this->session->userdata('status');

        $this->load->view('frontend/partials/head', $data);
		
		if ($session == 'login') {
			$this->load->view('frontend/partials/header_home', $data);
		} else {
			$this->load->view('frontend/partials/header', $data);
		}
		
		// $this->load->view($page, $data);
        $this->load->view('frontend/cms/page', $data);
        
		$this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
    }
}