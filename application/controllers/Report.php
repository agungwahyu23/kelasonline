<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['M_Report', 'm_crud']);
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
        $data['setting'] = $this->db->get('setting')->row();
        $this->load->view($page, $data);
        $this->load->view('backend/partials/footer', $data);
    }

    public function index()
    {
        $data['title'] = 'Laporan';
        $this->loadContent('backend/report/index', $data);
    }

    public function list()
    {
        $type       = $this->input->post('type');
        $start_date = $this->input->post('start_date');
        $end_date   = $this->input->post('end_date');
        $order      = $this->input->post('order');

        if (empty($type)) {
            echo json_encode(["draw" => @$_POST['draw'], "data" => []]);
            return;
        }

        $data = [];
        $no = @$_POST['start'];

        if ($type == 'transaksi') {
            $list = $this->M_Report->get_report_transaction($start_date, $end_date, $order)->result();
            foreach ($list as $dt) {
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $dt->code;
                $row[] = $dt->user_name;
                $row[] = "Rp " . number_format($dt->grand_total, 0, ',', '.');
                $row[] = date('d-m-Y', strtotime($dt->created_at ??''));
                $row[] = strtoupper($dt->status);
                $data[] = $row;
            }
        } elseif ($type == 'user') {
            $list = $this->M_Report->get_report_user($start_date, $end_date, $order)->result();
            foreach ($list as $dt) {
                $no++;
                $row = [];
                $row[] = $no;
                $row[] = $dt->name;
                $row[] = $dt->email;
                $row[] = $dt->phone;
                $row[] = ($dt->is_active == 1) ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-danger">Non-Aktif</span>';
                $data[] = $row;
            }
        }

        $output = [
            "draw" => @$_POST['draw'],
            "data" => $data,
        ];

        echo json_encode($output);
    }
}
