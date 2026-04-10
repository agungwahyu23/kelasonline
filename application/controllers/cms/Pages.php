<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {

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
        $data['pages'] = $this->cms_model->get_all_pages();
        $this->loadContent('backend/cms/pages/index', $data);
    }

    public function create()
    {
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->loadContent('backend/cms/pages/form');
        } else {
            $data = [
                'title'  => $this->input->post('title'),
                'slug'   => url_title($this->input->post('title'), 'dash', TRUE),
                'status' => $this->input->post('status'),
            ];

            $this->cms_model->insert_page($data);
            $this->session->set_flashdata('success', 'Data berhasil disimpan');
            redirect('cms/pages');
        }
    }

    public function edit($id)
    {
        $data['page'] = $this->cms_model->get_page_by_id($id);
        if (!$data['page']) {
            show_404();
        }

        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->loadContent('backend/cms/pages/form', $data);
        } else {
            $update = [
                'title'  => $this->input->post('title'),
                'slug'   => url_title($this->input->post('title'), 'dash', TRUE),
                'status' => $this->input->post('status'),
            ];

            $this->cms_model->update_page($id, $update);
            $this->session->set_flashdata('success', 'Data berhasil diperbarui');
            redirect('cms/pages');
        }
    }

    public function delete($id)
    {
        if ($this->input->is_ajax_request()) {
            if ($this->cms_model->delete_page($id)) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false]);
            }
        } else {
            $this->cms_model->delete_page($id);
            redirect('cms/pages');
        }
    }

    private function _rules() 
    {
        $this->form_validation->set_rules('title', 'Judul', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }
}