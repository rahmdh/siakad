<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_jadwal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Krs');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
        $this->load->model('M_Jadwal');
        $this->load->model('M_Pa');
    }

    public function index()
    {
        $data['title'] = "Jadwal Perkuliahan";
        $data['table'] = "Jadwal Perkuliahan Semester Ini";
        $data['action'] = "krs/form";

        $data['user'] = akses();
        if (!check_empty_data($this->session->userdata('account_id'), $data['user']['semester'], $data['user']['username'])) {
            error('Silahkan lengkapi data diri anda terlebih dahulu');
            redirect('mhs_profil/edit');
        }
        $data['krs'] = $this->M_Krs->get($data['user']['username'], $data['user']['semester']);

        $cek_status = $this->db->query('select * from krs_status where nim = "' . $data['user']['username'] . '" and periode = "' . $data['user']['semester'] . '"')->row_array();
        if (empty($cek_status) or $cek_status['status'] != 4) :
            error('Saat ini anda belum memiliki jadwal matakuliah dikarenakan belum adanya persetujuan KRS oleh Dosen PA anda.<br>Silahkan ajukan KRS terlebih dahulu, atau hubungi dosen PA anda apabila KRS anda belum disetujui');
            redirect('mhs_krs');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_jadwal/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
