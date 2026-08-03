<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_history extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_log');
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
		$list = $this->m_log->getData()->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->user_name;
			$row[] = $dt->description;
			$row[] = $dt->created_at;

			$btn = '';
			if (can('update.log_history')) {
				$btn .= anchor('log-history/edit/' . $dt->id, ' Detail ', ' class="btn btn-warning btn-sm" ');
			}
			// if (can('delete.log_history')) {
			// 	$btn .= '  <button class="btn btn-danger btn-sm delete" data-id=' . "'" . $dt->id . "'" . '>Hapus</button>';
			// }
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
        $this->loadContent('backend/log_history/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/log_history/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'name'			=> $input['name'],
			'description'	=> $input['description']
		];

		$this->m_log->input('log_history', $data);

		redirect(site_url('log_history'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Detail Data';
		$data['log_history'] = $this->m_log->getById($id)->row();

		$this->loadContent('backend/log_history/edit', $data);
	}

	public function delete($id) 
	{
		$result = $this->m_log->delete('log_history', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
