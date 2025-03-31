<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('custom');
		check_not_login();
	}

    public function loadContent($page, $data = []) 
    {
        $this->load->view('backend/partials/head', $data);
		$this->load->view('backend/partials/navbar', $data);
		$this->load->view('backend/partials/sidebar', $data);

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
        $this->loadContent('backend/dashboard');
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
		$this->loadContentHome('backend/my_course');
	}
}
