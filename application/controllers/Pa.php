<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Pa extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Pa');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Dosen');
        $this->load->model('M_Mahasiswa');
    }

    public function index()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);

        if ($this->session->userdata('role') == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['getprodi'] = $kode_prodi;

        $data['title'] = "Penasehat Akademik";
        $data['table'] = "List data Dosen Penasehat Akademik";
        $data['action'] = "pa/index";
        $data['action_form'] = "pa/form/$kode_prodi";
        $data['action_import'] = "pa/import";
        $data['action_update'] = "pa/update";

        if (isset($kode_prodi)) :
            $data['data'] = $this->M_Pa->get($kode_prodi);
            $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('pa');
                endif;
            endif;
            $data['kode_prodi'] = $kode_prodi;
        endif;
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pa/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function view($id = null)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['getprodi'] = $kode_prodi;

        $data['user'] = akses();
        $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('pa');
            endif;
        endif;


        $data['title'] = "Penasehat Akademik";
        $data['table'] = "List Data Penasehat Akademik";

        // $data['pa'] = $this->M_Pa->getByDosen($id);
        $data['pa'] = $this->db->query('select * from pa 
        join mahasiswa_histori b on b.nim = pa.nim  
        INNER JOIN mahasiswa m on m.mahasiswa_id=b.mahasiswa_id        
        where pa.nidn = ' . $id)->result_array();
        $data['dosen'] = $this->M_Dosen->getByNidn($id);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pa/view', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['user'] = akses();
        $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('pa');
            endif;
        endif;

        // $dosen = $this->M_Dosen->getByNidn($id);
        if ($this->session->userdata('role') == 'prodi') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('pa');
        endif;

        $this->db->where('nidn', $id);
        $this->db->delete('pa');
        success('Data anda berhasil dihapus');
        redirect('pa/index?kode_prodi=' . $kode_prodi);
    }

    public function hapus_mhs($id)
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('pa');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['user'] = akses();
        $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('pa');
            endif;
        endif;

        $pa = $this->M_Pa->getByNim($id);
        $this->db->where('nim', $id);
        $this->db->delete('pa');
        $pa1 = $this->M_Pa->getByNim($id);
        success('Data anda berhasil dihapus');
        if (isset($pa1)) :
            redirect('pa/view/' . $pa['nidn'] . '?kode_prodi=' . $kode_prodi);
        else :
            redirect('pa/index?kode_prodi=' . $kode_prodi);
        endif;
    }

    // public function import()
    // {
    //     if ($this->session->userdata('role') == 'prodi') :
    //         error('Anda tidak diperkenankan menggunakan fitur ini');
    //         redirect('pa');
    //     endif;

    //     $data['title'] = "Penasehat Akademik";
    //     $data['table'] = "Form Import Data";

    //     $data['user'] = akses();

    //     $this->load->view('admin/templates/header', $data);
    //     $this->load->view('admin/templates/sidebar', $data);
    //     $this->load->view('admin/templates/navbar', $data);
    //     $this->load->view('admin/module/pa/import', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }

    // public function import_form()
    // {
    //     if ($this->session->userdata('role') == 'prodi') :
    //         error('Anda tidak diperkenankan menggunakan fitur ini');
    //         redirect('pa');
    //     endif;

    //     $data = array();
    //     $data['user'] = akses();
    //     $data['title'] = "Penasehat Akademik";
    //     $data['table'] = "Form Import Data";

    //     if (isset($_POST['preview'])) {

    //         $upload = $this->M_Import->upload_file($this->filename);

    //         if ($upload['result'] == "success") {
    //             $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    //             $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
    //             $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

    //             $data['sheet'] = $sheet;
    //         } else {
    //             $data['upload_error'] = $upload['error'];
    //         }
    //     }

    //     $this->load->view('admin/templates/header', $data);
    //     $this->load->view('admin/templates/sidebar', $data);
    //     $this->load->view('admin/templates/navbar', $data);
    //     $this->load->view('admin/module/pa/import', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }

    // public function import_action()
    // {
    //     if ($this->session->userdata('role') == 'prodi') :
    //         error('Anda tidak diperkenankan menggunakan fitur ini');
    //         redirect('pa');
    //     endif;

    //     $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
    //     $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    //     $spreadsheet = $reader->load($path);
    //     $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

    //     $data = array();

    //     $numrow = 1;
    //     foreach ($sheet as $row) {
    //         if ($numrow > 1) {
    //             array_push($data, array(
    //                 'nidn' => $row['A'],
    //                 'nim' => $row['B']
    //             ));
    //         }

    //         $numrow++;
    //     }

    //     $data = array_filter($data, 'array_filter');
    //     $this->M_Pa->insert_multiple($data);

    //     unlink($path);

    //     success('Data anda berhasil disimpan');
    //     redirect("pa");
    // }

    public function update()
    {
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Form Update Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pa/update', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function update_form()
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('pa');
        endif;

        $data = array();
        $data['user'] = akses();
        $data['title'] = "Penasehat Akademik";
        $data['table'] = "Form Update Data";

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
        $this->load->view('admin/module/pa/update', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function update_action()
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('pa');
        endif;

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $insert = array();
        $update = array();
        $numrow = 1;

        foreach ($sheet as $row) {
            if ($numrow > 1) {

                $cek_pa = $this->db->query('select * from pa where nim = ' . $this->db->escape($row['B']))->num_rows();

                if ($row['B']) :
                    if ($cek_pa > 0) :
                        array_push($update, array(
                            'nidn' => $row['A'],
                            'nim' => $row['B']
                        ));
                    else :
                        array_push($insert, array(
                            'nidn' => $row['A'],
                            'nim' => $row['B']
                        ));
                    endif;
                endif;
            }

            $numrow++;
        }

        function myFilter($var)
        {
            return ($var !== NULL && $var !== FALSE && $var !== "");
        }

        if ($insert) :
            $insert = array_filter($insert, 'myFilter');
            $this->M_Pa->insert_multiple($insert);
        endif;

        if ($update) :
            $update = array_filter($update, 'myFilter');
            $this->M_Pa->update_multiple($update);
        endif;

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("pa");
    }
}
