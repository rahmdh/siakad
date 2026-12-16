<?php
defined('BASEPATH') or exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
// use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Tagihan extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Tagihan');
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
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);

        header('Content-Type: application/json');
        echo $this->M_Tagihan->get($kode_prodi, $periode_buat, $status_mhs);
    }

    public function index()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['kode_prodi'] = isset($kode_prodi) ? $kode_prodi : 'all';
        $data['periode_buat'] = isset($periode_buat) ? $periode_buat : 'all';
        $data['status_mhs'] = isset($status_mhs) ? $status_mhs : 'all';

        $data['title'] = "Keuangan";
        $data['subtitle'] = "Tagihan Pembayaran";
        $data['table'] = "List Tagihan Pembayaran Mahasiswa";
        $data['action'] = "tagihan/index";
        $data['action_import'] = "tagihan/import?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs";
        $data['user'] = akses();

        $data['prodi'] = $this->M_Prodi->get_on();
        $data['periode'] = $this->db->query('select h2h_tagihan.periode_buat 
        FROM h2h_tagihan
        group by periode_buat order by periode_buat desc')->result_array();
        $data['status'] = $this->db->query("SELECT id, nama FROM akm_jenis")->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/tagihan/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function edit($id = null)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Tagihan Pembayaran";
        $data['form'] = "Form edit data tagihan";
        $data['action'] = "tagihan/edit/" . $id . "?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs";
        $data['user'] = akses();
        $data['data'] = $this->M_Tagihan->getById($id);
        $data['periode'] = $this->M_Periode->get();

        $this->form_validation->set_rules('no_bayar', 'no_bayar', 'required');
        $this->form_validation->set_rules('semester', 'semester', 'required');
        $this->form_validation->set_rules('jadwal', 'jadwal', 'required');
        $this->form_validation->set_rules('total_nominal', 'total_nominal', 'required');
        $this->form_validation->set_rules('keterangan', 'keterangan', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/tagihan/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $no_bayar = htmlspecialchars($this->input->post('no_bayar', true));
            $semester = htmlspecialchars($this->input->post('semester', true));
            $jadwal = ubahFormat(htmlspecialchars($this->input->post('jadwal', true)));
            $start = $jadwal['startDate'];
            $end = $jadwal['endDate'];
            $total_nominal = htmlspecialchars($this->input->post('total_nominal', true));
            $keterangan = htmlspecialchars($this->input->post('keterangan', true));
            $tagihan_id = $this->uri->segment(3);
            $tagihan = $this->M_Tagihan->getById($tagihan_id);

            if ($no_bayar != $tagihan['no_bayar'] or $start != $tagihan['start'] or $end != $tagihan['end']) {
                $cek = $this->db->query('select * from h2h_tagihan where tagihan_id != "' . $tagihan_id . '" AND no_bayar = "' . $no_bayar . '" AND status_bayar = "unpaid"
                AND ("' . $start . '" between start and end) AND ("' . $end . '" between start and end)
                ')->num_rows();

                if ($cek > 0) :
                    error('Sudah tersedia tagihan dengan no bayar yang sama di jadwal yang sama dan belum terbayar');
                    redirect('tagihan/edit/' . $tagihan_id);
                endif;
            }

            $this->db->set('no_bayar', $no_bayar);
            $this->db->set('semester', $semester);
            $this->db->set('start', $start);
            $this->db->set('end', $end);
            $this->db->set('total_nominal', $total_nominal);
            $this->db->set('keterangan', $keterangan);
            $this->db->where('tagihan_id', $tagihan_id);
            $this->db->update('h2h_tagihan');
            success('Data anda berhasil diupdate');
            redirect('tagihan/edit/' . $tagihan_id . "?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs");
        }
    }

    public function perpanjang()
    {
        $start = htmlspecialchars($this->input->post('start', true));
        $end = htmlspecialchars($this->input->post('end', true));

        $this->db->set('start', $start);
        $this->db->set('end', $end);
        $this->db->where('status_bayar', 'unpaid');
        $this->db->where('periode_buat', $this->session->userdata('periode'));
        $this->db->update('h2h_tagihan');
        success('Data anda berhasil diupdate');
        redirect('tagihan');
    }

    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['tagihan'] = $this->M_Tagihan->getById($id);

        $this->db->where('tagihan_id', $id);
        $this->db->delete('h2h_tagihan');
        success('Data anda berhasil dihapus');
        redirect("tagihan/index?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs");
    }

    public function import()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['kode_prodi'] = isset($kode_prodi) ? $kode_prodi : 'all';
        $data['periode_buat'] = isset($periode_buat) ? $periode_buat : 'all';
        $data['status_mhs'] = isset($status_mhs) ? $status_mhs : 'all';

        $data['title'] = "Keuangan";
        $data['subtitle'] = "Tagihan Pembayaran";
        $data['table'] = "Form Import Data";
        $data['user'] = akses();
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/tagihan/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['kode_prodi'] = isset($kode_prodi) ? $kode_prodi : 'all';
        $data['periode_buat'] = isset($periode_buat) ? $periode_buat : 'all';
        $data['status_mhs'] = isset($status_mhs) ? $status_mhs : 'all';

        $data['user'] = akses();
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Tagihan Pembayaran";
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
        $this->load->view('admin/module/tagihan/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        $data = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode_buat = $this->input->get('periode_buat', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        $numrow = 1;
        foreach ($sheet as $row) {
            if ($numrow > 1) {
                $data['user'] = akses();
                date_default_timezone_set("Asia/Bangkok");
                $date = date("Y-m-d");
                $date_3 = date('Y-m-d', strtotime($date . ' + 30 days'));
                $time = date("H:i:s");
                $start =  $date . ' ' . $time;
                $end =  $date_3 . ' ' . $time;

                if ($row['A']) :
                    $no_bayar = preg_replace("/[^0-9]/", "", $row['A']);
                    $no_bayar = substr($no_bayar, -4);
                    $no_bayar = $no_bayar . '' . $row['B'];
                // echo $no_bayar . '<br>';
                endif;

                $tagihan_id = uniqid();
                array_push($data, array(
                    'tagihan_id' => $tagihan_id,
                    'no_bayar' => $no_bayar,
                    'nim' => $row['A'],
                    'semester' => $row['B'],
                    'start' => $start,
                    'end' => $end,
                    'urutan' => 1,
                    'jenis_tagihan' => 1,
                    'total_nominal' => $row['C'],
                    'status_bayar' => 'unpaid',
                    'jenis' => 'UKT',
                    'date_created' => $start,
                    'keterangan' => $row['D'],
                    'periode_buat' => $row['E'],
                ));
            }
            $numrow++;
        }

        function myFilter($var)
        {
            return ($var['nim'] !== NULL && $var['nim'] !== FALSE && $var['nim'] !== "");
        }

        $data = array_filter($data, 'myFilter');

        $this->M_Tagihan->insert_multiple($data);
        unlink($path);
        success('Data anda berhasil disimpan');
        redirect("tagihan/index?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs");
    }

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
        $sheet->setCellValue('F3', 'Batas Waktu Bayar');
        $sheet->setCellValue('G3', 'Jumlah Bayar');
        $sheet->setCellValue('H3', 'Pembayaran untuk periode');
        $sheet->setCellValue('I3', 'Keterangan');
        $sheet->setCellValue('J3', 'Status Bayar');
        $sheet->setCellValue('K3', 'AKM Mahasiswa');
        $sheet->setCellValue('L3', 'Status Keluar');

        $start = htmlspecialchars($this->input->post('start', true));
        $end = htmlspecialchars($this->input->post('end', true));
        $riwayat = $this->M_Tagihan->report($start, $end);
        $no = 1;
        $x = 4;
        foreach ($riwayat as $row) {
            $sheet->setCellValue('A' . $x, $no++);
            $sheet->setCellValue('B' . $x, $row['nim']);
            $sheet->setCellValue('C' . $x, $row['nama']);
            $sheet->setCellValue('D' . $x, $row['nama_prodi']);
            $sheet->setCellValue('E' . $x, $row['no_bayar']);
            $sheet->setCellValue('F' . $x, $row['start'] . ' - ' . $row['end']);
            $sheet->setCellValue('G' . $x, $row['total_nominal']);
            $sheet->setCellValue('H' . $x, $row['semester']);
            $sheet->setCellValue('I' . $x, $row['keterangan']);
            $sheet->setCellValue('J' . $x, $row['status_bayar']);
            $sheet->setCellValue('K' . $x, $row['status_akm']);
            $sheet->setCellValue('L' . $x, $row['jk_nama']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan-Tagihan-Bayar';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}
