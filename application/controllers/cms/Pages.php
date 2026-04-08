<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms/Cms_model');
        $this->load->model('m_crud');
        $this->load->library('session');
        $this->load->helper(['form', 'url', 'custom']);
		check_not_login();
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

    public function index()
    {
        $data['pages'] = $this->db->get('cms_pages')->result();
        $data['menu'] = $this->Cms_model->get_menu();

        $this->load->view('backend/partials/header');
        $this->load->view('backend/cms/pages/index', $data);
        $this->load->view('backend/partials/footer');
    }

    public function create()
    {
        if ($this->input->post()) {

            $data = [
                'title' => $this->input->post('title'),
                'slug' => url_title($this->input->post('title'), 'dash', true),
                'status' => $this->input->post('status')
            ];

            $this->db->insert('cms_pages', $data);
            redirect('cms/pages');
        }

        $this->load->view('backend/partials/header');
        $this->load->view('backend/cms/pages/form');
        $this->load->view('backend/partials/footer');
    }

    public function edit($id)
    {
        $data['page'] = $this->db->get_where('cms_pages', ['id' => $id])->row();

        if ($this->input->post()) {

            $update = [
                'title' => $this->input->post('title'),
                'status' => $this->input->post('status')
            ];

            $this->db->where('id', $id)->update('cms_pages', $update);
            redirect('cms/pages');
        }

        $this->load->view('backend/partials/header');
        $this->load->view('backend/cms/pages/form', $data);
        $this->load->view('backend/partials/footer');
    }

    public function delete($id)
    {
        $this->db->delete('cms_pages', ['id' => $id]);
        redirect('cms/pages');
    }
}