<?php
defined('BASEPATH') or exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Riwayat extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Riwayat');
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
        echo $this->M_Riwayat->get($kode_prodi, $mulai_semester);
    }
    public function index()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Riwayat Pembayaran";
        $data['table'] = "List Riwayat Pembayaran Mahasiswa";
        $data['action'] = "riwayat/index";
        $data['action_form'] = "riwayat/form/$kode_prodi";
        $data['action_import'] = "riwayat/import";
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
        $this->load->view('admin/module/riwayat/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }
    public function view($nim = null)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $data['kode_prodi'] = $kode_prodi;
        $data['mulai_semester'] = $mulai_semester;
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Riwayat Pembayaran";
        $data['table'] = "List Data Riwayat Pembayaran Mahasiswa";
        $data['user'] = akses();
        $data['riwayat'] = $this->M_Riwayat->getByNim($nim);
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($nim);
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/riwayat/view', $data);
        $this->load->view('admin/templates/footer', $data);
    }
    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);

        $data['riwayat'] = $this->M_Riwayat->getById($id);

        $this->db->where('id', $id);
        $this->db->delete('biaya_history');
        success('Data anda berhasil dihapus');
        redirect('riwayat/view/' . $data['riwayat']['nim'] . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester);
    }

    // public function import()
    // {
    //     $data['title'] = "Keuangan";
    //     $data['subtitle'] = "Riwayat Pembayaran";
    //     $data['table'] = "Form Import Data";
    //     $data['user'] = akses();
    //     $this->load->view('admin/templates/header', $data);
    //     $this->load->view('admin/templates/sidebar', $data);
    //     $this->load->view('admin/templates/navbar', $data);
    //     $this->load->view('admin/module/riwayat/import', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }
    // public function import_form()
    // {
    //     $data = array();
    //     $data['user'] = akses();
    //     $data['title'] = "Keuangan";
    //     $data['subtitle'] = "Riwayat Pembayaran";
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
    //     $this->load->view('admin/module/riwayat/import', $data);
    //     $this->load->view('admin/templates/footer', $data);
    // }

    // public function import_action()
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
    //                 'semester' => $row['B'],
    //                 'jumlah_bayar' => $row['C'],
    //                 'status_bayar' => 'paid'
    //             ));
    //         }
    //         $numrow++;
    //     }
    //     $data = array_filter($data, 'array_filter');
    //     $this->M_Riwayat->insert_multiple($data);
    //     unlink($path);
    //     success('Data anda berhasil disimpan');
    //     redirect("riwayat");
    // }

    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', "List Tagihan Pembayaran");
        $sheet->mergeCells('A1:O1');

        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'NIM');
        $sheet->setCellValue('C3', 'Nama');
        $sheet->setCellValue('D3', 'Program Studi');
        $sheet->setCellValue('E3', 'No Pembayaran');
        $sheet->setCellValue('F3', 'Waktu Bayar');
        $sheet->setCellValue('G3', 'Jumlah Bayar');
        $sheet->setCellValue('H3', 'Pembayaran untuk periode');
        $sheet->setCellValue('I3', 'Keterangan');
        $sheet->setCellValue('J3', 'Status Bayar');
        $sheet->setCellValue('K3', 'Date Reversal');

        $start = htmlspecialchars($this->input->post('start', true));
        $end = htmlspecialchars($this->input->post('end', true));
        $riwayat = $this->M_Riwayat->report($start, $end);
        $no = 1;
        $x = 4;
        foreach ($riwayat as $row) {
            $sheet->setCellValue('A' . $x, $no++);
            $sheet->setCellValue('B' . $x, $row['nim']);
            $sheet->setCellValue('C' . $x, $row['nama']);
            $sheet->setCellValue('D' . $x, $row['nama_prodi']);
            $sheet->setCellValue('E' . $x, $row['no_bayar']);
            $sheet->setCellValue('F' . $x, $row['date_created']);
            $sheet->setCellValue('G' . $x, $row['jumlah_bayar']);
            $sheet->setCellValue('H' . $x, $row['semester']);
            $sheet->setCellValue('I' . $x, $row['keterangan']);
            $sheet->setCellValue('J' . $x, $row['status_bayar']);
            $sheet->setCellValue('K' . $x, $row['date_reversal']);
            // $sheet->getStyle('O' . $x)
            // ->getAlignment()->setWrapText(true);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan-Riwayat-Bayar';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}
