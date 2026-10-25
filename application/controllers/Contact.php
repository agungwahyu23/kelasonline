<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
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

	public function list()
	{
		$list = $this->m_crud->getData('contact')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->name;
			$row[] = $dt->email;
			$row[] = $dt->phone;
			$row[] = substr($dt->content, 0, 100) . '...';

			$btn = '';
			if (can('update.contact')) {
				$btn .= anchor('contact/detail/' . $dt->id, ' Detail ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.contact')) {
				$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>';
			}
			$row[] = $btn;
			
			$data[] = $row;
		}

		$output = array(
			"draw" => @$_POST['draw'],
			"data" => $data,
		);

		//output to json format
		echo json_encode($output);
	}

	public function index()
	{
        $this->loadContent('backend/contact/index');
	}

	public function detail($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Data Detail';
		$data['contact'] = $this->m_crud->getData('contact', $param)->row();

		$this->loadContent('backend/contact/detail', $data);
	}

	public function delete($id) 
	{
		$result = $this->approval->delete('contact', $id);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
