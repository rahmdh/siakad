<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dosen_edom extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Nilai');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Mk');
        $this->load->model('M_Edom');
    }

    public function index()
    {
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['table'] = "Daftar jadwal yang diampu";
        $data['action'] = "dosen_edom/index";

        $data['user'] = akses();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['periode'] = $this->M_Edom->getByGroupPeriode()->result_array();

        if ($mulai_semester == 'menu') {
            $mulai_semester = $data['periode'][0]['periode'];
        }

        if (isset($kode_prodi) and isset($mulai_semester)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['mulai_semester'] = $mulai_semester;

            $data['data'] = $this->M_Nilai->getjadwal($data['user']['username'], $mulai_semester, $kode_prodi);
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen_edom/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function edom()
    {
        $jadwal_id = $this->input->get('jadwal_id', TRUE);
        $semester = $this->input->get('semester', TRUE);
        $data['getjadwal_id'] = $jadwal_id;
        $data['getsemester'] = $semester;

        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['table'] = "Resume Data Evaluasi Dosen oleh Mahasiswa";

        $data['user'] = akses();
        $data['resume'] = $this->M_Edom->getSumDosen($semester, $data['user']['username'], $jadwal_id)->row_array();
        $data['resume_detail'] = $this->M_Edom->getSumDosenByPertanyaan($semester, $data['user']['username'], $jadwal_id)->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/module/dosen_edom/edom', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
