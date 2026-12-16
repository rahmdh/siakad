<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_dokumen extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Dokumen');
        $this->load->model('M_Mahasiswa');
    }

    public function index()
    {
        $data['title'] = "Dokumen";
        $data['table'] = "Daftar data dokumen";
        $data['user'] = akses();

        // $kode_prodi = $this->db->query("select kode_prodi from mahasiswa_histori where nim = '" . $data['user']['username'] . "'")->row_array();
        $mahasiswa = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        $data['data'] = $this->M_Dokumen->get('on', null, null, $mahasiswa['kode_prodi'], $mahasiswa['kode_fakultas']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_dokumen/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
