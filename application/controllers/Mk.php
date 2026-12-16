<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Mk extends CI_Controller
{
    private $filename = "import_data";

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Mk');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Kurikulum');
    }

    public function index($kurikulum_id = null)
    {
        if (empty($kurikulum_id)) :
            error('Anda belum menentukan kurikulum');
            redirect('kurikulum');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['table'] = "List data matakuliah";
        $data['action'] = "mk/form/$kurikulum_id";
        $data['action_import'] = "mk/import/" . $kurikulum_id;

        $data['data'] = $this->M_Mk->get($kurikulum_id, null);
        $data['kurikulum'] = $this->M_Kurikulum->getById($kurikulum_id);
        $data['user'] = akses();

        if ($this->session->userdata('role') == 'prodi' and $data['user']['prodi'] != $data['kurikulum']['kode_prodi']) :
            error('anda tidak berhak akses halaman ini');
            redirect('kurikulum');
        endif;


        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mk/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form($kurikulum_id = null)
    {
        if (empty($kurikulum_id)) :
            error('Anda belum menentukan kurikulum');
            redirect('kurikulum');
        endif;

        if ($this->session->userdata('role') == 'prodi') :
            error('anda tidak berhak akses halaman ini');
            redirect('keluar');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['form'] = "Form tambah data mk";
        $data['action'] = "mk/form/$kurikulum_id";
        $data['user'] = akses();

        $data['daftar_mk'] = $this->M_Mk->get($kurikulum_id, null);
        $data['jenis_mk'] = $this->db->query('select * from jenis_mk')->result_array();
        $data['kurikulum'] = $this->M_Kurikulum->getById($kurikulum_id);

        $data['detail_kurikulum'] = $this->M_Kurikulum->getById($kurikulum_id);
        $data['list_kurikulum'] = $this->M_Kurikulum->get_kurikulum_byprodi($data['detail_kurikulum']['kode_prodi'], $data['detail_kurikulum']['mulai_berlaku']);
        if (isset($data['list_kurikulum'][1])) :
            $data['daftar_mk_old'] = $this->M_Mk->get($data['list_kurikulum'][1]['kurikulum_id'], null);
        endif;

        $this->form_validation->set_rules('kode_mk', 'kode_mk', 'required');
        $this->form_validation->set_rules('nama_mk', 'nama_mk', 'required');
        $this->form_validation->set_rules('jenis_mk', 'jenis_mk', 'required');
        $this->form_validation->set_rules('sks_tatapmuka', 'sks_tatapmuka', 'required');
        $this->form_validation->set_rules('sks_praktek', 'sks_praktek', 'required');
        $this->form_validation->set_rules('sks_praktek_lapangan', 'sks_praktek_lapangan', 'required');
        $this->form_validation->set_rules('sks_simulasi', 'sks_simulasi', 'required');
        $this->form_validation->set_rules('semester', 'semester', 'required');
        // $this->form_validation->set_rules('kurikulum', 'kurikulum', 'required');
        $this->form_validation->set_rules('wajib', 'wajib', 'required');
        // $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mk/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data = [
                'kurikulum_id' => $kurikulum_id,
                'kode_mk' => htmlspecialchars($this->input->post('kode_mk', true)),
                'nama_mk' => htmlspecialchars($this->input->post('nama_mk', true)),
                'jenis_mk' => htmlspecialchars($this->input->post('jenis_mk', true)),
                'sks_tatapmuka' => htmlspecialchars($this->input->post('sks_tatapmuka', true)),
                'sks_praktek' => htmlspecialchars($this->input->post('sks_praktek', true)),
                'sks_praktek_lapangan' => htmlspecialchars($this->input->post('sks_praktek_lapangan', true)),
                'sks_simulasi' => htmlspecialchars($this->input->post('sks_simulasi', true)),
                'metode_pembelajaran' => htmlspecialchars($this->input->post('metode_pembelajaran', true)),
                'tgl_mulai' => htmlspecialchars($this->input->post('tgl_mulai', true)),
                'tgl_akhir' => htmlspecialchars($this->input->post('tgl_akhir', true)),
                'semester' => htmlspecialchars($this->input->post('semester', true)),
                'mk_bersyarat' => htmlspecialchars($this->input->post('mk_bersyarat', true)),
                'mk_bersyarat_old' => htmlspecialchars($this->input->post('mk_bersyarat_old', true)),
                'wajib' => htmlspecialchars($this->input->post('wajib', true)),
            ];

            $cek = $this->db->query('select * from matakuliah where kurikulum_id = "' . $kurikulum_id . '" and kode_mk = "' . $data['kode_mk'] . '"')->num_rows();
            if ($cek > 0) :
                error('Kode MK yang anda masukkan telah ada pada kurikulum ini');
                redirect('mk/form/' . $kurikulum_id);
            endif;

            $this->db->insert('matakuliah', $data);
            success('Data anda sukses disimpan');
            redirect('mk/index/' . $kurikulum_id);
        endif;
    }

    public function edit($kurikulum_id = null, $mk_id = null)
    {
        if (empty($kurikulum_id) or empty($mk_id)) :
            error('Anda belum menentukan data');
            redirect('kurikulum');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['form'] = "Form edit data mk";
        $data['action'] = "mk/edit/" . $kurikulum_id . "/" . $mk_id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['daftar_mk'] = $this->M_Mk->get($kurikulum_id, $mk_id);

        $data['detail_kurikulum'] = $this->M_Kurikulum->getById($kurikulum_id);
        $data['list_kurikulum'] = $this->M_Kurikulum->get_kurikulum_byprodi($data['detail_kurikulum']['kode_prodi'], $data['detail_kurikulum']['mulai_berlaku']);
        if (isset($data['list_kurikulum'][1])) :
            $data['daftar_mk_old'] = $this->M_Mk->get($data['list_kurikulum'][1]['kurikulum_id'], null);
        endif;
        // print_r($data['daftar_mk_old']);
        // die();

        $data['mk'] = $this->M_Mk->getById($mk_id);
        $data['jenis_mk'] = $this->db->query('select * from jenis_mk')->result_array();

        $this->form_validation->set_rules('kode_mk', 'kode_mk', 'required');
        $this->form_validation->set_rules('nama_mk', 'nama_mk', 'required');
        $this->form_validation->set_rules('jenis_mk', 'jenis_mk', 'required');
        $this->form_validation->set_rules('sks_tatapmuka', 'sks_tatapmuka', 'required');
        $this->form_validation->set_rules('sks_praktek', 'sks_praktek', 'required');
        $this->form_validation->set_rules('sks_praktek_lapangan', 'sks_praktek_lapangan', 'required');
        $this->form_validation->set_rules('sks_simulasi', 'sks_simulasi', 'required');
        $this->form_validation->set_rules('semester', 'semester', 'required');
        $this->form_validation->set_rules('wajib', 'wajib', 'required');
        // $this->form_validation->set_rules('mk_id', 'mk_id', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mk/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kode_mk =  htmlspecialchars($this->input->post('kode_mk', true));
            $nama_mk =  htmlspecialchars($this->input->post('nama_mk', true));
            $jenis_mk =  htmlspecialchars($this->input->post('jenis_mk', true));
            $sks_tatapmuka =  htmlspecialchars($this->input->post('sks_tatapmuka', true));
            $sks_praktek =  htmlspecialchars($this->input->post('sks_praktek', true));
            $sks_praktek_lapangan =  htmlspecialchars($this->input->post('sks_praktek_lapangan', true));
            $sks_simulasi =  htmlspecialchars($this->input->post('sks_simulasi', true));
            $metode_pembelajaran =  htmlspecialchars($this->input->post('metode_pembelajaran', true));
            $tgl_mulai =  htmlspecialchars($this->input->post('tgl_mulai', true));
            $tgl_akhir =  htmlspecialchars($this->input->post('tgl_akhir', true));
            $semester =  htmlspecialchars($this->input->post('semester', true));
            $mk_bersyarat =  htmlspecialchars($this->input->post('mk_bersyarat', true));
            $mk_bersyarat_old =  htmlspecialchars($this->input->post('mk_bersyarat_old', true));
            $wajib =  htmlspecialchars($this->input->post('wajib', true));
            if ($wajib == 0) :
                $wajib = "0";
            endif;
            $mk_id = $this->uri->segment(4);
            $kurikulum_id = $this->uri->segment(3);

            if ($data['mk']['kode_mk'] != $kode_mk) :
                $cek = $this->db->query('select * from matakuliah where kurikulum_id = "' . $kurikulum_id . '" and kode_mk = "' . $kode_mk . '"')->num_rows();
                if ($cek > 0) :
                    error('Kode MK yang anda masukkan telah ada pada kurikulum ini');
                    redirect('mk/edit/' . $kurikulum_id . '/' . $mk_id);
                endif;
            endif;

            $this->db->set('kode_mk', $kode_mk);
            $this->db->set('nama_mk', $nama_mk);
            $this->db->set('jenis_mk', $jenis_mk);
            $this->db->set('sks_tatapmuka', $sks_tatapmuka);
            $this->db->set('sks_praktek', $sks_praktek);
            $this->db->set('sks_praktek_lapangan', $sks_praktek_lapangan);
            $this->db->set('sks_simulasi', $sks_simulasi);
            $this->db->set('metode_pembelajaran', $metode_pembelajaran);
            $this->db->set('tgl_mulai', $tgl_mulai);
            $this->db->set('tgl_akhir', $tgl_akhir);
            $this->db->set('semester', $semester);
            $this->db->set('mk_bersyarat', $mk_bersyarat);
            $this->db->set('mk_bersyarat_old', $mk_bersyarat_old);
            $this->db->set('wajib', $wajib);
            $this->db->where('mk_id', $mk_id);
            $this->db->update('matakuliah');
            success('Data anda berhasil diupdate');
            redirect('mk/index/' . $kurikulum_id);
        }
    }

    public function hapus($kurikulum_id, $id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $query = $this->db->query('select * from jadwal where mk_id = ' . $id)->result_array();
        foreach ($query as $row) :
            $query1 = $this->db->query('select * from krs where jadwal_id = ' . $row['jadwal_id'])->result_array();
            foreach ($query1 as $row1) :
                $query2 = $this->db->query('select * from krs join jadwal on jadwal.jadwal_id = krs.jadwal_id where krs.nim = ' . $row1['nim'] . ' and jadwal.periode = ' . $row['periode'])->num_rows();

                if ($query2 == 1) :
                    $this->db->where('nim', $row1['nim']);
                    $this->db->where('periode', $row['periode']);
                    $this->db->delete('krs_status');

                    $this->db->where('nim', $row1['nim']);
                    $this->db->where('periode', $row['periode']);
                    $this->db->delete('krs_tolak');
                endif;
            endforeach;

            $this->db->where('jadwal_id', $row['jadwal_id']);
            $this->db->delete('krs');

        endforeach;

        $this->db->where('mk_id', $id);
        $this->db->delete('jadwal');

        $this->db->where('mk_id', $id);
        $this->db->delete('matakuliah');

        success('Data anda berhasil dihapus');
        redirect('mk/index/' . $kurikulum_id);
    }

    public function import()
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mk/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data = array();
        $data['user'] = akses();
        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;
            } else { // Jika proses upload gagal
                $data['upload_error'] = $upload['error'];
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mk/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();

        $numrow = 1;
        foreach ($sheet as $row) {
            if ($numrow > 1) {
                $cek_kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $row['N'] . '" and mulai_berlaku = "' . $row['L'] . '"')->row_array();

                if ($cek_kurikulum == null) :
                    $cek_kurikulum['kurikulum_id'] = '';
                endif;

                // if (empty($cek_kurikulum)) :
                //     error('Tidak ditemukan kurikulum yang anda tuju. Mohon dibuat terlebih dahulu kurikulumnya');
                //     redirect('kurikulum');
                // endif;

                // if ($row['M'] == 0) :
                //     $row['M'] = "0";
                // endif;

                array_push($data, array(
                    'kurikulum_id' => $cek_kurikulum['kurikulum_id'],
                    'kode_mk' => $row['A'],
                    'nama_mk' => $row['B'],
                    'jenis_mk' => $row['C'],
                    'sks_tatapmuka' => $row['D'],
                    'sks_praktek' => $row['E'],
                    'sks_praktek_lapangan' => $row['F'],
                    'sks_simulasi' => $row['G'],
                    'metode_pembelajaran' => $row['H'],
                    'tgl_mulai' => $row['I'],
                    'tgl_akhir' => $row['J'],
                    'semester' => $row['K'],
                    // 'kurikulum' => $row['L'],
                    'wajib' => $row['M'],
                    // 'kode_prodi' => $row['N']
                ));
            }
            $numrow++;
        }
        function myFilter($var)
        {
            return ($var !== NULL && $var !== FALSE && $var !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Mk->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("kurikulum");
    }
}
