<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms/Cms_model');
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
        $data['menu'] = $this->Cms_model->get_menu();
        $data['pages'] = $this->Cms_model->get_all_pages();
        $this->loadContent('backend/cms/pages/index', $data);
    }

    public function create()
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->loadContent('backend/cms/pages/form');
        } else {
            $data = [
                'title'  => $this->input->post('title'),
                'slug'   => url_title($this->input->post('title'), 'dash', TRUE),
                'status' => $this->input->post('status'),
            ];

            $this->Cms_model->insert_page($data);
            $this->session->set_flashdata('success', 'Data berhasil disimpan');
            redirect('cms/pages');
        }
    }

    public function edit($id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $data['page'] = $this->Cms_model->get_page_by_id($id);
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

            $this->Cms_model->update_page($id, $update);
            $this->session->set_flashdata('success', 'Data berhasil diperbarui');
            redirect('cms/pages');
        }
    }

    public function delete($id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        if ($this->input->is_ajax_request()) {
            if ($this->Cms_model->delete_page($id)) {
                echo json_encode(['status' => true]);
            } else {
                echo json_encode(['status' => false]);
            }
        } else {
            $this->Cms_model->delete_page($id);
            redirect('cms/pages');
        }
    }

    // Page Layout / Sections Management
    public function sections($id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $data['page'] = $this->Cms_model->get_page_by_id($id);
        if (!$data['page']) show_404();

        $data['sections'] = $this->Cms_model->get_page_sections($id);
        
        // Load components for each section
        foreach($data['sections'] as $s) {
            $s->components = $this->Cms_model->get_section_components($s->id);
        }

        $this->loadContent('backend/cms/pages/sections', $data);
    }

    public function add_section($page_id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $type = $this->input->post('section_type');
        if($type) {
            $data = [
                'page_id' => $page_id,
                'section_type' => $type,
                'position' => 0,
                'status' => 1
            ];
            $section_id = $this->Cms_model->insert_section($data);
            
            // Create default blank component for the section
            $this->Cms_model->insert_component(['section_id' => $this->db->insert_id(), 'content' => '{}', 'position' => 0]);

            $this->session->set_flashdata('success', 'Section berhasil ditambahkan');
        }
        redirect('cms/pages/sections/' . $page_id);
    }

    public function delete_section($id, $page_id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $this->Cms_model->delete_section($id);
        $this->session->set_flashdata('success', 'Section berhasil dihapus');
        redirect('cms/pages/sections/' . $page_id);
    }

    public function update_section_content($section_id, $page_id)
    {
        $data['menu'] = $this->Cms_model->get_menu();
        $content = $this->input->post('content'); // This should be JSON or handled per type
        $comp_id = $this->input->post('component_id');
        
        $this->Cms_model->update_component($comp_id, ['content' => json_encode($content)]);
        
        $this->session->set_flashdata('success', 'Konten section berhasil diperbarui');
        redirect('cms/pages/sections/' . $page_id);
    }

    private function _rules() 
    {
        $this->form_validation->set_rules('title', 'Judul', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');
        $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
    }
}