<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Data extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Prodi');
        $this->load->model('M_Kurikulum');
        $this->load->model('M_Mk');
        $this->load->model('M_Data');
        $this->load->model('M_Periode');

        $this->load->model('M_Import');
        $this->load->model('M_Nilai');
    }

    public function index()
    {
        $data['title'] = "Pangkalan Data";
        $data['table'] = "List data terkait PDDIKTI";

        $data['user'] = akses();
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['periode'] = $this->M_Periode->get();
        if ($data['user']['role'] == 'prodi') :
            $prodi = $data['user']['prodi'];
            $data['kurikulum'] = $this->M_Kurikulum->get($prodi, null);
        elseif ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
            $data['kurikulum'] = $this->M_Kurikulum->get(null, $fakultas);
        else :
            $data['kurikulum'] = $this->M_Kurikulum->get(null, null);
        endif;


        $data['periode_mhs'] = $this->db->query('select mh.mulai_semester from mahasiswa_histori mh group by mulai_semester order by mulai_semester desc')->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/data/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function mk()
    {
        $data['user'] = akses();
        $kurikulum_id = $this->input->get('kurikulum_id', TRUE);
        $mk = $this->M_Mk->get($kurikulum_id);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Kode MK');
        $sheet->setCellValue('B1', 'Nama MK');
        $sheet->setCellValue('C1', 'Jenis MK');
        $sheet->setCellValue('D1', 'SKS Tatap Muka');
        $sheet->setCellValue('E1', 'SKS Praktek');
        $sheet->setCellValue('F1', 'SKS Praktek Lapangan');
        $sheet->setCellValue('G1', 'SKS Simulasi');
        $sheet->setCellValue('H1', 'Metode Pembelajaran');
        $sheet->setCellValue('I1', 'Tanggal Mulai Efektif');
        $sheet->setCellValue('J1', 'Tanggal Akhir Efektif');
        $sheet->setCellValue('K1', 'Semester');
        $sheet->setCellValue('L1', 'Kurikulum');
        $sheet->setCellValue('M1', 'Wajib');
        $sheet->setCellValue('N1', 'Kode Prodi');

        $x = 2;
        $kode_prodi = '';
        foreach ($mk as $row) {
            if ($row['tgl_mulai'] == '0000-00-00') :
                $row['tgl_mulai'] = '';
            endif;

            if ($row['tgl_akhir'] == '0000-00-00') :
                $row['tgl_akhir'] = '';
            endif;

            $sheet->setCellValue('A' . $x, $row['kode_mk']);
            $sheet->setCellValue('B' . $x, $row['nama_mk']);
            $sheet->setCellValue('C' . $x, $row['jenis_mk']);
            $sheet->setCellValue('D' . $x, $row['sks_tatapmuka']);
            $sheet->setCellValue('E' . $x, $row['sks_praktek']);
            $sheet->setCellValue('F' . $x, $row['sks_praktek_lapangan']);
            $sheet->setCellValue('G' . $x, $row['sks_simulasi']);
            $sheet->setCellValue('H' . $x, $row['metode_pembelajaran']);
            $sheet->setCellValue('I' . $x, $row['tgl_mulai']);
            $sheet->setCellValue('J' . $x, $row['tgl_akhir']);
            $sheet->setCellValue('K' . $x, $row['semester']);
            $sheet->setCellValue('L' . $x, $row['mulai_berlaku']);
            $sheet->setCellValue('M' . $x, $row['wajib']);
            $sheet->setCellValue('N' . $x, $row['kode_prodi']);
            $x++;

            $kode_prodi = $row['kode_prodi'];
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Matkul-Template-' . $kode_prodi;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function mahasiswa()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);

        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $mahasiswa = $this->M_Data->mahasiswa($kode_prodi, $mulai_semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'NIM');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Tempat Lahir');
        $sheet->setCellValue('D1', 'Tanggal Lahir');
        $sheet->setCellValue('E1', 'Jenis Kelamin');
        $sheet->setCellValue('F1', 'NIK');
        $sheet->setCellValue('G1', 'Agama');
        $sheet->setCellValue('H1', 'NISN');
        $sheet->setCellValue('I1', 'Jalur Pendaftaran');
        $sheet->setCellValue('J1', 'NPWP');
        $sheet->setCellValue('K1', 'Kewarganegaraan');
        $sheet->setCellValue('L1', 'Jenis Pendaftaran');
        $sheet->setCellValue('M1', 'Tanggal Masuk Kuliah');
        $sheet->setCellValue('N1', 'Mulai Semester');
        $sheet->setCellValue('O1', 'Jalan');
        $sheet->setCellValue('P1', 'RT');
        $sheet->setCellValue('Q1', 'RW');
        $sheet->setCellValue('R1', 'Nama Dusun');
        $sheet->setCellValue('S1', 'Kelurahan');
        $sheet->setCellValue('T1', 'Kecamatan');
        $sheet->setCellValue('U1', 'Kode POS');
        $sheet->setCellValue('V1', 'Jenis Tinggal');
        $sheet->setCellValue('W1', 'Alat Transportasi');
        $sheet->setCellValue('X1', 'Telp Rumah');
        $sheet->setCellValue('Y1', 'NO HP');
        $sheet->setCellValue('Z1', 'Email');
        $sheet->setCellValue('AA1', 'Terima KPS');
        $sheet->setCellValue('AB1', 'No KPS');
        $sheet->setCellValue('AC1', 'NIK Ayah');
        $sheet->setCellValue('AD1', 'Nama Ayah');
        $sheet->setCellValue('AE1', 'Tgl Lahir Ayah');
        $sheet->setCellValue('AF1', 'Pendidikan Ayah');
        $sheet->setCellValue('AG1', 'Pekerjaan Ayah');
        $sheet->setCellValue('AH1', 'Penghasilan Ayah');
        $sheet->setCellValue('AI1', 'NIK Ibu');
        $sheet->setCellValue('AJ1', 'Nama Ibu');
        $sheet->setCellValue('AK1', 'Tgl Lahir Ibu');
        $sheet->setCellValue('AL1', 'Pendidikan Ibu');
        $sheet->setCellValue('AM1', 'Pekerjaan Ibu');
        $sheet->setCellValue('AN1', 'Penghasilan Ibu');
        $sheet->setCellValue('AO1', 'Nama Wali');
        $sheet->setCellValue('AP1', 'Tgl Lahir Wali');
        $sheet->setCellValue('AQ1', 'Pendidikan Wali');
        $sheet->setCellValue('AR1', 'Pekerjaan Wali');
        $sheet->setCellValue('AS1', 'Penghasilan Wali');
        $sheet->setCellValue('AT1', 'Kode Prodi');
        $sheet->setCellValue('AU1', 'Jenis Pembiayaan');
        $sheet->setCellValue('AV1', 'Jumlah Biaya Masuk');
        // $sheet->setCellValue('AW1', 'SKS Diakui');
        $sheet->setCellValue('AW1', 'Asal PT');
        $sheet->setCellValue('AX1', 'Asal Prodi');
        $sheet->setCellValue('AY1', 'Kabupaten');

        $x = 2;
        foreach ($mahasiswa as $row) {
            if ($row['ayah_tgl_lahir'] == '0000-00-00') :
                $row['ayah_tgl_lahir'] = '';
            endif;
            if ($row['ibu_tgl_lahir'] == '0000-00-00') :
                $row['ibu_tgl_lahir'] = '';
            endif;
            if ($row['wali_tgl_lahir'] == '0000-00-00') :
                $row['wali_tgl_lahir'] = '';
            endif;

            $sheet->setCellValue('A' . $x, $row['nim']);
            $sheet->setCellValue('B' . $x, $row['nama']);
            $sheet->setCellValue('C' . $x, $row['tmpt_lahir']);
            $sheet->setCellValue('D' . $x, $row['tgl_lahir']);
            $sheet->setCellValue('E' . $x, $row['jenis_kelamin']);
            $sheet->setCellValue('F' . $x, $row['nik']);
            $sheet->setCellValue('G' . $x, $row['agama']);
            $sheet->setCellValue('H' . $x, $row['nisn']);
            $sheet->setCellValue('I' . $x, $row['jalur_pendaftaran']);
            $sheet->setCellValue('J' . $x, $row['npwp']);
            $sheet->setCellValue('K' . $x, $row['kewarganegaraan']);
            $sheet->setCellValue('L' . $x, $row['jenis_pendaftaran']);
            $sheet->setCellValue('M' . $x, $row['tgl_masuk_kuliah']);
            $sheet->setCellValue('N' . $x, $row['mulai_semester']);


            $sheet->setCellValue('O' . $x, $row['jalan']);
            $sheet->setCellValue('P' . $x, $row['rt']);
            $sheet->setCellValue('Q' . $x, $row['rw']);
            $sheet->setCellValue('R' . $x, $row['nama_dusun']);
            $sheet->setCellValue('S' . $x, $row['kelurahan']);
            $sheet->setCellValue('T' . $x, $row['kecamatan']);
            $sheet->setCellValue('U' . $x, $row['kode_pos']);
            $sheet->setCellValue('V' . $x, $row['jenis_tinggal']);
            $sheet->setCellValue('W' . $x, $row['alat_transportasi']);
            $sheet->setCellValue('X' . $x, $row['telp_rumah']);
            $sheet->setCellValue('Y' . $x, $row['no_hp']);
            $sheet->setCellValue('Z' . $x, $row['email']);
            $sheet->setCellValue('AA' . $x, $row['kps']);
            $sheet->setCellValue('AB' . $x, $row['no_kps']);
            $sheet->setCellValue('AC' . $x, $row['ayah_nik']);
            $sheet->setCellValue('AD' . $x, $row['ayah_nama']);
            $sheet->setCellValue('AE' . $x, $row['ayah_tgl_lahir']);
            $sheet->setCellValue('AF' . $x, $row['ayah_pendidikan']);
            $sheet->setCellValue('AG' . $x, $row['ayah_pekerjaan']);
            $sheet->setCellValue('AH' . $x, $row['ayah_penghasilan']);
            $sheet->setCellValue('AI' . $x, $row['ibu_nik']);
            $sheet->setCellValue('AJ' . $x, $row['ibu_nama']);
            $sheet->setCellValue('AK' . $x, $row['ibu_tgl_lahir']);
            $sheet->setCellValue('AL' . $x, $row['ibu_pendidikan']);
            $sheet->setCellValue('AM' . $x, $row['ibu_pekerjaan']);
            $sheet->setCellValue('AN' . $x, $row['ibu_penghasilan']);
            $sheet->setCellValue('AO' . $x, $row['wali_nama']);
            $sheet->setCellValue('AP' . $x, $row['wali_tgl_lahir']);
            $sheet->setCellValue('AQ' . $x, $row['wali_pendidikan']);
            $sheet->setCellValue('AR' . $x, $row['wali_pekerjaan']);
            $sheet->setCellValue('AS' . $x, $row['wali_penghasilan']);
            $sheet->setCellValue('AT' . $x, $row['kode_prodi']);
            $sheet->setCellValue('AU' . $x, $row['jenis_pembiayaan']);
            $sheet->setCellValue('AV' . $x, $row['jumlah_biaya_masuk']);
            // $sheet->setCellValue('AW' . $x, $row['sks_diakui']);
            $sheet->setCellValue('AW' . $x, $row['asal_pt']);
            $sheet->setCellValue('AX' . $x, $row['asal_prodi']);
            $sheet->setCellValue('AY' . $x, $row['nm_wil']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Mhs-Template-' . $kode_prodi . '-' . $mulai_semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function kelas()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $kelas = $this->M_Data->kelas($kode_prodi, $semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'Kode MK');
        $sheet->setCellValue('C1', 'Nama MK');
        $sheet->setCellValue('D1', 'Kelas');
        $sheet->setCellValue('E1', 'Bahasan');
        $sheet->setCellValue('F1', 'Kelas Kampus Merdeka');
        $sheet->setCellValue('G1', 'Lingkup');
        $sheet->setCellValue('H1', 'Mode Kuliah');
        $sheet->setCellValue('I1', 'Tanggal Tutup Pendaftaran');
        $sheet->setCellValue('J1', 'Kapasitas');
        $sheet->setCellValue('K1', 'Tanggal Mulai Efektif');
        $sheet->setCellValue('L1', 'Tanggal Akhir Efektif');
        $sheet->setCellValue('M1', 'Kode Prodi');

        $x = 2;
        foreach ($kelas as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['kode_mk']);
            $sheet->setCellValue('C' . $x, $row['nama_mk']);
            $sheet->setCellValue('D' . $x, $row['nama_kelas']);
            $sheet->setCellValue('E' . $x, '');
            $sheet->setCellValue('F' . $x, 0);
            $sheet->setCellValue('G' . $x, '');
            $sheet->setCellValue('H' . $x, '');
            $sheet->setCellValue('I' . $x, '');
            $sheet->setCellValue('J' . $x, '');
            $sheet->setCellValue('K' . $x, '');
            $sheet->setCellValue('L' . $x, '');
            $sheet->setCellValue('M' . $x, $row['kode_prodi']);

            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Kelas-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function dosen_ajar()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $dosen = $this->M_Data->dosen($kode_prodi, $semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'NIDN');
        $sheet->setCellValue('C1', 'Nama Dosen');
        $sheet->setCellValue('D1', 'Kode MK');
        $sheet->setCellValue('E1', 'Nama Kelas');
        $sheet->setCellValue('F1', 'Tatap Muka');
        $sheet->setCellValue('G1', 'Tatap Muka Realisasi');
        $sheet->setCellValue('H1', 'Kode Prodi');
        $sheet->setCellValue('I1', 'SKS Ajar');

        $x = 2;
        foreach ($dosen as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['nidn']);
            $sheet->setCellValue('C' . $x, $row['nama_dosen']);
            $sheet->setCellValue('D' . $x, $row['kode_mk']);
            $sheet->setCellValue('E' . $x, $row['nama_kelas']);
            $sheet->setCellValue('F' . $x, '16');
            $sheet->setCellValue('G' . $x, '16');
            $sheet->setCellValue('H' . $x, $row['kode_prodi']);
            $sheet->setCellValue('I' . $x, $row['total_sks']);

            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Dosen_ajar-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function nilai()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $nilai = $this->M_Data->nilai($kode_prodi, $semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'NIM');
        $sheet->setCellValue('B1', 'Nama Mahasiswa');
        $sheet->setCellValue('C1', 'Kode MK');
        $sheet->setCellValue('D1', 'Nama MK');
        $sheet->setCellValue('E1', 'Semester');
        $sheet->setCellValue('F1', 'Kelas');
        $sheet->setCellValue('G1', 'Nilai Huruf');
        $sheet->setCellValue('H1', 'Nilai Indeks');
        $sheet->setCellValue('I1', 'Nilai Angka');
        $sheet->setCellValue('J1', 'Kode Prodi');
        $sheet->setCellValue('K1', 'Kode Prodi Kelas');

        $x = 2;
        foreach ($nilai as $row) {
            $sheet->setCellValue('A' . $x, $row['nim']);
            $sheet->setCellValue('B' . $x, $row['nama_mhs']);
            $sheet->setCellValue('C' . $x, $row['kode_mk']);
            $sheet->setCellValue('D' . $x, $row['nama_mk']);
            $sheet->setCellValue('E' . $x, $row['semester']);
            $sheet->setCellValue('F' . $x, $row['nama_kelas']);
            $sheet->setCellValue('G' . $x, $row['nilai_huruf']);
            $sheet->setCellValue('H' . $x, $row['nilai_indeks']);
            $sheet->setCellValue('I' . $x, trim(str_replace(',', '.', $row['nilai_angka'])));
            $sheet->setCellValue('J' . $x, $row['kode_prodi']);
            $sheet->setCellValue('K' . $x, $row['kode_prodi_kelas']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Nilai-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function akm()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $akm = $this->M_Data->akm_n($kode_prodi, $semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'NIM');
        $sheet->setCellValue('B1', 'Nama Mahasiswa');
        $sheet->setCellValue('C1', 'Semester');
        $sheet->setCellValue('D1', 'SKS');
        $sheet->setCellValue('E1', 'IP Semester');
        $sheet->setCellValue('F1', 'SKS Kumulatif');
        $sheet->setCellValue('G1', 'IP Kumulatif');
        $sheet->setCellValue('H1', 'Status');
        $sheet->setCellValue('I1', 'Kode Prodi');
        $sheet->setCellValue('J1', 'Biaya Kuliah Semester');
        $sheet->setCellValue('K1', 'Jenis Pembiayaan');

        $x = 2;
        foreach ($akm as $row) {

            $m_ips = $this->M_Data->ips($row['nim'], $semester);
            $m_ipk = $this->M_Data->ipk($row['nim'], $semester);
            if (empty($m_ips)) :
                $ips = 0;
                $sks_semester = 0;
            else :
                $ips = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
                $sks_semester = $m_ips['total_sks'];
            endif;

            if (empty($m_ipk)) :
                $ipk = 0;
                $sks_total = 0;
            else :
                $ipk = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
                $sks_total = $m_ipk['total_sks'];
            endif;

            // if ($row['status_akm'] != 'A') {
            //     if ($row['status_krs'] !== null) :
            //         if ($row['status_krs'] == '4') :
            //             $row['status_akm'] = 'A';
            //         endif;
            //     endif;
            // } elseif ($row['status_akm'] == 'A') {
            //     if (empty($row['status_krs']) or $row['status_krs'] != '4') :
            //         $row['status_akm'] = 'N';
            //     endif;
            // }

            $sheet->setCellValue('A' . $x, $row['nim']);
            $sheet->setCellValue('B' . $x, $row['nama_mhs']);
            $sheet->setCellValue('C' . $x, $semester);
            // $sheet->setCellValue('D' . $x, $row['sks_semester']);
            $sheet->setCellValue('D' . $x, $sks_semester);
            $sheet->setCellValue('E' . $x, $ips);
            // $sheet->setCellValue('F' . $x, $row['total_sks']);
            // $sheet->setCellValue('G' . $x, $row['ipk']);
            $sheet->setCellValue('F' . $x, $sks_total);
            $sheet->setCellValue('G' . $x, $ipk);
            $sheet->setCellValue('H' . $x, $row['status_akm']);
            $sheet->setCellValue('I' . $x, $kode_prodi);
            $sheet->setCellValue('J' . $x, $row['jumlah_bayar']);
            $sheet->setCellValue('K' . $x, $row['jenis_pembiayaan']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'AKM-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function keluar()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $keluar = $this->M_Data->keluar($kode_prodi, $semester);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'NIM');
        $sheet->setCellValue('B1', 'Nama Mahasiswa');
        $sheet->setCellValue('C1', 'Jenis Keluar');
        $sheet->setCellValue('D1', 'Tanggal Keluar');
        $sheet->setCellValue('E1', 'Semester Keluar');
        $sheet->setCellValue('F1', 'SK Yudisium');
        $sheet->setCellValue('G1', 'Tanggal Yudisium');
        $sheet->setCellValue('H1', 'IPK');
        $sheet->setCellValue('I1', 'No Seri Ijazah');
        $sheet->setCellValue('J1', 'Keterangan');
        $sheet->setCellValue('K1', 'Kode Prodi');

        $x = 2;
        foreach ($keluar as $row) {
            $sheet->setCellValue('A' . $x, $row['nim']);
            $sheet->setCellValue('B' . $x, $row['nama_mhs']);
            $sheet->setCellValue('C' . $x, $row['jenis_keluar']);
            $sheet->setCellValue('D' . $x, $row['tgl_keluar']);
            $sheet->setCellValue('E' . $x, $row['semester_keluar']);
            $sheet->setCellValue('F' . $x, $row['sk_yudisium']);
            $sheet->setCellValue('G' . $x, $row['tgl_sk_yudisium']);
            $sheet->setCellValue('H' . $x, $row['ipk']);
            $sheet->setCellValue('I' . $x, $row['no_ijazah']);
            $sheet->setCellValue('J' . $x, $row['keterangan']);
            $sheet->setCellValue('K' . $x, $row['kode_prodi']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Keluar-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function aktivitas()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $aktivitas = $this->M_Data->aktivitas($kode_prodi, $semester)->result_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'Jenis Aktivitas');
        $sheet->setCellValue('C1', 'Judul');
        $sheet->setCellValue('D1', 'Lokasi');
        $sheet->setCellValue('E1', 'No SK Tugas');
        $sheet->setCellValue('F1', 'Tanggal SK Tugas');
        $sheet->setCellValue('G1', 'Jenis Anggota');
        $sheet->setCellValue('H1', 'ID Aktivitas');
        $sheet->setCellValue('I1', 'Kode Prodi');
        $sheet->setCellValue('J1', 'MBKM');
        $sheet->setCellValue('K1', 'Tanggal Mulai');
        $sheet->setCellValue('L1', 'Tanggal Selesai');

        $x = 2;
        foreach ($aktivitas as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['jenis']);
            $sheet->setCellValue('C' . $x, $row['judul']);
            $sheet->setCellValue('D' . $x, $row['lokasi']);
            $sheet->setCellValue('E' . $x, $row['no_sk']);
            $sheet->setCellValue('F' . $x, $row['tgl_sk']);
            $sheet->setCellValue('G' . $x, $row['jenis_anggota']);
            $sheet->setCellValue('H' . $x, $row['id_aktivitas']);
            $sheet->setCellValue('I' . $x, $row['kode_prodi']);
            $sheet->setCellValue('J' . $x, $row['mbkm']);
            $sheet->setCellValue('K' . $x, $row['mulai']);
            $sheet->setCellValue('L' . $x, $row['akhir']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Aktivitas-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function aktivitas_peserta()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $aktivitas_peserta = $this->M_Data->aktivitas_peserta($kode_prodi, $semester)->result_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'ID Aktivitas');
        $sheet->setCellValue('C1', 'NIM');
        $sheet->setCellValue('D1', 'Nama Mahasiswa');
        $sheet->setCellValue('E1', 'Jenis Peran');
        $sheet->setCellValue('F1', 'Kode Prodi Aktivitas');
        $sheet->setCellValue('G1', 'Kode Prodi Mahasiswa');

        $x = 2;
        foreach ($aktivitas_peserta as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['aktivitas_id']);
            $sheet->setCellValue('C' . $x, $row['nim']);
            $sheet->setCellValue('D' . $x, $row['nama_mhs']);
            $sheet->setCellValue('E' . $x, $row['jenis_peran']);
            $sheet->setCellValue('F' . $x, $row['kode_prodi_aktivitas']);
            $sheet->setCellValue('G' . $x, $row['kode_prodi_mhs']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Aktivitas_Peserta-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function aktivitas_dosen()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $aktivitas_dosen = $this->M_Data->aktivitas_dosen($kode_prodi, $semester)->result_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'ID Aktivitas');
        $sheet->setCellValue('C1', 'NIDN Dosen');
        $sheet->setCellValue('D1', 'Nama Dosen');
        $sheet->setCellValue('E1', 'Jenis Peran');
        $sheet->setCellValue('F1', 'Urutan Bimbing/Uji');
        $sheet->setCellValue('G1', 'Kategori Kegiatan');
        $sheet->setCellValue('H1', 'Kode Prodi');

        $x = 2;
        foreach ($aktivitas_dosen as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['aktivitas_id']);
            $sheet->setCellValue('C' . $x, $row['nidn']);
            $sheet->setCellValue('D' . $x, $row['nama_dosen']);
            $sheet->setCellValue('E' . $x, $row['jenis_peran']);
            $sheet->setCellValue('F' . $x, $row['urutan']);
            $sheet->setCellValue('G' . $x, $row['kategori_kegiatan']);
            $sheet->setCellValue('H' . $x, $row['kode_prodi']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Aktivitas_Dosen-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function nilai_transfer()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $nilai_transfer = $this->M_Data->nilai_transfer($kode_prodi, $semester)->result_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'NIM');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'Kode MK Asal');
        $sheet->setCellValue('D1', 'Nama MK Asal');
        $sheet->setCellValue('E1', 'SKS Asal');
        $sheet->setCellValue('F1', 'Nilai Huruf Asal');
        $sheet->setCellValue('G1', 'Kode MK diakui');
        $sheet->setCellValue('H1', 'Nama MK diakui');
        $sheet->setCellValue('I1', 'Nilai Huruf diakui');
        $sheet->setCellValue('J1', 'Nilai Angka diakui');
        $sheet->setCellValue('K1', 'Kode Prodi');
        $sheet->setCellValue('L1', 'Semester');
        $sheet->setCellValue('M1', 'Kode Asal Perguruan Tinggi');
        $sheet->setCellValue('N1', 'ID Aktivitas');

        $x = 2;
        foreach ($nilai_transfer as $row) {
            $sheet->setCellValue('A' . $x, $row['nim']);
            $sheet->setCellValue('B' . $x, $row['nama_mahasiswa']);
            $sheet->setCellValue('C' . $x, $row['asal_kode_mk']);
            $sheet->setCellValue('D' . $x, $row['asal_nama_mk']);
            $sheet->setCellValue('E' . $x, $row['asal_sks']);
            $sheet->setCellValue('F' . $x, $row['asal_nilai_huruf']);
            $sheet->setCellValue('G' . $x, $row['kode_mk_diakui']);
            $sheet->setCellValue('H' . $x, $row['nama_mk_diakui']);
            $sheet->setCellValue('I' . $x, $row['nilai_huruf']);
            $sheet->setCellValue('J' . $x, $row['diakui_nilai_angka']);
            $sheet->setCellValue('K' . $x, $row['kode_prodi']);
            $sheet->setCellValue('L' . $x, $row['semester']);
            $sheet->setCellValue('M' . $x, $row['asal_pt']);
            $sheet->setCellValue('N' . $x, $row['aktivitas_id']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Nilai-Transfer-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    public function nilai_mbkm()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $semester = $this->input->get('semester', TRUE);
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $nilai_mbkm = $this->M_Data->nilai_mbkm($kode_prodi, $semester)->result_array();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Semester');
        $sheet->setCellValue('B1', 'ID Aktivitas');
        $sheet->setCellValue('C1', 'NIM');
        $sheet->setCellValue('D1', 'Nama Mahasiswa');
        $sheet->setCellValue('E1', 'Kode MK');
        $sheet->setCellValue('F1', 'Nama MK');
        $sheet->setCellValue('G1', 'SKS');
        $sheet->setCellValue('H1', 'Nilai huruf');
        $sheet->setCellValue('I1', 'Nilai indeks');
        $sheet->setCellValue('J1', 'Nilai angka');
        $sheet->setCellValue('K1', 'Kode Prodi');

        $x = 2;
        foreach ($nilai_mbkm as $row) {
            $sheet->setCellValue('A' . $x, $row['semester']);
            $sheet->setCellValue('B' . $x, $row['aktivitas_id']);
            $sheet->setCellValue('C' . $x, $row['nim']);
            $sheet->setCellValue('D' . $x, $row['nama_mahasiswa']);
            $sheet->setCellValue('E' . $x, $row['kode_mk_diakui']);
            $sheet->setCellValue('F' . $x, $row['nama_mk_diakui']);
            $sheet->setCellValue('G' . $x, $row['total_sks']);
            $sheet->setCellValue('H' . $x, $row['nilai_huruf']);
            $sheet->setCellValue('I' . $x, $row['nilai_indeks']);
            $sheet->setCellValue('J' . $x, $row['diakui_nilai_angka']);
            $sheet->setCellValue('K' . $x, $row['kode_prodi']);
            $x++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Nilai-MBKM-Template-' . $kode_prodi . '-' . $semester;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }
}
