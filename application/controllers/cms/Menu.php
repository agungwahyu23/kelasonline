<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms/Cms_model', 'cms_model');
        $this->load->library(['session', 'form_validation']);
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
        $data['menu'] = $this->cms_model->get_menu();
        $this->loadContent('backend/cms/menu/index', $data);
    }

    public function create()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $data['cms_menus'] = $this->cms_model->get_menu();
            $this->loadContent('backend/cms/menu/form', $data);
        } else {
            $data = [
                'parent_id' => $this->input->post('parent_id') ?: 0,
                'name'      => $this->input->post('name'),
                'url'       => $this->input->post('url'),
                'position'  => $this->input->post('position') ?: 0,
            ];

            $this->cms_model->insert_menu($data);
            $this->session->set_flashdata('success', 'Menu berhasil disimpan');
            redirect('cms/menu');
        }
    }

    public function edit($id)
    {
        $data['menu'] = $this->db->get_where('cms_menu', ['id' => $id])->row();
        if (!$data['menu']) show_404();

        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $data['cms_menus'] = $this->cms_model->get_menu();
            $this->loadContent('backend/cms/menu/form', $data);
        } else {
            $update = [
                'parent_id' => $this->input->post('parent_id') ?: 0,
                'name'      => $this->input->post('name'),
                'url'       => $this->input->post('url'),
                'position'  => $this->input->post('position') ?: 0,
            ];

            $this->cms_model->update_menu($id, $update);
            $this->session->set_flashdata('success', 'Menu berhasil diperbarui');
            redirect('cms/menu');
        }
    }

    public function delete($id)
    {
        if ($this->input->is_ajax_request()) {
            if ($this->cms_model->delete_menu($id)) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false]);
            }
        } else {
            $this->cms_model->delete_menu($id);
            redirect('cms/menu');
        }
    }

    private function _rules() 
    {
        $this->form_validation->set_rules('name', 'Nama Menu', 'required|trim');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }
}