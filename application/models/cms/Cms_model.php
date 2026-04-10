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

    public function get_all_pages()
    {
        return $this->db->order_by('created_at', 'DESC')->get('cms_pages')->result();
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

    public function get_page_by_id($id)
    {
        return $this->db->get_where('cms_pages', ['id' => $id])->row();
    }

    public function insert_page($data)
    {
        return $this->db->insert('cms_pages', $data);
    }

    public function update_page($id, $data)
    {
        return $this->db->where('id', $id)->update('cms_pages', $data);
    }

    public function delete_page($id)
    {
        return $this->db->where('id', $id)->delete('cms_pages');
    }
}