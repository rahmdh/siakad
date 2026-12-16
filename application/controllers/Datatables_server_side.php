<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Datatables_server_side extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Coba'); // Ganti 'M_Coba' dengan nama model Anda
    }

    public function index()
    {
        $this->load->view('admin/module/tagihan/coba');
    }

    public function ajax_list()
    {
        $list = $this->M_Coba->get_datatables();
        $data = array();
        $no = $_POST['start'];
        foreach ($list as $data_item) {
            $no++;
            $row = array();
            $row[] = $no;
            $row[] = $data_item->nim;
            $row[] = $data_item->no_bayar;
            // Tambahkan kolom lain sesuai kebutuhan
            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_Coba->count_all(),
            "recordsFiltered" => $this->M_Coba->count_filtered(),
            "data" => $data,
        );
        echo json_encode($output);
    }
}
