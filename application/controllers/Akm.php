<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Akm extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Akm');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Dosen');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
    }

    public function import()
    {
        $data['title'] = "Aktivitas Kuliah Mahasiswa";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/akm/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $data['user'] = akses();
        $data['title'] = "Aktivitas Kuliah Mahasiswa";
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
        $this->load->view('admin/module/akm/import', $data);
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
                    'status_akm' => $row['B'],
                    'semester' => $row['C']
                ));
            }

            $numrow++;
        }
        function myFilter($var)
        {
            return ($var['nim'] !== NULL && $var['nim'] !== FALSE && $var['nim'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Akm->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("akm/import");
    }
}
