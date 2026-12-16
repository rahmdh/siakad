<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Skripsi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Aktivitas');
        $this->load->model('M_Prodi');
        $this->load->model('M_Periode');
        $this->load->model('M_Dosen');
    }

    function get_produk_json()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
            echo $this->M_Aktivitas->getdatatable(22, null, $kode_prodi, $periode, $status_log, null);
        elseif ($data['user']['role'] == 'fakultas') :
            $kode_fakultas = $data['user']['fakultas'];
            echo $this->M_Aktivitas->getdatatable(22, null, null, $periode, $status_log, $kode_fakultas);
        else :
            echo $this->M_Aktivitas->getdatatable(22, null, null, $periode, $status_log, null);
        endif;
        header('Content-Type: application/json');
    }

    public function pembimbing()
    {
        $data['title'] = "Daftar Bimbingan Skripsi";
        $data['table'] = $data['title'];
        $data['user'] = akses();
        $data['data'] = $this->M_Aktivitas->get('22', null, 'pembimbing', null, $data['user']['semester'], $data['user']['username'], null)->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/skripsi/dosen/pembimbing', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function jadwal_uji()
    {
        $data['title'] = "Jadwal Sidang Skripsi";
        $data['table'] = "Daftar jadwal sidang skripsi";
        $data['user'] = akses();
        $data['data'] = $this->M_Aktivitas->get('22', null, 'penguji', null, $data['user']['semester'], $data['user']['username'], $data['user']['username'])->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/skripsi/dosen/penguji', $data);
        $this->load->view('admin/templates/footer', $data);
    }


    public function index()
    {
        $data['user'] = akses();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        if (empty($periode)) :
            $periode = 'all';
        endif;
        $status_log = $this->input->get('status_log', TRUE);
        if (empty($status_log)) :
            $status_log = 'ajukan';
        endif;

        if (empty($kode_prodi)) :
            $kode_prodi = 'all';
        endif;

        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['status_log'] = $status_log;

        $data['title'] = "Skripsi";
        $data['table'] = "Daftar ajuan skripsi";
        $data['action'] = "skripsi/index?";
        $data['action_form'] = "mahasiswa/form?kode_prodi=" . $kode_prodi . "&periode=" . $periode . "&status_log=" . $status_log;
        $data['action_import'] = "mahasiswa/import";

        $data['periode_list'] = $this->M_Aktivitas->getPeriode('22')->result_array();

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        if ($this->session->userdata('role') == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
            if (empty($periode)) :
                $periode = 'all';
            endif;
        endif;

        if (isset($kode_prodi) and isset($periode) and isset($status_log)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
                if ($this->session->userdata('role') == 'fakultas') :
                    if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                        error('anda tidak berhas mengakses modul ini');
                        redirect('pa');
                    endif;
                endif;
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['periode'] = $periode;
            $data['status_log'] = $status_log;
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/skripsi/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;
        $data['status_log'] = $status_log;

        $data['title'] = "Skripsi";
        $data['subtitle'] = "Detail Skripsi";
        $data['table'] = "Detail skripsi  / tugas akhir mahasiswa";
        $data['action'] = "skripsi/form";
        $data['aksi_detail'] = "#";
        $data['aksi_jadwal'] = '#';
        $data['aksi_dosbing'] = "skripsi/dosbing?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id";
        $data['kembali'] = base_url("skripsi/index?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log");

        $data['dosen'] = $this->M_Dosen->get('on');
        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();

        if ($data['data']['status_log'] == 'finalisasi') :
            redirect("skripsi/jadwal_ujian?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=" . $data['data']['aktivitas_id']);
        endif;

        if ($data['data']['status_log'] == 'ok') :
            $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
            $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();
            if (isset($data['dosbing1']) or isset($data['dosbing2'])) :
                $data['aksi_jadwal'] = base_url("skripsi/jadwal_ujian?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
            endif;
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/skripsi/detail', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function jadwal_ujian()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;
        $data['status_log'] = $status_log;

        $data['title'] = "Skripsi";
        $data['subtitle'] = "Jadwal Ujian";
        $data['table'] = "Jadwal Sidang Skripsi Mahasiswa";
        // $data['action'] = "skripsi/form";
        $data['aksi_detail'] = base_url("skripsi/detail?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
        $data['aksi_jadwal'] = "#";
        $data['aksi_penguji'] = "skripsi/penguji?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id";
        $data['kembali'] = base_url("skripsi/index?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log");

        $data['dosen'] = $this->M_Dosen->get('on');
        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();

        $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
        $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();

        $data['jadwal'] = $this->M_Aktivitas->get_jadwal($data['data']['aktivitas_id'])->row_array();
        $data['ketua'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
        $data['sekretaris'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '4', '0', '0')->row_array();
        $data['penguji1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '1', '110501')->row_array();
        $data['penguji2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '2', '110502')->row_array();

        if (empty($data['dosbing1'])) :
            error('anda tidak berhak mengakses halaman ini');
            redirect('app');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/skripsi/ujian', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function konfirmasi()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aksi = $this->input->get('aksi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;
        $data['status_log'] = $status_log;

        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();

        if ($aksi == 'konfirmasi') :
            $data = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $aktivitas_id,
                'account_id' => $this->session->userdata('account_id'),
                'status' => 'ok',
                'periode' => $data['user']['semester'],
            ];

            $this->db->insert('aktivitas_log', $data);
        elseif ($aksi == 'tolak') :
            $data = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $aktivitas_id,
                'account_id' => $this->session->userdata('account_id'),
                'keterangan' => $this->input->post('keterangan', true),
                'status' => 'tolak',
                'periode' => $data['user']['semester'],
            ];

            $this->db->insert('aktivitas_log', $data);
        elseif ($aksi == 'batal') :
            $data = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $aktivitas_id,
                'account_id' => $this->session->userdata('account_id'),
                'keterangan' => $this->input->post('keterangan', true),
                'status' => 'batal',
                'periode' => $data['user']['semester'],
            ];
            $this->db->insert('aktivitas_log', $data);

            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->delete('aktivitas_dosen');

            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->delete('jadwal_skripsi');
        else :

        endif;
        success('data berhasil diperbaharui');
        redirect("skripsi/detail?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
    }

    public function dosbing()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aksi = $this->input->get('aksi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;
        $data['status_log'] = $status_log;

        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();
        $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
        $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();
        $dosbing1 = $this->input->post('dosbing1', true);
        $dosbing2 = $this->input->post('dosbing2', true);

        if (empty($data['dosbing1'])) :
            $data_dosen = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'nidn' => $dosbing1,
                'jenis_peran' => 1,
                'urutan' => 1,
                'kategori_kegiatan' => '110403',
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('aktivitas_dosen', $data_dosen);
        else :
            $this->db->set('nidn', $dosbing1);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['dosbing1']['uniqid']);
            $this->db->update('aktivitas_dosen');
        endif;

        if (!empty($dosbing2)) :
            if (empty($data['dosbing2'])) :
                $data_dosen2 = [
                    'uniqid' => uniqid(),
                    'aktivitas_id' => $data['data']['aktivitas_id'],
                    'nidn' => $dosbing2,
                    'jenis_peran' => 1,
                    'urutan' => 2,
                    'kategori_kegiatan' => '110407',
                    'account_created' => $this->session->userdata('account_id')
                ];

                $this->db->insert('aktivitas_dosen', $data_dosen2);
            else :
                $this->db->set('nidn', $dosbing2);
                $this->db->set('account_modified', $this->session->userdata('account_id'));
                $this->db->where('uniqid', $data['dosbing2']['uniqid']);
                $this->db->update('aktivitas_dosen');
            endif;
        endif;

        if (!empty($data['dosbing2']) and empty($dosbing2)) :
            $this->db->where('uniqid', $data['dosbing2']['uniqid']);
            $this->db->delete('aktivitas_dosen');
        endif;

        success('data berhasil disimpan');
        redirect("skripsi/detail?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
    }

    public function penguji()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;
        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();

        $data['jadwal'] = $this->M_Aktivitas->get_jadwal($data['data']['aktivitas_id'])->row_array();

        $data['ketua'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
        $data['sekretaris'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '4', '0', '0')->row_array();
        $data['penguji1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '1', '110501')->row_array();
        $data['penguji2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '2', '110502')->row_array();

        $ketua = $this->input->post('ketua', true);
        $sekretaris = $this->input->post('sekretaris', true);
        $penguji1 = $this->input->post('penguji1', true);
        $penguji2 = $this->input->post('penguji2', true);

        $tanggal = $this->input->post('tanggal', true);
        $start = $this->input->post('start', true);
        $end = $this->input->post('end', true);

        if (empty($data['jadwal'])) :
            $data_jadwal = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'tanggal' => $tanggal,
                'start' => $start,
                'end' => $end,
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('jadwal_skripsi', $data_jadwal);
        else :
            $this->db->set('tanggal', $tanggal);
            $this->db->set('start', $start);
            $this->db->set('end', $end);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['jadwal']['uniqid']);
            $this->db->update('jadwal_skripsi');
        endif;

        if (empty($data['ketua'])) :
            $data_ketua = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'nidn' => $ketua,
                'jenis_peran' => 3,
                'urutan' => 0,
                'kategori_kegiatan' => 0,
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('aktivitas_dosen', $data_ketua);
        else :
            $this->db->set('nidn', $ketua);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['ketua']['uniqid']);
            $this->db->update('aktivitas_dosen');
        endif;

        if (empty($data['sekretaris'])) :
            $data_sekretaris = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'nidn' => $sekretaris,
                'jenis_peran' => 4,
                'urutan' => 0,
                'kategori_kegiatan' => 0,
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('aktivitas_dosen', $data_sekretaris);
        else :
            $this->db->set('nidn', $sekretaris);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['sekretaris']['uniqid']);
            $this->db->update('aktivitas_dosen');
        endif;

        if (empty($data['penguji1'])) :
            $data_penguji1 = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'nidn' => $penguji1,
                'jenis_peran' => 2,
                'urutan' => 1,
                'kategori_kegiatan' => '110501',
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('aktivitas_dosen', $data_penguji1);
        else :
            $this->db->set('nidn', $penguji1);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['penguji1']['uniqid']);
            $this->db->update('aktivitas_dosen');
        endif;

        if (empty($data['penguji2'])) :
            $data_penguji2 = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $data['data']['aktivitas_id'],
                'nidn' => $penguji2,
                'jenis_peran' => 2,
                'urutan' => 2,
                'kategori_kegiatan' => '110502',
                'account_created' => $this->session->userdata('account_id')
            ];

            $this->db->insert('aktivitas_dosen', $data_penguji2);
        else :
            $this->db->set('nidn', $penguji2);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $data['penguji2']['uniqid']);
            $this->db->update('aktivitas_dosen');
        endif;

        success('data berhasil disimpan');
        redirect("skripsi/jadwal_ujian?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
    }

    public function finalisasi()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $status_log = $this->input->get('status_log', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['kode_prodi'] = $kode_prodi;
        $data['periode'] = $periode;
        $data['aktivitas_id'] = $aktivitas_id;

        $data['data'] = $this->M_Aktivitas->get('22', null, null, $aktivitas_id, null)->row_array();
        $data['dosbing1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '1', '110403')->row_array();
        $data['dosbing2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '1', '2', '110407')->row_array();
        $data['jadwal'] = $this->M_Aktivitas->get_jadwal($data['data']['aktivitas_id'])->row_array();
        $data['ketua'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
        $data['sekretaris'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '3', '0', '0')->row_array();
        $data['penguji1'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '1', '110501')->row_array();
        $data['penguji2'] = $this->M_Aktivitas->get_dosen($data['data']['aktivitas_id'], '2', '2', '110502')->row_array();

        if (empty($data['data']) or empty($data['dosbing1']) or empty($data['jadwal']) or empty($data['ketua']) or empty($data['sekretaris']) or empty($data['penguji1']) or empty($data['penguji2']) or ($data['data']['status_log'] != 'ok')) :
            error('anda tidak berhak mengakses halaman ini');
            redirect('app');
        endif;

        $data = [
            'uniqid' => uniqid(),
            'aktivitas_id' => $data['data']['aktivitas_id'],
            'account_id' => $this->session->userdata('account_id'),
            'status' => 'finalisasi',
            'periode' => $data['user']['semester'],
        ];

        $this->db->insert('aktivitas_log', $data);

        success('data berhasil difinalisasi');
        redirect("skripsi/jadwal_ujian?kode_prodi=$kode_prodi&periode=$periode&status_log=$status_log&id=$aktivitas_id");
    }

    //     public function form()
    //     {
    //         $data['title'] = "Skripsi";
    //         $data['table'] = "Form ajuan skripsi  / tugas akhir mahasiswa";
    //         $data['action'] = "skripsi/form";
    //         $data['kembali'] = base_url("skripsi");
    //         $data['user'] = akses();

    //         $nim =  $data['user']['username'];
    //         $data['periode'] = $this->M_Periode->get();
    //         $data['data'] = $this->M_Aktivitas->get('22', $nim, null, null, $data['user']['semester'])->row_array();

    //         if ($data['data']) :
    //             error('anda sudah melakukan pengajuan sebelumnya');
    //             redirect('skripsi');
    //         endif;

    //         $this->form_validation->set_rules('judul', 'judul', 'required',);
    //         $this->form_validation->set_rules('tgl_pengajuan', 'tgl_pengajuan', 'required');
    //         $this->form_validation->set_rules('start', 'start', 'required');
    //         // $this->form_validation->set_rules('periode', 'periode', 'required');

    //         if ($this->form_validation->run() == false) :
    //             $this->load->view('admin/templates/header', $data);
    //             $this->load->view('admin/templates/sidebar', $data);
    //             $this->load->view('admin/templates/navbar', $data);
    //             $this->load->view('admin/module/skripsi/form', $data);
    //             $this->load->view('admin/templates/footer', $data);
    //         else :
    //             $user = akses();
    //             $data = [
    //                 'uniqid' => uniqid(),
    //                 'periode' => $user['semester'],
    //                 'jenis' => 22,
    //                 'judul' => htmlspecialchars($this->input->post('judul', true)),
    //                 'jenis_anggota' => 0,
    //                 'mbkm' => 0,
    //                 'start' => htmlspecialchars($this->input->post('start', true)),
    //                 'tgl_pengajuan' => $this->input->post('tgl_pengajuan', true),
    //                 'account_created' => $this->session->userdata('account_id')
    //             ];

    //             $data_peserta = [
    //                 'uniqid' => uniqid(),
    //                 'aktivitas_id' => $data['uniqid'],
    //                 'nim' => $this->session->userdata('username'),
    //                 'jenis_peran' => 3,
    //             ];

    //             $this->db->insert('aktivitas', $data);
    //             $this->db->insert('aktivitas_peserta', $data_peserta);

    //             success('Data anda berhasil disimpan');
    //             redirect('skripsi');
    //         endif;
    //     }

    //     public function edit()
    //     {
    //         $aktivitas_id = $this->input->get('id', TRUE);

    //         $data['title'] = "Skripsi";
    //         $data['table'] = "Form ajuan skripsi  / tugas akhir mahasiswa";
    //         $data['action'] = "skripsi/form";
    //         $data['user'] = akses();

    //         $nim =  $data['user']['username'];
    //         $data['periode'] = $this->M_Periode->get();
    //         $data['data'] = $this->M_Aktivitas->get('22', $nim, null)->row_array();

    //         $this->form_validation->set_rules('judul', 'judul', 'required',);
    //         $this->form_validation->set_rules('tgl_pengajuan', 'tgl_pengajuan', 'required');
    //         $this->form_validation->set_rules('start', 'start', 'required');
    //         $this->form_validation->set_rules('periode', 'periode', 'required');
    //         if ($this->form_validation->run() == false) {
    //             $this->load->view('admin/templates/header', $data);
    //             $this->load->view('admin/templates/sidebar', $data);
    //             $this->load->view('admin/templates/navbar', $data);
    //             $this->load->view('admin/module/skripsi/form', $data);
    //             $this->load->view('admin/templates/footer', $data);
    //         } else {
    //             // $periode = $this->input->post('periode', true);
    //             $judul = htmlspecialchars($this->input->post('judul', true));
    //             $start = htmlspecialchars($this->input->post('start', true));
    //             $tgl_pengajuan = htmlspecialchars($this->input->post('tgl_pengajuan', true));

    //             $this->db->set('judul', $judul);
    //             // $this->db->set('periode', $periode);
    //             $this->db->set('start', $start);
    //             $this->db->set('tgl_pengajuan', $tgl_pengajuan);
    //             $this->db->where('aktivitas_id', $aktivitas_id);
    //             $this->db->update('skripsi');
    //             success('Data anda berhasil diperbaharui');
    //             redirect("skripsi/edit?id=$aktivitas_id");
    //         }
    //     }

    //     public function hapus()
    //     {
    //         $aksi = $this->input->get('aksi', TRUE);
    //         $aktivitas_id = $this->input->get('id', TRUE);

    //         $data['user'] = akses();
    //         $nim =  $data['user']['username'];
    //         $data['data'] = $this->M_Aktivitas->get('22', $nim, null, $aktivitas_id)->row_array();

    //         if ($data['data']['status_log'] == 'ok' or empty($data['data'])) :
    //             error('anda tidak bisa mengakses halaman ini');
    //             redirect('skripsi');
    //         endif;

    //         $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
    //         $this->db->delete('aktivitas_dosen');

    //         $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
    //         $this->db->delete('aktivitas_peserta');

    //         $this->db->where('aktivitas_id', $data['data']['aktivitas_id']);
    //         $this->db->delete('aktivitas_log');

    //         $this->db->where('uniqid', $data['data']['aktivitas_id']);
    //         $this->db->delete('aktivitas');

    //         success('Pengajuan anda berhasil dibatalkan');
    //         redirect('skripsi');
    //     }
}
