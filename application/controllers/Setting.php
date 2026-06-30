<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends CI_Controller {
    public function __construct() {
        parent::__construct();
		$this->load->model('m_crud');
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
        $data['title'] = 'Pengaturan Website';
        $data['setting'] = $this->db->get('setting')->row();
        
        // Fetch footer_links from settings table
        // $footer_setting = $this->db->get('setting_footer')->result();
        // $data['footers'] = $footer_setting;
        
        // Fetch sliders
        // $data['sliders'] = $this->db->get('setting_slider')->result();
        
        $this->loadContent('backend/setting/index', $data);
	}

    public function footer() 
    {
        // Fetch footer_links from settings table
        $footer_setting = $this->db->get('setting_footer')->result();
        $data['footers'] = $footer_setting;

        $this->loadContent('backend/setting/s_footer', $data);
    }
    
    public function slider() 
    {
        // Fetch sliders
        $data['sliders'] = $this->db->get('setting_slider')->result();

        $this->loadContent('backend/setting/s_slider', $data);
    }

    public function header_store()
    {
        $input	= $this->input->post();
        $data['title'] = $input['title'];
        $data['description'] = $input['description'];
        $data['facebook'] = $input['facebook'];
        $data['instagram'] = $input['instagram'];
        $data['phone'] = $input['phone'];
        $data['email'] = $input['email'];
        $data['slider'] = $input['slider'];
        $data['syarat_ketentuan'] = $input['syarat_ketentuan'];
        $data['privacy_policy'] = $input['privacy_policy'];

        // Upload Logo
        if (!empty($_FILES['logo']['name'])) {
            $image_name 	= 'logo_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	
            
            $config['upload_path']   = FCPATH . 'upload/logo/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = $image_name;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('logo')) {
                $upload_data = $this->upload->data();
                $data['logo'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect(site_url('settings'));
            }
        }

        $current_setting = $this->db->get('setting')->row();
        $this->m_crud->update('setting', $data, ['id' => $current_setting->id]);

        $this->session->set_flashdata('success', 'Data header berhasil diupdate!');

        redirect(site_url('settings'));
    }

    public function footer_store()
    {
        $input	= $this->input->post();
        $data['col'] = $input['col'];
        $data['text'] = $input['text'];
        $data['type'] = $input['type'];
        $data['url'] = $input['url'];

        $save = $this->m_crud->save_return('setting_footer', $data);

        if ($save) {
            $this->session->set_flashdata('success', 'Data footer berhasil disimpan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data footer!');
        }

        redirect(site_url('settings'));
    }

    public function footer_delete($id)
    {
        $result = $this->m_crud->delete_return('setting_footer', $id);

        if ($result) {
            $this->session->set_flashdata('success', 'Data footer berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data footer!');
        }

        redirect(site_url('settings'));
    }
    public function slider_store()
    {
        if (!empty($_FILES['slider']['name'])) {
            $config['upload_path']   = FCPATH . 'upload/slider/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;

            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if ($this->upload->do_upload('slider')) {
                $upload_data = $this->upload->data();
                $data['name'] = $upload_data['file_name'];
                $data['sort'] = $this->input->post('sort');
                
                $this->m_crud->save_return('setting_slider', $data);
                $this->session->set_flashdata('success_slider', 'Slider berhasil disimpan!');
            } else {
                $this->session->set_flashdata('error_slider', $this->upload->display_errors());
            }
        } else {
            $this->session->set_flashdata('error_slider', 'Silakan pilih file gambar!');
        }

        redirect(site_url('settings'));
    }

    public function delete_slider($id)
    {
        $slider = $this->db->get_where('setting_slider', ['id' => $id])->row();
        if ($slider) {
            $filename = $slider->name;
            $result = $this->m_crud->delete_return('setting_slider', $id);

            if ($result) {
                $path = FCPATH . 'upload/slider/' . $filename;
                if (file_exists($path)) {
                    unlink($path);
                }
                $this->session->set_flashdata('success_slider', 'Slider berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error_slider', 'Gagal menghapus data slider!');
            }
        } else {
            $this->session->set_flashdata('error_slider', 'Data tidak ditemukan!');
        }
        redirect(site_url('settings'));
    }
}

