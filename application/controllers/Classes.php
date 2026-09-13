<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Classes extends CI_Controller {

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
		$list = $this->m_crud->getDataClasses('classes')->result();
		
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->title;
			$row[] = $dt->category_name;
			$row[] = $dt->price;
			$row[] = $dt->status ?? '-';

			$btn = '';
			$btn .= anchor('section/index/' . $dt->id, ' Section ', ' class="btn btn-primary btn-sm" ');
			if (can('update.classes')) {
				$btn .= anchor('classes/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			}
			if (can('delete.classes')) {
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
		$data['title']	= 'Data Kelas';

        $this->loadContent('backend/classes/index', $data);
	}

	public function create() 
	{
		$data['title'] = 'Tambah Data';
		$data['categories'] = $this->m_crud->getData('categories')->result();

		$this->loadContent('backend/classes/create', $data);
	}

	public function store() 
	{
		$input	= $_POST;

		$data = [
			'category_id'		=> $input['category_id'],
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'price_promo'		=> $input['price_promo'],
			'price'				=> $input['price'],
			'status'			=> $input['status'],
		];

		if ($_FILES['thumbnail']['name'] != 4 && isset($_FILES['thumbnail']['name'])) {
			$image_name 	= 'imgclasses_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

			$config['upload_path'] = './upload/classes/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['max_size'] = '2048'; //maksimum besar file 2M
			$config['file_name'] = $image_name;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if ($this->upload->do_upload('thumbnail')) {
				$gbr = $this->upload->data();
				$data['thumbnail'] = $gbr['file_name'];
			} else {
				redirect('classes');
			}
		}

		$this->m_crud->input('classes', $data);

		redirect(site_url('classes'));
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$data['categories'] = $this->m_crud->getData('categories')->result();
		$data['classes'] = $this->m_crud->getData('classes', $param)->row();

		$this->loadContent('backend/classes/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'category_id'		=> $input['category_id'],
			'title'				=> $input['title'],
			'description'		=> $input['description'],
			'price_promo'		=> $input['price_promo'],
			'price'				=> $input['price'],
			'status'			=> $input['status'],
		];

		if ($_FILES['thumbnail']['name'] != "" && isset($_FILES['thumbnail']['name'])) {
			$image_name 	= 'imgclasses_' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

			$config['upload_path'] = './upload/classes/';
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['max_size'] = '2048'; //maksimum besar file 2M
			$config['file_name'] = $image_name;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if ($this->upload->do_upload('thumbnail')) {
				$gbr = $this->upload->data();
				$data['thumbnail'] = $gbr['file_name'];
			} else {
				redirect('classes');
			}
		}

		$this->m_crud->update('classes', $data, ['id' => $id]);
		redirect(site_url('classes'));
	}

	public function delete($id) 
	{
		$result = $this->m_crud->delete('classes', ['id' => $id]);
        
        if ($result > 0) {
			$out['status'] = 'berhasil';
		} else {
			$out['status'] = 'gagal';
		}
	}

	public function delete_thumbnail($id) 
	{
		$class = $this->m_crud->getData('classes', ['get_by_id' => $id])->row();
		if ($class && !empty($class->thumbnail)) {
			$this->m_crud->update('classes', ['thumbnail' => null], ['id' => $id]);
			$out['status'] = 'success';
		} else {
			$out['status'] = 'gagal';
		}
		echo json_encode($out);
	}
}
