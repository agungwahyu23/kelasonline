<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approval_request extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
		$this->load->model('m_master');
        $this->load->library('session');
		$this->load->library('Approval');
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
		$list = $this->m_crud->getData('approval_requests')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = ucwords($dt->module);
			$row[] = ucwords($dt->action);
			$row[] = ucwords($dt->status);

			$btn = '';
			// if (can('update.categories')) {
				$btn .= anchor('approval_request/edit/' . $dt->id, ' Detail ', ' class="btn btn-warning btn-sm" ');
			// }
			if ($dt->status != 'approved') {
				$btn .= '  <button class="btn btn-success btn-sm terima" data-id=' . "'" . $dt->id . "'" . '>Terima</button>';
			}
			if ($dt->status != 'rejected') {
				$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Tolak</button>';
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
        $this->loadContent('backend/approval_request/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/approval_request/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'name'			=> $input['name'],
			'description'	=> $input['description']
		];

		$this->approval->create('categories',$data);
		// $this->m_crud->input('categories', $data);

		redirect(site_url('categories'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Detail Data';
		$data['approval_request'] = $this->m_crud->getData('approval_requests', $param)->row();

		$this->loadContent('backend/approval_request/edit', $data);
	}

	public function approve($id) 
	{
		$result = $this->approval->approve($id);
        
        if ($result == true) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function reject($id) 
	{
		$result = $this->approval->reject($id);
		// $result = $this->m_crud->delete('categories', ['id' => $id]);
        
        if ($result == true) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
