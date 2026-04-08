<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_model extends CI_Model {

    public function get_page($slug)
    {
        return $this->db->get_where('cms_pages', [
            'slug' => $slug,
            'status' => 'publish'
        ])->row();
    }

    public function get_sections($page_id)
    {
        return $this->db->order_by('position', 'ASC')
            ->get_where('cms_sections', [
                'page_id' => $page_id,
                'status' => 1
            ])->result();
    }

    public function get_components($section_id)
    {
        return $this->db->order_by('position', 'ASC')
            ->get_where('cms_components', [
                'section_id' => $section_id
            ])->result();
    }

    public function get_menu()
    {
        return $this->db->order_by('position','ASC')
            ->get('cms_menu')->result();
    }
}