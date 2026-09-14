<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_crud');
		$this->load->model('cms/Cms_model');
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

			$btn = '';
			if (can('update.transactions')) {
				$btn .= anchor('transaction/edit/' . $dt->id, ' Edit ', ' class="btn btn-warning btn-sm" ');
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
		// cek jika terbayar maka create or update enrollment
		$transaction = $this->m_crud->getDataTransaction(['get_by_id' => $id])->row();
		$transaction_detail = $this->m_crud->getDetailTransaction($transaction->id)->result_array();

		// untuk setiap detail transaksi, lakukan insert atau update pada enrollments
		foreach ($transaction_detail as $detail) {
			$class_id = $detail['class_id'];
			$status = $input['status'] == 'paid' ? 'active' : 'pending';

			$existing = $this->db->get_where('enrollments', [
				'user_id' => $transaction->user_id,
				'class_id' => $class_id
			])->row();

			if ($existing) {
				// update status jika sudah ada
				$this->db->where('id', $existing->id)->update('enrollments', [
					'status' => $status,
				]);
			} else {
				// insert baru jika belum ada
				$this->db->insert('enrollments', [
					'user_id' => $transaction->user_id,
					'class_id' => $class_id,
					'status' => $status,
					'created_at' => date('Y-m-d H:i:s')
				]);
			}
		}
		redirect(site_url('transaction'));
	}

	public function cart()
	{
		$data['cart']	= $this->m_crud->getDataCart('cart')->result();
		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
		$auth = $this->session->userdata('username');

		$this->load->view('frontend/partials/head', $data);

		// lakukan pengecekan untuk header
		if ($auth) {
			$this->load->view('frontend/partials/header_home', $data);
		} else {
			$this->load->view('frontend/partials/header', $data);
		}
		

        $this->load->view('frontend/transaction/cart', $data);

		$this->load->view('frontend/partials/js', $data);
	}


	public function add_cart() 
	{
		$auth = $this->session->userdata('username');
		$response = ['status' => false, 'message' => 'Terjadi kesalahan'];
		$class_id = $this->input->post('class_id');

		if (!$auth) {
			$response = ['status' => false, 'message' => 'Silakan login terlebih dahulu'];
			echo json_encode($response);
			return;
		}

		if (!$class_id) {
			$response = ['status' => false, 'message' => 'ID kelas tidak ditemukan'];
			echo json_encode($response);
			return;
		}

		$param = [
			'get_by_custom' => $auth,
			'custom_param'	=> 'username'
		];
		$user = $this->m_crud->getData('users', $param)->row();

		if (!$user) {
			$response = ['status' => false, 'message' => 'User tidak ditemukan'];
			echo json_encode($response);
			return;
		}

		// Cek apakah kelas sudah ada di cart
		$cek = $this->m_crud->getData('cart', [
			'get_by_custom' => $user->id,
			'custom_param' => 'user_id',
			'get_by_custom2' => $class_id,
			'custom_param2' => 'class_id'
		])->num_rows();

		if ($cek > 0) {
			$response = ['status' => false, 'message' => 'Kelas sudah ada di keranjang'];
		} else {
			$data = [
				'user_id'	=> $user->id,
				'class_id'	=> $class_id
			];
			$this->m_crud->input('cart', $data);
			$response = ['status' => true, 'message' => 'Kelas berhasil dimasukkan ke keranjang'];
		}

		echo json_encode($response);
	}

	public function delete_cart($id)
	{
		$response = ['status' => false, 'message' => 'Gagal menghapus item'];

		if ($id) {
			$deleted = $this->m_crud->delete('cart', ['id' => $id]);
			if ($deleted) {
				$response = ['status' => true, 'message' => 'Item berhasil dihapus'];
			}
		}

		echo json_encode($response);
	}

	public function process_to_checkout() 
	{
		$id = $this->input->post('cart_id');
		$auth = $this->session->userdata('username');
		$discount = 0; //ini bisa dibuat dinamis

		$data['menu'] = $this->Cms_model->get_menu();
		$data['categories'] = $this->m_crud->getData('categories')->result();
		
		$param = [
			'get_by_ids' => $id
		];
		$data['cart_items'] = $this->m_crud->getDataCart('cart', $param)->result();

		$data['grand_total'] = array_sum(array_column($data['cart_items'], 'total'));
		// $data['total_after_disc'] = $data['grand_total'] - $discount;
		$data['tax'] = $data['grand_total'] * 0.11;

		$data['final_price'] = $data['grand_total'] + $data['tax'];
		// $data['final_price'] = $data['total_after_disc'];

		$this->load->view('frontend/partials/head', $data);

		// lakukan pengecekan untuk header
		if ($auth) {
			$this->load->view('frontend/partials/header_home', $data);
		} else {
			$this->load->view('frontend/partials/header', $data);
		}

		$this->load->view('frontend/transaction/checkout', $data);

		$this->load->view('frontend/partials/js', $data);
	}

	public function checkout() 
	{
		$input 			= $this->input->post();
		$username_sess 	= $this->session->userdata('username');
		$user 			= $this->m_crud->get_user($username_sess);
        $code 			= 'TRX' . time() . 'U' . $user['id'];

		$voucher = $this->db->get_where('discount', [
				'code' => $input['voucher_code'],
				'status' => 'active'
			])->row();

		if ($input['payment_type'] == 'ipaymu') {
			// Simpan dengan db_transaction transaksi
			$this->db->trans_begin();

			// Simpan transaksi
			$this->db->insert('transactions', [
				'user_id' => $user['id'],
				'code' => $code,
				'amount' => $input['amount'],
				'grand_total' => $input['grand_total'],
				// 'discount_amount' => $voucher_discount,
				'due_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
				'status' => 'pending'
			]);

			$trx_id = $this->db->insert_id();

			// Simpan detail
			$detail = [];
			$data_enroll = [];
			$classes = $this->db->where_in('id', $input['class_id'])->get('classes')->result_array();
			foreach ($classes as $key => $class) {
				$detail[] = [
					'transaction_id' => $trx_id,
					'class_id' => $class['id'],
					'price' => $input['price'][$key],
					'qty' => $input['qty'][$key],
				];

				// insert data enroll ke variabel $data_enroll dengan status active
				$data_enroll[] = [
					'user_id' => $user['id'],
					'class_id' => $class['id'],
					'status' => 'active',
					'created_at' => date('Y-m-d'),
				];
			}
			// insert ke detail_transaction
			$this->db->insert_batch('detail_transaction', $detail);
			
			// insert ke enrollments 
			$this->db->insert_batch('enrollments', $data_enroll);

			// hapus cart jika berhasil
			$this->db->where('user_id', $user['id']);
			$this->db->where_in('class_id', $input['class_id']);
			$cart = $this->db->delete('cart');

			// Setelah data transaksi berhasil disimpan ke database
			$this->load->model('Notification_model');

			$this->Notification_model->create([
				// 'user_id' => $manager_id, // ID atasan yang harus memberi persetujuan
				'type'    => 'approval',
				'title'   => 'Persetujuan Transaksi Baru',
				'message' => 'Transaksi '.$code.' menunggu persetujuan Anda.',
				'url'     => 'transaction/edit/'.$trx_id // URL detail tanpa base_url
			]);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				// Handle error, misal redirect atau tampilkan pesan
				echo "Gagal menyimpan transaksi.";
				return;
			} else {
				$this->db->trans_commit();
				$result = $this->_sendToIpaymu($code, $input['grand_total'], $detail);
			}
		}elseif ($input['payment_type'] == 'QRIS'){
			// Simpan dengan db_transaction transaksi
			$this->db->trans_begin();

			$this->db->insert('transactions', [
				'user_id' => $user['id'],
				'code' => $code,
				'amount' => $input['amount'],
				'grand_total' => $input['grand_total'],
				'disc' => $input['voucher_discount'] ?? 0,
				'voucher_id' => $voucher->id ?? null,
				'due_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
				'status' => 'pending',
				'payment_date' => date('Y-m-d'),
				'created_at' => date('Y-m-d')
			]);

			$trx_id = $this->db->insert_id();

			// Simpan detail
			$detail = [];
			$classes = $this->db->where_in('id', $input['class_id'])->get('classes')->result_array();
			foreach ($classes as $key => $class) {
				$detail[] = [
					'transaction_id' => $trx_id,
					'class_id' => $class['id'],
					'price' => $input['price'][$key],
					'qty' => $input['qty'][$key],
					'created_at' => date('Y-m-d'),
					'updated_at' => date('Y-m-d'),
				];
			}
			// insert ke detail_transaction
			$this->db->insert_batch('detail_transaction', $detail);

			// hapus cart jika berhasil
			$this->db->where('user_id', $user['id']);
			$this->db->where_in('class_id', $input['class_id']);
			$cart = $this->db->delete('cart');

			// data untuk detail qris
			$data['class'] = $classes;
			$data['user'] = $user;
			$data['transaction'] = $this->m_crud->getDataTransaction(['get_by_id' => $trx_id])->row();

			// Setelah data transaksi berhasil disimpan ke database
			$this->load->model('Notification_model');

			$this->Notification_model->create([
				// 'user_id' => $manager_id, // ID atasan yang harus memberi persetujuan
				'type'    => 'approval',
				'title'   => 'Persetujuan Transaksi Baru',
				'message' => 'Transaksi '.$code.' menunggu persetujuan Anda.',
				'url'     => 'transaction/edit/'.$trx_id // URL detail tanpa base_url
			]);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				// Handle error, misal redirect atau tampilkan pesan
				echo "Gagal menyimpan transaksi.";
				return;
			} else {
				$this->db->trans_commit();
				$this->load->view('frontend/transaction/qris', $data); 
			}

		} else {
			// Simpan dengan db_transaction transaksi
			$this->db->trans_begin();

			// Simpan transaksi
			if ($_FILES['attachment']['name'] != "" && isset($_FILES['attachment']['name'])) {
				$image_name 	= 'imgtrx' . date('ymd') . '-' . substr(md5(rand()), 0, 10);	

				$config['upload_path'] = './upload/transaction/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$config['max_size'] = '2048'; //maksimum besar file 2M
				$config['file_name'] = $image_name;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);

				if ($this->upload->do_upload('attachment')) {
					$gbr = $this->upload->data();
					$data['attachment'] = $gbr['file_name'];
				} else {
					redirect('cart');
				}
			}

			$this->db->insert('transactions', [
				'user_id' => $user['id'],
				'code' => $code,
				'amount' => $input['amount'],
				'grand_total' => $input['grand_total'],
				'disc' => $input['voucher_discount'] ?? 0,
				'voucher_id' => $voucher->id ?? null,
				'due_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
				'status' => 'pending',
				'attachment' => $image_name ?? '',
				'payment_date' => date('Y-m-d'),
				'created_at' => date('Y-m-d')
			]);

			$trx_id = $this->db->insert_id();

			// Simpan detail
			$detail = [];
			$classes = $this->db->where_in('id', $input['class_id'])->get('classes')->result_array();
			foreach ($classes as $key => $class) {
				$detail[] = [
					'transaction_id' => $trx_id,
					'class_id' => $class['id'],
					'price' => $input['price'][$key],
					'qty' => $input['qty'][$key],
					'created_at' => date('Y-m-d'),
					'updated_at' => date('Y-m-d'),
				];
			}
			// insert ke detail_transaction
			$this->db->insert_batch('detail_transaction', $detail);

			// hapus cart jika berhasil
			$this->db->where('user_id', $user['id']);
			$this->db->where_in('class_id', $input['class_id']);
			$cart = $this->db->delete('cart');

			// Setelah data transaksi berhasil disimpan ke database
			$this->load->model('Notification_model');

			$this->Notification_model->create([
				// 'user_id' => $manager_id, // ID atasan yang harus memberi persetujuan
				'type'    => 'approval',
				'title'   => 'Persetujuan Transaksi Baru',
				'message' => 'Transaksi '.$code.' menunggu persetujuan Anda.',
				'url'     => 'transaction/edit/'.$trx_id // URL detail tanpa base_url
			]);

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				// Handle error, misal redirect atau tampilkan pesan
				echo "Gagal menyimpan transaksi.";
				return;
			} else {
				$this->db->trans_commit();
				$this->load->view('frontend/transaction/success'); 
			}
		}
	}

	private function _sendToIpaymu($referenceId, $amount, $detail)
    {
		$ipaymu = config_ipaymu();
		$method       = 'POST'; // method POST
		$va           = $ipaymu['va']; // nomer virtual account akun
		$secret       = $ipaymu['api_key']; // api key account iPaymu

		$url = 'https://sandbox.ipaymu.com/api/v2/payment';

		// Ambil data kelas (nama produk)
		$class_ids = array_column($detail, 'class_id');
		$classes = $this->db
			->where_in('id', $class_ids)
			->get('classes')
			->result_array();

		// buat array untuk menampung data input enroll
		$data_enroll = [];
		$username_sess 	= $this->session->userdata('username');
		$user 			= $this->m_crud->get_user($username_sess);

		// Buat mapping class_id => name
		$map_kelas = [];
		foreach ($classes as $k) {
			$map_kelas[$k['id']] = $k['title'];
			$data_enroll[] = [
				'class_id' => $k['id'],
				'user_id' => $user['id'],
				'status' => 'active',
				'created_at' => date('Y-m-d H:i:s')
			];
		}

		// Susun produk, qty, price
		$produk = [];
		$qty    = [];
		$harga  = [];

		foreach ($detail as $item) {
			$produk[] = $map_kelas[$item['class_id']] ?? 'Kelas #' . $item['class_id'];
			$qty[]    = (int) $item['qty'];
			$harga[]  = (int) $item['price'];
		}

		$body = [
			'product'        => $produk,
			'qty'            => $qty,
			'price'          => $harga,
			'returnUrl'      => $ipaymu['return_url'],
			'cancelUrl'      => $ipaymu['cancel_url'],
			'notifyUrl'      => $ipaymu['callback_url'],
			'referenceId'    => $referenceId,
			// 'paymentMethod'  => 'qris',
			'expired'        => 86400
		];

		//Generate Signature
		// *Don't change this
		$jsonBody 		= json_encode($body, JSON_UNESCAPED_SLASHES);
        $requestBody 	= strtolower(hash('sha256', $jsonBody));
		$stringToSign 	= strtoupper($method) . ':' . $va . ':' . $requestBody . ':' . $secret;
        $signature    	= hash_hmac('sha256', $stringToSign, $secret);
		$timestamp    	= Date('YmdHis');
		//End Generate Signature

       	// melakukan request ke server iPaymu
		$ch = curl_init($url);

		// set header request
		// *Don't change this
		$headers = array(
			'Accept: application/json',
			'Content-Type: application/json',
			'va: ' . $va,
			'signature: ' . $signature,
			'timestamp: ' . $timestamp
		);

        // set option curl
		// *Don't change this
		curl_setopt($ch, CURLOPT_HEADER, false);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		curl_setopt($ch, CURLOPT_POST, count($body));
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonBody);

		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
		$err = curl_error($ch);
		$response = curl_exec($ch);
		curl_close($ch);
		// end request

		if ($err) {
			log_message('error', 'iPaymu curl error: ' . $err);
			return false;
		}

        $result = json_decode($response, true);

        if (isset($result['Data']['Url'])) {
			// Simpan TransactionId & SessionID
			$this->db->where('code', $referenceId)->update('transactions', [
				'ipaymu_trx_id'   => $result['Data']['TransactionId']??null,
				// 'ipaymu_session'  => $result['Data']['SessionID']
			]);

			// update status transaction
			$this->db->set('status', 'success');
			$this->db->where('code', $referenceId);
			$this->db->update('transactions');

			// insert to enrollments
			$this->db->insert_batch('enrollments', $data_enroll);

            redirect($result['Data']['Url']);
        } else {
            echo "Gagal membuat transaksi iPaymu. " . ($result['Message'] ?? '');
        }
	}

	public function callback()
    {
        $json = file_get_contents('php://input');
		$data = json_decode($json, true);

		if (!$data || !isset($data['reference_id'])) {
			log_message('error', 'Callback iPaymu tidak valid: ' . $json);
			http_response_code(400);
			echo "Invalid Callback";
			return;
		}
		$trx = $this->db->get_where('transactions', ['code' => $data['reference_id']])->row();

		if ($trx && $trx->status == 'pending') {
			$status = strtolower($data['status']); // "berhasil", "gagal", "expired"

			if ($status == 'berhasil') {
				$this->db->where('id', $trx->id)->update('transactions', [
					'status'         => 'success',
					'amount_paid'    => $data['amount'] ?? 0,
					'payment_method' => $data['via'] ?? '',
					'payment_date'   => $data['paid_at'] ?? date('Y-m-d H:i:s')
				]);
			} elseif ($status === 'gagal') {
				$this->db->where('id', $trx->id)->update('transactions', ['status' => 'failed']);
			} elseif ($status === 'expired') {
				$this->db->where('id', $trx->id)->update('transactions', ['status' => 'expired']);
			}
		}

		echo "OK";
    }

	public function return() {
        // echo "Pembayaran Anda sedang diproses.";
		redirect($_SERVER['HTTP_REFERER']);
    }

    public function cancel() {
        echo "Pembayaran dibatalkan.";
    }

	/**
	 * Validasi kode voucher
	 * Method: POST (AJAX)
	 */
	public function validate_voucher()
	{
		if (!$this->input->is_ajax_request()) {
			http_response_code(403);
			echo json_encode(['status' => 'error', 'message' => 'Akses ditolak']);
			return;
		}

		$voucher_code = $this->input->post('voucher');
		$subtotal = $this->input->post('subtotal');

		// Validasi input
		if (empty($voucher_code) || empty($subtotal)) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Data tidak lengkap'
			]);
			return;
		}

		// Cari voucher di database
		$voucher = $this->db->get_where('discount', [
			'code' => $voucher_code,
			'status' => 'active'
		])->row();

		// Validasi voucher
		if (!$voucher) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Kode voucher tidak valid atau sudah expired'
			]);
			return;
		}

		// Cek tanggal berlaku
		$now = date('Y-m-d');
		if ($now < $voucher->date_start || $now > $voucher->date_end) {
			echo json_encode([
				'status' => 'error',
				'message' => 'Kode voucher sudah tidak berlaku'
			]);
			return;
		}

		// Hitung diskon
		$discount = 0;
		if ($voucher->type === 'persen') {
			// Diskon berdasarkan persentase
			$discount = ($subtotal * $voucher->disc_value) / 100;
		} else {
			// Diskon nominal tetap
			$discount = $voucher->disc_value;
		}

		// Jangan sampai diskon lebih besar dari subtotal
		if ($discount > $subtotal) {
			$discount = $subtotal;
		}

		// Simpan voucher ke session untuk tracking
		$this->session->set_userdata('applied_voucher', [
			'code' => $voucher_code,
			'discount' => $discount,
			'voucher_id' => $voucher->id
		]);

		// Response success
		echo json_encode([
			'status' => 'success',
			'message' => 'Voucher berhasil diterapkan!',
			'discount' => (int)$discount
		]);
	}
}

