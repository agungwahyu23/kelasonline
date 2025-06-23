<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
        $this->load->library('session');
        $this->load->helper(['form', 'url', 'custom']);
		// check_not_login();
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
		$list = $this->m_crud->getDataTransaction()->result();
		
		$data = array();
		$no = @$_POST['start'];
		foreach ($list as $dt) {
			$no++;
			$row = array();
			$row[] = $no;

			$row[] = $dt->code;
			$row[] = $dt->grand_total;
			$row[] = $dt->status;
			$row[] = $dt->payment_method;

			$row[] =  anchor('transaction/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
			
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
		$data['title']	= 'Data Transaksi';

        $this->loadContent('backend/transaction/index', $data);
	}

	public function edit($id) 
	{
		$param = [
			'get_by_id' => $id
		];

		$data['title'] = 'Edit Data';
		$transaction = $this->m_crud->getDataTransaction($param)->row();
		$data['transaction'] = $transaction;
		$data['transaction_detail'] = $this->m_crud->getDetailTransaction($transaction->id)->result();

		$this->loadContent('backend/transaction/edit', $data);
	}

	public function update($id) 
	{
		$input	= $_POST;

		$data = [
			'status'			=> $input['status']
		];

		$this->m_crud->update('transactions', $data, ['id' => $id]);
		redirect(site_url('transaction'));
	}

	public function cart()
	{
		$data['cart']	= $this->m_crud->getDataCart('cart')->result();
		// var_dump($data);die;

		$this->loadContent('frontend/transaction/cart', $data);
	}


	public function add_cart($id) 
	{
		$input	= $_POST;
		$auth = $this->session->userdata('username');

		$param = [
			'get_by_custom' => $auth,
			'custom_param'	=> 'username'
		];
		$user = $this->m_crud->getData('users', $param)->row();

		$data = [
			'user_id'		=> $user->id,
			'class_id'		=> $id
		];

		$this->m_crud->input('cart', $data);

		redirect(site_url('detail-course/'.$id));
	}
}
