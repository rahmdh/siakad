<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_skripsi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Aktivitas');
        $this->load->model('M_Periode');
        $this->load->model('M_Krs');
        $this->load->model('M_Mahasiswa');
    }

    public function index()
    {
        $data['title'] = "Skripsi";
        $data['subtitle'] = "Detail Skripsi";
        $data['table'] = "Detail skripsi  / tugas akhir mahasiswa";
        $data['action'] = "mhs_skripsi/form";
        $data['action_edit'] = "mhs_skripsi/edit/";
        $data['aksi_detail'] = "#";
        $data['aksi_jadwal'] = '#';
        $data['user'] = akses();

        $nim =  $data['user']['username'];
        $periode =  $data['user']['semester'];
        $data['periode'] = $this->M_Periode->get();
        $data['data'] = $this->M_Aktivitas->get('22', $nim, null, null, $periode)->row_array();

        if (isset($data['data']) and $data['data']['status_log'] == 'ok') :
            $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
            $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();
        endif;

        if (isset($data['data']) and $data['data']['status_log'] == 'finalisasi') :
            $data['subtitle'] = "Jadwal Ujian";

            $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
            $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();
            $data['jadwal'] = $this->M_Aktivitas->get_jadwal($data['data']['aktivitas_id'])->row_array();
            $data['ketua'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
            $data['sekretaris'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
            $data['penguji1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '1', '110501')->row_array();
            $data['penguji2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '2', '110502')->row_array();
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        if (isset($data['data']) and $data['data']['status_log'] == 'finalisasi') :
            $this->load->view('admin/module/skripsi/ujian', $data);
        else :
            $this->load->view('admin/module/skripsi/detail', $data);
        endif;
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Skripsi";
        $data['table'] = "Form ajuan skripsi  / tugas akhir mahasiswa";
        $data['action'] = "mhs_skripsi/form";
        $data['kembali'] = base_url("mhs_skripsi");
        $data['user'] = akses();
        $krs = $this->M_Krs->get($data['user']['username'], $data['user']['semester'], 'S');
        if (empty($krs)) :
            error('Maaf anda wajib mengambil matakuliah SKRIPSI pada KRS di semester ini untuk bisa melakukan pengajuan judul SKRIPSI, Hubungi bagian akademik untuk informasi lebih lanjut');
            redirect('mhs_skripsi');
        endif;

        $nim =  $data['user']['username'];
        $data['periode'] = $this->M_Periode->get();
        $data['data'] = $this->M_Aktivitas->get('22', $nim, null, null, $data['user']['semester'])->row_array();

        if ($data['data']) :
            error('anda sudah melakukan pengajuan sebelumnya');
            redirect('mhs_skripsi');
        endif;

        $this->form_validation->set_rules('judul', 'judul', 'required',);
        $this->form_validation->set_rules('tgl_pengajuan', 'tgl_pengajuan', 'required');
        $this->form_validation->set_rules('start', 'start', 'required');
        // $this->form_validation->set_rules('periode', 'periode', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_skripsi/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $user = akses();
            $nim =  $user['username'];
            $mhs_id =  $user['account_id'];
            $mhs = $this->M_Mahasiswa->getById($mhs_id, $nim);
            $data = [
                'uniqid' => uniqid(),
                'periode' => $user['semester'],
                'jenis' => 22,
                'judul' => htmlspecialchars($this->input->post('judul', true)),
                'jenis_anggota' => 0,
                'kode_prodi' => $mhs['kode_prodi'],
                'mbkm' => 0,
                'start' => htmlspecialchars($this->input->post('start', true)),
                'tgl_pengajuan' => $this->input->post('tgl_pengajuan', true),
                'account_created' => $this->session->userdata('account_id')
            ];

            $data_peserta = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['uniqid'],
                'nim' => $this->session->userdata('username'),
                'jenis_peran' => 3,
            ];

            $data_log = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['uniqid'],
                'account_id' => $this->session->userdata('account_id'),
                'status' => 'ajukan',
                'periode' => $user['semester'],
            ];

            $this->db->insert('aktivitas', $data);
            $this->db->insert('aktivitas_peserta', $data_peserta);
            $this->db->insert('aktivitas_log', $data_log);

            success('Data anda berhasil disimpan');
            redirect('mhs_skripsi');
        endif;
    }

    public function edit()
    {
        $data['title'] = "Skripsi";
        $data['table'] = "Form ajuan skripsi  / tugas akhir mahasiswa";
        $data['action'] = "mhs_skripsi/edit";
        $data['kembali'] = base_url("mhs_skripsi");
        $data['user'] = akses();
        $nim =  $data['user']['username'];
        $periode =  $data['user']['semester'];
        $data['data'] = $this->M_Aktivitas->get('22', $nim, null, null, $periode)->row_array();

        if ($data['data']['status_log'] != 'tolak' and $data['data']['status_log'] != 'batal') :
            error('anda dilarang mengakses halaman ini');
            redirect('mhs_skripsi');
        endif;

        $this->form_validation->set_rules('judul', 'judul', 'required',);
        $this->form_validation->set_rules('tgl_pengajuan', 'tgl_pengajuan', 'required');
        $this->form_validation->set_rules('start', 'start', 'required');
        $this->form_validation->set_rules('periode', 'periode', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_skripsi/form', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $data['user'] = akses();
            $nim =  $data['user']['username'];
            $periode =  $data['user']['semester'];
            $data['data'] = $this->M_Aktivitas->get('22', $nim, null, null, $periode)->row_array();

            $judul = htmlspecialchars($this->input->post('judul', true));
            $start = htmlspecialchars($this->input->post('start', true));
            $tgl_pengajuan = htmlspecialchars($this->input->post('tgl_pengajuan', true));

            $this->db->set('judul', $judul);
            // $this->db->set('periode', $periode);
            $this->db->set('start', $start);
            $this->db->set('tgl_pengajuan', $tgl_pengajuan);
            $this->db->where('uniqid', $data['data']['aktivitas_id']);
            $this->db->update('aktivitas');

            $data_log = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'account_id' => $this->session->userdata('account_id'),
                'keterangan' => 'alasan penolakan sebelumya -> ' . $data['data']['keterangan'],
                'status' => 'ajukan',
                'periode' => $periode,
            ];
            $this->db->insert('aktivitas_log', $data_log);

            success('Data anda berhasil diperbaharui');
            redirect("mhs_skripsi");
        }
    }

    public function hapus()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aksi = $this->input->get('aksi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;


        $data['user'] = akses();
        if ($data['user']['role'] != 'superadmin' and $data['user']['role'] != 'akademik' and $data['user']['role'] != 'prodi' and $data['user']['role'] != 'fakultas') :
            $nim =  $data['user']['username'];
            $data['data'] = $this->M_Aktivitas->get('22', $nim, null, $aktivitas_id)->row_array();
        else :
            $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id)->row_array();
        endif;

        if ($data['data']['status_log'] == 'ok' or empty($data['data'])) :
            error('anda tidak bisa mengakses halaman ini');
            redirect('mhs_skripsi');
        endif;

        if ($aksi == 'hapus') :
            $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
            $this->db->delete('aktivitas_dosen');

            $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
            $this->db->delete('aktivitas_peserta');

            $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
            $this->db->delete('aktivitas_log');

            $this->db->where('uniqid', $data['data']['aktivitas_id']);
            $this->db->delete('aktivitas');

            success('Pengajuan anda berhasil dibatalkan');

            if ($data['user']['role'] == 'mahasiswa') :
                redirect('mhs_skripsi');
            else :
                redirect('skripsi');
            endif;
        else :
            $data = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'keterangan' => 'Perbaiki jadwal ujian',
                'account_id' => $this->session->userdata('account_id'),
                'status' => 'ok',
                'periode' => $data['user']['semester'],
            ];

            $this->db->insert('aktivitas_log', $data);
            success('Silahkan perbaiki jadwal ujian');
            redirect("skripsi/jadwal_ujian?kode_prodi=$kode_prodi&periode=$periode&id=$aktivitas_id");
        endif;
    }
}
