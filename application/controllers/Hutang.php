<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Hutang extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Hutang');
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
        echo $this->M_Hutang->get_all($kode_prodi, $mulai_semester);
    }

    public function index()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $data['title'] = "Keuangan";
        $data['subtitle'] = "Hutang";
        $data['table'] = "List hutang mahasiswa";
        $data['action'] = "hutang/index";
        $data['action_form'] = "hutang/form/$kode_prodi";
        $data['action_import'] = "hutang/import";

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
        $this->load->view('admin/module/hutang/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function view($id = null)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $data['kode_prodi'] = $kode_prodi;
        $data['mulai_semester'] = $mulai_semester;

        $data['title'] = "Keuangan";
        $data['subtitle'] = "Hutang";
        $data['table'] = "List Data hutang Mahasiswa";

        $data['user'] = akses();
        $data['hutang'] = $this->M_Hutang->getByNim($id);
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($id);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/hutang/view', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $this->db->where('nim', $id);
        $this->db->delete('biaya_hutang');
        success('Data anda berhasil dihapus');
        redirect('hutang/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
    }

    public function hapus_hutang($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $hutang = $this->M_Hutang->getById($id);
        $this->db->where('hutang_id', $id);
        $this->db->delete('biaya_hutang');
        success('Data anda berhasil dihapus');
        $hutang1 = $this->M_Hutang->getByNim($hutang['nim']);
        if (!empty($hutang1)) :
            redirect('hutang/view/' . $hutang['nim'] . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
        else :
            redirect('hutang/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
        endif;
    }

    public function import()
    {
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Hutang";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/hutang/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $data['user'] = akses();
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Hutang";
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
        $this->load->view('admin/module/hutang/import', $data);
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
                    'biaya' => $row['B'],
                    'keterangan' => $row['C'],
                    'semester' => $row['D']
                ));
            }

            $numrow++;
        }

        $data = array_filter($data, 'array_filter');
        $this->M_Hutang->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("hutang");
    }
}
