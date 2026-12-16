<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_mbkm extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Mbkm');
        $this->load->model('M_Prodi');
        $this->load->model('M_Dosen');
        $this->load->model('M_Mitra');
        $this->load->model('M_Kurikulum');
        $this->load->model('M_Mk');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Akm');
        $this->load->model('M_Data');
        $this->load->model('M_Batas');
        $this->load->model('M_Pa');
        $this->load->model('M_Periode');
        $this->load->model('M_Edom');
        $this->load->model('M_Tagihan');
    }

    public function index()
    {
        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['action'] = "mhs_mbkm/form";
        $data['user'] = akses();
        cek_survey($data['user']['username']);

        if (!check_empty_data($this->session->userdata('account_id'), $data['user']['semester'], $data['user']['username'])) {
            error('Silahkan lengkapi data diri anda terlebih dahulu');
            redirect('mhs_profil/edit');
        }
        // 2023 UPDATE EDOM
        $cek_edom = $this->M_Edom->cekSisaPertanyaan($data['user']['username'])->num_rows();
        if ($cek_edom > 0) :
            error('Maaf, sebelum anda mengakses fitur pada SIAKAD.<br>Saat ini anda <b>diwajibkan</b> untuk terlebih dahulu melengkapi keseluruhan survey Evaluasi Dosen Mengajar Oleh Mahasiswa (EDOM) pada setiap jadwal matakuliah yang telah diambil pada KRS periode perkuliahan sebelumnya.<br>Terimakasih');
            redirect('mhs_khs');
        endif;

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;


        // $data['data'] = $this->M_Mbkm->get($data['user']['semester'], $data['mahasiswa']['kode_prodi'])->result_array();

        $data['semester'] = $this->M_Mahasiswa->getSemester($data['user']['username'], $data['user']['semester']);
        $data['pa'] = $this->M_Pa->getByNim($data['user']['username']);

        $data['cek_status'] = $this->db->query('select * from krs_status where nim = "' . $data['user']['username'] . '" and periode = "' . $data['user']['semester'] . '"')->row_array();

        $akm = $this->M_Akm->getAktif($data['mahasiswa']['nim'], $data['user']['semester'], $data['mahasiswa']['mulai_semester']);

        if ($data['mahasiswa']['mulai_semester'] >= $data['user']['semester'] or empty($akm)) :
            $data['batas'] = 24;
            $data['ipslalu'] = 0;
        else :

            $m_ips = $this->M_Data->ips($data['mahasiswa']['nim'], $akm[0]['semester']);

            if ($m_ips) :
                $data['ipslalu'] = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
            else :
                $data['ipslalu'] = 0;
                $data['total_mutu'] = 0;
            endif;

            $batas = $this->M_Batas->batasSks($data['ipslalu']);
            $data['batas'] = $batas['batas_sks'];
        endif;

        $data['aktivitas'] = $this->M_Mbkm->get($data['user']['semester'], null, null, $data['user']['username'])->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_mbkm/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['table'] = "Daftar kegiatan MBKM yang tersedia";
        $data['action'] = "mhs_mbkm/form";
        $data['kembali'] = "mhs_mbkm";
        $data['user'] = akses();

        $akm = $this->M_Akm->getDetail($data['user']['username'], $data['user']['semester'])->row_array();
        if ($akm['akm'] != 'M') :
            error('anda tidak terdaftar sebagai mahasiswa MBKM');
            redirect('app');
        endif;

        // CEK JADWAL
        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $now = date('Y-m-d');
        $now = date('Y-m-d', strtotime($now));
        $start = date('Y-m-d', strtotime($data['periode']['tgl_mulai_krs']));
        $end = date('Y-m-d', strtotime($data['periode']['tgl_akhir_krs'] . ' + 1 days'));
        if (($now < $start) or ($now > $end)) {
            error('Masa waktu pengisian aktivitas anda telah habis');
            redirect('mhs_mbkm');
        }

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        $data['data'] = $this->M_Mbkm->get($data['user']['semester'], $data['mahasiswa']['kode_prodi'], null, null, $data['user']['username'])->result_array();

        $this->form_validation->set_rules('nim', 'nim', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_mbkm/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $user = akses();
            $aktivitas_id = $this->input->post('aktivitas_id', true);
            if (empty($aktivitas_id)) :
                redirect('mhs_mbkm');
            endif;
            $total = count($aktivitas_id);
            $username = $data['user']['username'];
            $semester = $data['user']['semester'];

            // CEK BATAS SKS DAN IPS SEBELUMNYA
            $akm = $this->M_Akm->getAktif($data['mahasiswa']['nim'], $data['user']['semester'], $data['mahasiswa']['mulai_semester']);
            if ($data['mahasiswa']['mulai_semester'] >= $data['user']['semester'] or empty($akm)) :
                $batas = 24;
            else :
                $m_ips = $this->M_Data->ips($data['mahasiswa']['nim'], $akm[0]['semester']);
                if ($m_ips) :
                    $ipslalu = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
                else :
                    $ipslalu = 0;
                endif;

                // CEK BATAS SKS JIKA MAHASISWA TERSEBUT BUKAN MAHASISWA BARU
                $batas = $this->M_Batas->batasSks($ipslalu);
                $batas = $batas['batas_sks'];
            endif;

            // CEK TOTAL SKS YANG SUDAH ADA DI KRS PADA PERIODE BERJALAN
            $tot_sks_aktivitas = $this->db->query("SELECT IFNULL(sum(a.total_sks), 0) total_sks FROM (
                SELECT ap.*, IFNULL(amk.total_sks, 0) total_sks FROM `aktivitas_peserta` ap
                LEFT JOIN aktivitas a ON a.uniqid=ap.aktivitas_id
                LEFT JOIN (
                    SELECT am.aktivitas_id,
                    SUM(mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks
                    FROM `aktivitas_mk` am
                    INNER JOIN matakuliah mk ON mk.mk_id=am.mk_id
                    GROUP BY am.aktivitas_id
                ) amk ON amk.aktivitas_id=a.uniqid
                WHERE ap.nim = '$username' AND a.periode='$semester' 
            ) a")->row_array();

            // CEK TOTAL SKS YANG SUDAH ADA DI KRS PADA PERIODE BERJALAN
            $tot_sks_krs = $this->db->query('select sum(b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi) total_sks from krs join jadwal a on a.jadwal_id = krs.jadwal_id
            join matakuliah b on b.mk_id = a.mk_id where krs.nim = ' . $this->db->escape($data['user']['username']) . ' and a.periode = ' . $data['user']['semester'] . ' group by krs.nim, a.periode')->row_array();
            if ($tot_sks_aktivitas and $tot_sks_krs) :
                $totalsks = $tot_sks_aktivitas['total_sks'] + $tot_sks_krs['total_sks'];
            endif;

            // print_r($totalsks);
            // die();


            for ($i = 0; $i < $total; $i++) {
                $mbkm = $this->M_Mbkm->getById($aktivitas_id[$i])->row_array();
                $ap = $this->db->query("SELECT COUNT(ap.id) total FROM aktivitas_peserta ap
                WHERE ap.aktivitas_id='$aktivitas_id[$i]' AND (ap.status='setuju' OR ap.status='ajukan')")->row_array();
                $terisi = $ap['total'];

                if ($terisi >= $mbkm['kapasitas']) :
                    error('Kuota telah penuh');
                    redirect('mhs_mbkm/form');
                endif;

                // MENJUMLAHKAN TOTAL SKS
                $totalsks = $totalsks + $mbkm['total_sks'];

                // CEK APAKAH TOTAL SKS YANG DIAJUKAN MELEBIHI DARI BATAS SKS YANG BISA DIAMBIL
                if ($totalsks > $batas) :
                    error('Aktivitas yang anda ajukan melebih dari batas SKS yang ditetapkan. Mohon perbaiki kembali ajuan Aktivitas anda');
                    redirect('mhs_mbkm/form');
                endif;

                $data_mbkm = [
                    'uniqid' => uniqid(),
                    'aktivitas_id' => $aktivitas_id[$i],
                    'nim' => $data['user']['username'],
                    'jenis_peran' => 3,
                    'status' => ''
                ];

                $data_temp = [
                    'aktivitas_id' => $aktivitas_id[$i],
                    'nim' => $data['user']['username'],
                    'dpl' => '',
                    'status' => ''
                ];

                $this->db->insert('aktivitas_peserta', $data_mbkm);
                $this->db->insert('aktivitas_ptemp', $data_temp);
            }
            success('Data anda sukses disimpan');
            redirect('mhs_mbkm');

        endif;
    }

    public function detail()
    {
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['judul'] = "Detail kegiatan MBKM";

        $data['user'] = akses();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;
        $data['list_matakuliah'] = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);

        $this->load->view('admin/templates/header', $data);
        // $this->load->view('admin/templates/sidebar', $data);
        // $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_mbkm/detail', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus()
    {
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();

        $this->db->where('aktivitas_id', $aktivitas_id);
        $this->db->where('nim', $data['user']['username']);
        $this->db->delete('aktivitas_peserta');
        success('Data anda berhasil dihapus');
        redirect('mhs_mbkm');
    }

    public function ajukan()
    {
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $now = date('Y-m-d');
        $now = date('Y-m-d', strtotime($now));

        $start = date('Y-m-d', strtotime($data['periode']['tgl_mulai_krs']));
        $end = date('Y-m-d', strtotime($data['periode']['tgl_akhir_krs'] . ' + 1 days'));

        if (($now < $start) or ($now > $end)) {
            error('Masa waktu pengisian aktivitas anda telah habis');
            redirect('mhs_mbkm');
        }

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;

        $mbkm = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        // $apt = $this->db->query("SELECT COUNT(apt.id) total FROM aktivitas_ptemp apt
        // WHERE apt.aktivitas_id='$aktivitas_id' AND (apt.status='setuju')")->row_array();
        $ap = $this->db->query("SELECT COUNT(ap.id) total FROM aktivitas_peserta ap
        WHERE ap.aktivitas_id='$aktivitas_id' AND (ap.status='setuju' OR ap.status='ajukan')")->row_array();
        $terisi = $ap['total'];
        if ($terisi >= $mbkm['kapasitas']) :
            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->where('nim', $data['user']['username']);
            $this->db->delete('aktivitas_peserta');

            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->where('nim', $data['user']['username']);
            $this->db->delete('aktivitas_ptemp');
            error('Kuota telah penuh, silahkan pilih kegiatan yang lain');
            redirect('mhs_mbkm');
        endif;

        $this->db->set('status', 'ajukan');
        $this->db->where('aktivitas_id', $aktivitas_id);
        $this->db->where('nim', $data['user']['username']);
        $this->db->update('aktivitas_peserta');

        $data_temp = [
            'aktivitas_id' => $aktivitas_id,
            'nim' => $data['user']['username'],
            'dpl' => '',
            'status' => 'ajukan'
        ];
        $this->db->insert('aktivitas_ptemp', $data_temp);

        successbutton('Kegiatan MBKM anda telah berhasil diajukan,<br>silahkan hubungi dosen pembimbing lapangan agar segera mengecek pengajuan kegiatan MBKM anda');
        redirect('mhs_mbkm');
    }
}
