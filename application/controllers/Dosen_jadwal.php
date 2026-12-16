<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Dosen_jadwal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Jadwal');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Mk');
        $this->load->model('M_Periode');
        $this->load->model('M_Dosen');
        $this->load->model('M_Nilai');
    }

    public function index()
    {
        $data['title'] = "Jadwal Mengajar";
        $data['table'] = "Daftar jadwal yang diampu pada semester ini";
        $data['user'] = akses();
        $nidn = $data['user']['username'];
        $periode = $data['user']['semester'];
        $data['data'] = $this->M_Jadwal->jadwalByDosen($nidn, $periode)->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen_jadwal/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function cetak_mhs()
    {
        $data['user'] = akses();
        $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
        $data['mk_id'] = $this->input->get('mk_id', TRUE);
        $data['nama_kelas'] = $this->input->get('nama_kelas', TRUE);
        $data['kode_prodi'] = $this->input->get('kode_prodi', TRUE);
        $data['semester'] = $this->input->get('semester', TRUE);
        $data['nidn'] = $this->input->get('nidn', TRUE);
        if (empty($data['nidn'])) :
            $data['nidn'] = $data['user']['username'];
        endif;

        $data['title'] = "Jadwal Mengajar";
        $data['table'] = "Daftar jadwal yang diampu pada semester ini";

        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $data['dosen'] = $this->M_Dosen->getByNidn($data['nidn']);
        $data['mk'] = $this->M_Mk->getById($data['mk_id']);
        $data['prodi'] = $this->M_Prodi->getByKode($data['kode_prodi']);

        $jadwal = $this->db->query('select * from jadwal where jadwal_id = "' . $data['jadwal_id'] . '" and nidn = "' . $data['nidn'] . '"')->num_rows();
        if ($jadwal == 0) :
            error('Data yang anda masukkan tidak ditemukan');
            redirect('dosen_jadwal');
        endif;

        $this->load->view('admin/module/dosen_jadwal/cetak_mhs', $data);
    }

    public function cetak_dosen()
    {
        $data['user'] = akses();
        $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
        $data['mk_id'] = $this->input->get('mk_id', TRUE);
        $data['nama_kelas'] = $this->input->get('nama_kelas', TRUE);
        $data['kode_prodi'] = $this->input->get('kode_prodi', TRUE);
        $data['semester'] = $this->input->get('semester', TRUE);
        $data['nidn'] = $this->input->get('nidn', TRUE);
        if (empty($data['nidn'])) :
            $data['nidn'] = $data['user']['username'];
        endif;

        $data['title'] = "Jadwal Mengajar";
        $data['table'] = "Daftar jadwal yang diampu pada semester ini";

        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $data['dosen'] = $this->M_Dosen->getByNidn($data['nidn']);
        $data['mk'] = $this->M_Mk->getById($data['mk_id']);
        $data['prodi'] = $this->M_Prodi->getByKode($data['kode_prodi']);

        $jadwal = $this->db->query('select * from jadwal where jadwal_id = "' . $data['jadwal_id'] . '" and nidn = "' . $data['nidn'] . '"')->num_rows();
        if ($jadwal == 0) :
            error('Data yang anda masukkan tidak ditemukan');
            redirect('dosen_jadwal');
        endif;

        $this->load->view('admin/module/dosen_jadwal/cetak_dosen', $data);
    }

    public function form_lms()
    {
        $data['title'] = "Jadwal Mengajar";
        $data['user'] = akses();
        $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
        $data['form'] = "Form tambah data LMS di jadwal";
        $data['action'] = base_url("dosen_jadwal/form_lms?jadwal_id=$data[jadwal_id]");
        $data['kembali'] = base_url("dosen_jadwal");

        $data['data'] = $this->M_Jadwal->getById($data['jadwal_id']);
        if ($data['data']['nidn'] != $data['user']['username']) {
            error('Anda tidak berhak mengakses halaman ini');
            redirect('app');
        }

        $this->form_validation->set_rules('link', 'Link LMS', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dosen_jadwal/form_lms', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
            $data['data'] = $this->M_Jadwal->getById($data['jadwal_id']);
            $link = $this->input->post('link', true);
            $token = $this->input->post('token', true);

            if ($data['data']['link']) :
                $this->db->set('link', $link);
                $this->db->set('token', $token);
                $this->db->where('jadwal_id', $data['jadwal_id']);
                $this->db->update('jadwal_lms');
            else :
                $data_insert = [
                    'uniqid' => uniqid(),
                    'jadwal_id' => $data['jadwal_id'],
                    'link' => $link,
                    'token' => $token
                ];
                $this->db->insert('jadwal_lms', $data_insert);
            endif;

            success('Data anda berhasil disimpan');
            redirect('dosen_jadwal');
        endif;
    }

    public function form_rps()
    {
        $data['title'] = "Jadwal Mengajar";
        $data['user'] = akses();
        $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
        $data['form'] = "Form tambah data RPS di jadwal";
        $data['action'] = base_url("dosen_jadwal/form_rps?jadwal_id=$data[jadwal_id]");
        $data['kembali'] = base_url("dosen_jadwal");

        $data['data'] = $this->M_Jadwal->getById($data['jadwal_id']);
        if ($data['data']['nidn'] != $data['user']['username']) {
            error('Anda tidak berhak mengakses halaman ini');
            redirect('app');
        }

        $this->form_validation->set_rules('tes', 'tes', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dosen_jadwal/form_rps', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data['jadwal_id'] = $this->input->get('jadwal_id', TRUE);
            $data['data'] = $this->M_Jadwal->getById($data['jadwal_id']);

            $upload_file = $_FILES['dokumen']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/rps/';
                $config['allowed_types'] = 'pdf';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('dokumen')) :
                    if ($data['data']['rps'] != null) :
                        $old_file = $data['data']['nama_file'];
                        if (!empty($old_file)) :
                            unlink(FCPATH . 'assets/rps/' . $old_file);
                        endif;
                    endif;
                    $nama_file = $this->upload->data('file_name');
                else :
                    $this->session->set_flashdata('message', 'Swal.fire("' . $this->upload->display_errors() . '")');
                    redirect("dosen_jadwal/form_rps?jadwal_id=$data[jadwal_id]");
                endif;
            else :
                error('anda belum mengunggah dokumen rps');
                redirect("dosen_jadwal/form_rps?jadwal_id=$data[jadwal_id]");
            endif;

            if ($data['data']['rps']) :
                $this->db->set('nama_file', $nama_file);
                $this->db->where('jadwal_id', $data['jadwal_id']);
                $this->db->update('jadwal_rps');
            else :
                $data = [
                    'uniqid' => uniqid(),
                    'jadwal_id' => $data['jadwal_id'],
                    'nama_file' => $nama_file
                ];
                $this->db->insert('jadwal_rps', $data);
            endif;

            success('Data anda berhasil disimpan');
            redirect('dosen_jadwal');
        endif;
    }
}
