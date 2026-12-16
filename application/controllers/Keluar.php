<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Keluar extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan jenis_keluar filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Keluar');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
    }

    function get_produk_json()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        header('Content-Type: application/json');
        echo $this->M_Keluar->get_all($kode_prodi, $mulai_semester);
    }

    public function index()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        if ($this->session->userdata('role') == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
            if (empty($mulai_semester)) :
                $mulai_semester = 'all';
            endif;
        endif;

        $data['title'] = "Mahasiswa Keluar";
        $data['table'] = "Daftar Mahasiswa Lulus / Dropout / Dll";
        $data['action'] = "keluar/index";
        $data['action_form'] = "keluar/form/$kode_prodi";
        $data['action_import'] = "keluar/import";

        if (isset($kode_prodi) and isset($mulai_semester)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
                if ($this->session->userdata('role') == 'fakultas') :
                    if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                        error('anda tidak berhas mengakses modul ini');
                        redirect('keluar');
                    endif;
                endif;
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['mulai_semester'] = $mulai_semester;
        endif;

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['periode'] = $this->db->query('select mh.mulai_semester from mahasiswa_histori mh group by mulai_semester order by mulai_semester desc')->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/keluar/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function edit($id = null)
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $data['user'] = akses();

        $data['title'] = "Mahasiswa Keluar";
        $data['form'] = "Form Edit Data ahasiswa Keluar";
        $data['action'] = "keluar/edit/" . $id;
        $data['kembali'] = base_url("keluar/index?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester");
        $data['keluar'] = $this->M_Keluar->getById($id);
        $data['jenis_keluar'] = $this->db->query('select * from jenis_keluar')->result_array();

        $this->form_validation->set_rules('nim', 'nim', 'required');
        $this->form_validation->set_rules('jenis_keluar', 'jenis_keluar', 'required');
        $this->form_validation->set_rules('tgl_keluar', 'tgl_keluar', 'required');
        $this->form_validation->set_rules('semester_keluar', 'semester_keluar', 'required|numeric');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/keluar/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nim = htmlspecialchars($this->input->post('nim', true));
            $jenis_keluar = htmlspecialchars($this->input->post('jenis_keluar', true));
            $tgl_keluar = htmlspecialchars($this->input->post('tgl_keluar', true));
            $semester_keluar = htmlspecialchars($this->input->post('semester_keluar', true));
            $sk_yudisium = htmlspecialchars($this->input->post('sk_yudisium', true));
            $tgl_sk_yudisium = htmlspecialchars($this->input->post('tgl_sk_yudisium', true));
            $ipk = htmlspecialchars($this->input->post('ipk', true));
            $no_ijazah = htmlspecialchars($this->input->post('no_ijazah', true));
            $keluar_id = $this->uri->segment(3);

            $data['keluar'] = $this->M_Keluar->getById($keluar_id);
            $nim_lama = $data['keluar']['nim'];
            if ($nim_lama != $nim) :
                $cek = $this->db->query('select * from keluar where nim = ' . $nim)->num_rows();
                if ($cek > 0) :
                    error('No registrasi yang anda masukkan telah ada, mohon cek dan perbaiki kembali');
                    redirect('keluar/edit/' . $keluar_id);
                endif;

                $cek1 = $this->db->query('select * from mahasiswa where nim = ' . $nim)->num_rows();
                if ($cek1 == 0) :
                    error('NIM tidak ditemukan');
                    redirect('keluar/edit/' . $keluar_id);
                endif;
            endif;

            $this->db->set('nim', $nim);
            $this->db->set('jenis_keluar', $jenis_keluar);
            $this->db->set('tgl_keluar', $tgl_keluar);
            $this->db->set('semester_keluar', $semester_keluar);
            $this->db->set('sk_yudisium', $sk_yudisium);
            $this->db->set('tgl_sk_yudisium', $tgl_sk_yudisium);
            $this->db->set('ipk', $ipk);
            $this->db->set('no_ijazah', $no_ijazah);
            $this->db->where('keluar_id', $keluar_id);
            $this->db->update('keluar');

            success('Data anda berhasil diupdate');
            redirect('keluar');
        }
    }

    public function hapus($id)
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $this->db->where('keluar_id', $id);
        $this->db->delete('keluar');
        success('Data anda berhasil dihapus');
        redirect('keluar/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
    }

    public function import()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $data['title'] = "Mahasiswa Keluar";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/keluar/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $data = array();
        $data['user'] = akses();
        $data['title'] = "Mahasiswa Keluar";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;
            } else {
                $data['upload_error'] = $upload['error'];
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/keluar/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();

        $numrow = 1;
        foreach ($sheet as $row) {
            if ($numrow > 1) {
                array_push($data, array(
                    'nim' => $row['A'],
                    'jenis_keluar' => $row['B'],
                    'tgl_keluar' => $row['C'],
                    'semester_keluar' => $row['D'],
                    'sk_yudisium' => $row['E'],
                    'tgl_sk_yudisium' => $row['F'],
                    'ipk' => $row['G'],
                    'no_ijazah' => $row['H'],
                    'keterangan' => $row['I']
                ));
            }

            $numrow++;
        }
        function myFilter($var)
        {
            return ($var !== NULL && $var !== FALSE && $var !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Keluar->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("keluar");
    }
}
