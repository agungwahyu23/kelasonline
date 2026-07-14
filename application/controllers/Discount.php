<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Discount extends CI_Controller {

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
		$list = $this->m_crud->getData('discount')->result();
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->title;
			$row[] = $dt->code;
			$row[] = $dt->type;
			$row[] = $dt->disc_value;

			$btn = '';
			if (can('update.discount')) {
				$btn .= anchor('discount/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.discount')) {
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
        $this->loadContent('backend/discount/index');
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';

		$this->loadContent('backend/discount/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'code'			=> $input['code'],
			'type'			=> $input['type'],
			'disc_value'	=> $input['disc_value'],
			'title'			=> $input['title'],
			'date_start'	=> $input['date_start'],
			'date_end'		=> $input['date_end'],
			'status'		=> $input['status'],
		];

		$this->m_crud->input('discount', $data);

		redirect(site_url('discount'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['discount'] = $this->m_crud->getData('discount', $param)->row();

		$this->loadContent('backend/discount/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'code'			=> $input['code'],
			'type'			=> $input['type'],
			'disc_value'	=> $input['disc_value'],
			'title'			=> $input['title'],
			'date_start'	=> $input['date_start'],
			'date_end'		=> $input['date_end'],
		];

		$this->m_crud->update('discount', $data, ['id' => $id]);
		redirect(site_url('discount'));
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('discount', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}
}
