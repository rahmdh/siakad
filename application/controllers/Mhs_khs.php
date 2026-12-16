<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_khs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Khs');
        $this->load->model('M_Krs');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Data');
        $this->load->model('M_Edom');
        $this->load->model('M_Jadwal');
    }

    public function index()
    {
        $data['title'] = "Kartu Hasil Studi";
        $data['table'] = "Kartu Hasil Studi";
        $data['action'] = "krs/form";

        $data['user'] = akses();
        if (!check_empty_data($this->session->userdata('account_id'), $data['user']['semester'], $data['user']['username'])) {
            error('Silahkan lengkapi data diri anda terlebih dahulu');
            redirect('mhs_profil/edit');
        }

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($data['user']['username']);
        $data['khssemester'] = $this->M_Khs->getsemester($data['user']['username']);
        $data['edom'] = $this->M_Edom->get('num_rows');
        cek_survey($data['user']['username']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_khs/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function cetak($nim, $semester)
    {
        $data['user'] = akses();

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($nim);
        $data['khs'] = $this->M_Khs->get($nim, $semester);
        $data['periode'] = $this->db->query('select * from periode where semester =' . $semester)->row_array();
        $data['semester_ke'] = $this->M_Mahasiswa->getSemester($nim, $semester);

        // $data['total_sks'] = $this->M_Krs->total_sks($nim, $semester);
        // $total_sks_keseluruhan = $this->M_Krs->total_sks_keseluruhan($nim, $semester);
        // $data['totalMutu'] = $this->M_Khs->getTotalMutu($nim, $semester);
        // $totalMutuKeseluruhan = $this->M_Khs->getTotalMutuKeseluruhan($nim, $semester);

        // $data['ips'] = ROUND($data['totalMutu']['total_mutu'] / $data['total_sks']['total_sks'], 2);
        // $data['ipk'] = ROUND($totalMutuKeseluruhan['total_mutu'] / $total_sks_keseluruhan['total_sks'], 2);

        $m_ips = $this->M_Data->ips($nim, $semester);
        $m_ipk = $this->M_Data->ipk($nim, $semester);
        $data['total_sks'] = $m_ips['total_sks'];
        $data['totalMutu'] = $m_ips['total_mutu'];

        if (empty($m_ips)) :
            $data['ips'] = 0;
            $sks_semester = 0;
        else :
            $data['ips'] = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
            $sks_semester = $m_ips['total_sks'];
        endif;

        if (empty($m_ipk)) :
            $data['ipk'] = 0;
            $sks_total = 0;
        else :
            $data['ipk'] = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
            $sks_total = $m_ipk['total_sks'];
        endif;


        $this->load->view('admin/module/mhs_khs/cetak', $data);
    }

    public function transkip($nim)
    {
        $data['user'] = akses();

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($nim);
        $data['khssemester'] = $this->M_Khs->getsemester($nim);

        $this->load->view('admin/module/mhs_khs/transkip', $data);
    }


    public function edom()
    {
        $edom_id = $this->input->get('edom', TRUE);
        $jadwal_id = $this->input->get('jadwal', TRUE);
        $krs_id = $this->input->get('krs', TRUE);

        $data['title'] = "Kartu Hasil Studi";
        $data['table'] = "List Pertanyaan Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['form'] = "Form Pertanyaan Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['action'] = "mhs_khs/edom?edom=" . $edom_id . "&jadwal=" . $jadwal_id . "&krs=" . $krs_id;

        $data['user'] = akses();
        $data['edom_id'] = $edom_id;
        $data['data'] = $this->M_Edom->getById($edom_id, $data['user']['username'], $jadwal_id, $krs_id, 'on');
        $data['data_belum'] = $this->M_Edom->getByIdBelum($edom_id, $data['user']['username'], $jadwal_id, $krs_id)->num_rows();
        $data['jadwal'] = $this->M_Jadwal->getById($jadwal_id);

        $this->form_validation->set_rules('tes', 'tes', 'required');
        // $this->form_validation->set_rules('jawaban', 'jawaban', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_khs/edom', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $edom_id = $this->input->get('edom', TRUE);
            $jadwal_id = $this->input->get('jadwal', TRUE);
            $krs_id = $this->input->get('krs', TRUE);
            $data['user'] = akses();
            $edom_tanya_id = $this->input->post('edom_tanya_id');
            $jawaban = $this->input->post('jawaban');

            for ($i = 0; $i < count($edom_tanya_id); $i++) {

                $cek = $this->db->query('select * from edom_jawab c where c.edom_id = "' . $edom_id . '" and c.nim = "' . $data['user']['username'] . '" and jadwal_id = "' . $jadwal_id . '" and krs_id = "' . $krs_id . '" and edom_tanya_id = "' . $edom_tanya_id[$i] . '"')->num_rows();

                // if ($cek < 1 and isset($jawaban[$i])) :
                if ($cek < 1) :
                    $dataedom = [
                        'uniqid' => uniqid(),
                        'edom_id' => $edom_id,
                        'nim' => $data['user']['username'],
                        'jadwal_id' => $jadwal_id,
                        'krs_id' => $krs_id,
                        'edom_tanya_id' => $edom_tanya_id[$i],
                        'jawaban' => $jawaban[$i],
                    ];

                    $this->db->insert('edom_jawab', $dataedom);
                endif;
            }

            success('Data anda sukses disimpan');
            redirect('mhs_khs');
        endif;
    }
}
