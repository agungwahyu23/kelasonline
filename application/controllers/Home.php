<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

	
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('custom');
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
	
    public function course()
	{
        $this->loadContent('frontend/course');
	}

	public function course_detail($id, $data = [])
	{
		add_head_content('<link href="https://fonts.googleapis.com/css?family=Open+Sans:400,300,700" rel="stylesheet" type="text/css">');
		add_head_content('<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.4/jquery.min.js"></script>');
		add_head_content('<script src="' . base_url('assets/frontend/js/vendor/jquery-1.12.4.min.js') . '"></script>');
		add_head_content('<script type="text/javascript" src="https://www.elevateweb.co.uk/wp-content/themes/radial/jquery.elevatezoom.min.js"></script>');

		$this->load->view('frontend/partials/head', $data);
		$this->load->view('frontend/partials/header', $data);

        $this->load->view('frontend/course_detail');

		// $this->load->view('frontend/partials/footer', $data);
		$this->load->view('frontend/partials/js', $data);
	}
}
