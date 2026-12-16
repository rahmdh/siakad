<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Ukt extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Ukt');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Dosen');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
    }

    function get_produk_json()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        header('Content-Type: application/json');
        echo $this->M_Ukt->get_all($kode_prodi, $mulai_semester);
    }

    public function index()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $data['title'] = "Keuangan";
        $data['subtitle'] = "UKT Mahasiswa";
        $data['table'] = "List UKT Mahasiswa";
        $data['action'] = "ukt/index";
        $data['action_form'] = "ukt/form/$kode_prodi";
        $data['action_import'] = "ukt/import";
        // $data['action_update'] = "ukt/update";

        if (isset($kode_prodi) and isset($mulai_semester)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['mulai_semester'] = $mulai_semester;
        endif;

        $data['prodi'] = $this->M_Prodi->get_on();
        $data['periode'] = $this->db->query('select mh.mulai_semester from mahasiswa_histori mh group by mulai_semester order by mulai_semester desc')->result_array();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/ukt/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function view($id = null)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $data['kode_prodi'] = $kode_prodi;
        $data['mulai_semester'] = $mulai_semester;

        $data['title'] = "Keuangan";
        $data['subtitle'] = "UKT Mahasiswa";
        $data['table'] = "List Data UKT Mahasiswa";

        $data['user'] = akses();
        $data['ukt'] = $this->M_Ukt->getByNim($id);
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($id);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/ukt/view', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $mhs = $this->M_Mahasiswa->getByNim($id);
        $this->db->where('nim', $id);
        $this->db->delete('biaya_ukt');
        success('Data anda berhasil dihapus');
        redirect('ukt/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
    }

    public function hapus_ukt($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $ukt = $this->M_Ukt->getById($id);
        $this->db->where('ukt_id', $id);
        $this->db->delete('biaya_ukt');
        success('Data anda berhasil dihapus');
        $ukt1 = $this->M_Ukt->getByNim($ukt['nim']);
        if (!empty($ukt1)) :
            redirect('ukt/view/' . $ukt['nim'] . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
        else :
            redirect('ukt/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
        endif;
    }

    public function import()
    {
        $data['title'] = "Keuangan";
        $data['subtitle'] = "UKT Mahasiswa";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/ukt/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $data['user'] = akses();
        $data['title'] = "Keuangan";
        $data['subtitle'] = "UKT Mahasiswa";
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
        $this->load->view('admin/module/ukt/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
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
                    'ukt' => $row['B'],
                    'mulai_semester' => $row['C']
                ));
            }

            $numrow++;
        }

        function myFilter($var)
        {
            return ($var['nim'] !== NULL && $var['nim'] !== FALSE && $var['nim'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Ukt->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("ukt");
    }

    // public function update()
    // {
    //     $data['title'] = "Keuangan";
    //     $data['subtitle'] = "UKT Mahasiswa";
    //     $data['table'] = "Form Update Data";

    //     $data['user'] = akses();

    //     $this->load->view('admin/templates/header', $data);
    //     $this->load->view('admin/templates/sidebar', $data);
    //     $this->load->view('admin/templates/navbar', $data);
    //     $this->load->view('admin/module/ukt/update', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }

    // public function update_form()
    // {
    //     $data = array();
    //     $data['user'] = akses();
    //     $data['title'] = "Keuangan";
    //     $data['subtitle'] = "UKT Mahasiswa";
    //     $data['table'] = "Form Update Data";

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
    //     $this->load->view('admin/module/ukt/update', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }

    // public function update_action()
    // {
    //     $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
    //     $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    //     $spreadsheet = $reader->load($path);
    //     $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

    //     $data = array();

    //     $numrow = 1;
    //     foreach ($sheet as $row) {
    //         if ($numrow > 1) {
    //             array_push($data, array(
    //                 'nim' => $row['A'],
    //                 'ukt' => $row['B'],
    //                 'mulai_semester' => $row['C']
    //             ));
    //         }

    //         $numrow++;
    //     }

    //     $data = array_filter($data, 'array_filter');
    //     $this->M_Ukt->update_multiple($data);

    //     unlink($path);

    //     success('Data anda berhasil disimpan');
    //     redirect("ukt");
    // }
}
