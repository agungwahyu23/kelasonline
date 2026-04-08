<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller {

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
        $data['menu'] = $this->Cms_model->get_menu();

        $this->loadContent('backend/cms/menu/index', $data);
    }

    public function create()
    {
        if ($this->input->post()) {

            $data = [
                'parent_id' => $this->input->post('parent_id'),
                'url' => $this->input->post('url'),
                'name' => $this->input->post('name'),
                'position' => $this->input->post('position'),
            ];

            $this->db->insert('cms_menu', $data);
            redirect(site_url('cms/menu'));
        }
        $data['cms_menus'] = $this->Cms_model->get_menu();

        $this->loadContent('backend/cms/menu/form', $data);
    }

    public function edit($id)
    {
        $data['menu'] = $this->db->get_where('cms_menu', ['id' => $id])->row();
        $data['cms_menus'] = $this->Cms_model->get_menu();

        if ($this->input->post()) {

            $update = [
                'parent_id' => $this->input->post('parent_id'),
                'url' => $this->input->post('url'),
                'name' => $this->input->post('name'),
                'position' => $this->input->post('position'),
            ];

            $this->db->where('id', $id)->update('cms_menu', $update);
            redirect(site_url('cms/menu'));
        }

        $this->loadContent('backend/cms/menu/form', $data);
    }

    public function delete($id)
    {
        $result = $this->db->delete('cms_menu', ['id' => $id]);

        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
    }
}