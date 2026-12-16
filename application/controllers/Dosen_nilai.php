<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Dosen_nilai extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Nilai');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Mk');
    }

    public function index()
    {
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);

        $data['title'] = "Penilaian Mahasiswa";
        $data['table'] = "Daftar jadwal yang diampu";
        $data['action'] = "dosen_nilai/index";

        $data['user'] = akses();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['periode'] = $this->M_Nilai->getSemester($data['user']['username']);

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
        $this->load->view('admin/module/dosen_nilai/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function nilai()
    {
        $jadwal_id = $this->input->get('jadwal_id', TRUE);
        $mk_id = $this->input->get('mk_id', TRUE);
        $nama_kelas = $this->input->get('nama_kelas', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $kode_prodi_filter = $this->input->get('kode_prodi_filter', TRUE);
        $semester = $this->input->get('semester', TRUE);
        $data['getjadwal_id'] = $jadwal_id;
        $data['getmk_id'] = $mk_id;
        $data['getnama_kelas'] = $nama_kelas;
        $data['getprodi'] = $kode_prodi;
        $data['getprodi_filter'] = $kode_prodi_filter;
        $data['getsemester'] = $semester;

        $data['title'] = "Penilaian Mahasiswa";
        $data['table'] = "Form Penilaian Mahasiswa";
        $data['action'] = "dosen_nilai/nilai?jadwal_id=$jadwal_id&mk_id=$mk_id&nama_kelas=$nama_kelas&kode_prodi=$kode_prodi&semester=$semester";
        $data['excel'] = "dosen_nilai/export?jadwal_id=$jadwal_id&mk_id=$mk_id&nama_kelas=$nama_kelas&kode_prodi=$kode_prodi&semester=$semester";

        $data['user'] = akses();
        // $data['data'] = $this->M_Nilai->getnilai($jadwal_id, $mk_id, $nama_kelas, $kode_prodi, $semester, $data['user']['username']);
        if ($jadwal_id) :
            $jadwal = $this->db->query('select * from jadwal where jadwal_id = "' . $jadwal_id . '" and nidn = "' . $data['user']['username'] . '"')->num_rows();

            if ($jadwal == 0) :
                error('Data yang anda masukkan tidak ditemukan');
                redirect('dosen_jadwal');
            endif;
        else :
            $jadwal = $this->db->query('select * from krs where mk_id = "' . $mk_id . '" and nama_kelas = "' . $nama_kelas . '" and kode_prodi = "' . $kode_prodi . '" and semester = "' . $semester . '" and nidn = "' . $data['user']['username'] . '"')->num_rows();

            if ($jadwal == 0) :
                error('Data yang anda masukkan tidak ditemukan');
                redirect('dosen_nilai/index?mulai_semester=' . $semester . '&kode_prodi=' . $kode_prodi);
            endif;
        endif;

        $data['periode'] = $this->db->query('select * from periode where semester = ' . $data['user']['semester'])->row_array();
        $data['mk'] = $this->M_Mk->getById($mk_id);

        $now = date('Y-m-d');
        $data['now'] = date('Y-m-d', strtotime($now));
        $data['start'] = date('Y-m-d', strtotime($data['periode']['tgl_mulai_nilai']));
        $data['end'] = date('Y-m-d', strtotime($data['periode']['tgl_akhir_nilai']));

        $this->form_validation->set_rules('tes', 'tes', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/module/dosen_nilai/nilai', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if (($data['now'] < $data['start']) or ($data['now'] > $data['end'])) {
                error('Masa waktu pengisian nilai anda telah habis');
                redirect('dosen_nilai/nilai?jadwal_id=' . $jadwal_id . '&mk_id=' . $mk_id . '&nama_kelas=' . $nama_kelas . '&kode_prodi=' . $kode_prodi . '&semester=' . $semester);
            }

            $nilai_angka = $this->input->post('nilai_angka');
            $krs_id = $this->input->post('krs_id');
            $nim = $this->input->post('nim');

            for ($i = 0; $i < count($krs_id); $i++) {
                $this->db->set('nilai_angka', $nilai_angka[$i]);
                $this->db->where('krs_id', $krs_id[$i]);
                $this->db->where('nim', $nim[$i]);
                $this->db->update('krs');
            }

            success('Data anda berhasil diperbaharui');
            redirect('dosen_nilai/nilai?jadwal_id=' . $jadwal_id . '&mk_id=' . $mk_id . '&nama_kelas=' . $nama_kelas . '&kode_prodi=' . $kode_prodi . '&semester=' . $semester);
        endif;
    }

    public function export()
    {
        $jadwal_id = $this->input->get('jadwal_id', TRUE);
        $mk_id = $this->input->get('mk_id', TRUE);
        $nama_kelas = $this->input->get('nama_kelas', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        $data['user'] = akses();

        $list_nilai = $this->M_Nilai->getnilai($jadwal_id, $mk_id, $nama_kelas, $kode_prodi, $semester, $data['user']['username']);
        $mk = $this->M_Mk->getById($mk_id);
        $periode = $this->db->query('select * from periode where semester = ' . $data['user']['semester'])->row_array();
        $prodi = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->row_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', "Data Nilai Mahasiswa Pada Mata Kuliah " . $mk['nama_mk'] . ' (' . $mk['kode_mk'] . ') - ' . $mk['total_sks'] . ' SKS');
        $sheet->mergeCells('A1:F1');
        // $sheet->getStyle('A1:F1')->getAlignment()->setWrapText(true);
        $sheet->setCellValue('A2', "Program Studi " . $prodi['nama_prodi']);
        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A3', "Tahun Ajaran " . $periode['keterangan']);
        $sheet->mergeCells('A3:F3');

        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'NIM');
        $sheet->setCellValue('C5', 'Nama');
        $sheet->setCellValue('D5', 'Nilai Angka');
        $sheet->setCellValue('E5', 'Nilai Huruf');
        $sheet->setCellValue('F5', 'Nilai Indeks');

        $no = 1;
        $x = 6;
        foreach ($list_nilai as $row) {
            $sheet->setCellValue('A' . $x, $no++);
            $sheet->setCellValue('B' . $x, $row['nim']);
            $sheet->setCellValue('C' . $x, $row['nama_mhs']);
            $sheet->setCellValue('D' . $x, $row['nilai_angka']);
            $sheet->setCellValue('E' . $x, $row['nilai_huruf']);
            $sheet->setCellValue('F' . $x, $row['nilai_indeks']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Laporan-Nilai-Mahasiswa';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}
