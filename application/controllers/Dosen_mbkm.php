<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dosen_mbkm extends CI_Controller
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
        $this->load->model('M_Skala');
    }

    public function index()
    {
        $periode = $this->input->get('periode', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['action_form'] = "dosen_mbkm/form_kegiatan?periode=$periode";
        $data['action'] = "dosen_mbkm/index?periode=$periode";
        $data['user'] = akses();

        $data['list_periode'] = $this->db->query("select periode 
        FROM aktivitas
        WHERE jenis='13' OR jenis='14' OR jenis='15' OR jenis='16' OR jenis='17' OR jenis='18' OR jenis='19' OR jenis='20' OR jenis='21' OR jenis='23' 
        group by periode order by periode desc")->result_array();

        if (isset($periode)) :
            $data['periode'] = $periode;
            $data['data'] = $this->M_Mbkm->get($periode, 'all', $data['user']['username'])->result_array();
        // print_r($data['data']);
        // die();
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mbkm/index_kegiatan', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    // public function form()
    // {
    //     $data['title'] = "Merdeka Belajar Kampus Merdeka";
    //     $data['subtitle'] = "Pengelolaan Kegiatan";
    //     $data['subsubtitle'] = "Detail Kegiatan";
    //     $data['table'] = "Daftar kegiatan MBKM yang tersedia";
    //     $data['action'] = "mhs_mbkm/form";
    //     $data['kembali'] = "mhs_mbkm";
    //     $data['user'] = akses();

    //     $akm = $this->M_Akm->getDetail($data['user']['username'], $data['user']['semester'])->row_array();
    //     if ($akm['akm'] != 'M') :
    //         error('anda tidak terdaftar sebagai mahasiswa MBKM');
    //         redirect('app');
    //     endif;

    //     $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
    //     $data['data'] = $this->M_Mbkm->get($data['user']['semester'], $data['mahasiswa']['kode_prodi'])->result_array();

    //     $this->form_validation->set_rules('nim', 'nim', 'required');
    //     if ($this->form_validation->run() == false) :
    //         $this->load->view('admin/templates/header', $data);
    //         $this->load->view('admin/templates/sidebar', $data);
    //         $this->load->view('admin/templates/navbar', $data);
    //         $this->load->view('admin/module/mhs_mbkm/form', $data);
    //         $this->load->view('admin/templates/footer', $data);
    //     else :
    //         $aktivitas_id = $this->input->post('aktivitas_id', true);
    //         $mbkm = $this->M_Mbkm->getById($aktivitas_id)->row_array();
    //         // $apt = $this->db->query("SELECT COUNT(apt.id) total FROM aktivitas_ptemp apt
    //         // WHERE apt.aktivitas_id='$aktivitas_id' AND (apt.status='setuju')")->row_array();
    //         $ap = $this->db->query("SELECT COUNT(ap.id) total FROM aktivitas_peserta ap
    //         WHERE ap.aktivitas_id='$aktivitas_id' AND (ap.status='setuju' OR ap.status='ajukan')")->row_array();
    //         $terisi = $ap['total'];

    //         if ($terisi >= $mbkm['kapasitas']) :
    //             error('Kuota telah penuh');
    //             redirect('mhs_mbkm/form');
    //         endif;

    //         $data_mbkm = [
    //             'uniqid' => uniqid(),
    //             'aktivitas_id' => $aktivitas_id,
    //             'nim' => $data['user']['username'],
    //             'jenis_peran' => 3,
    //             'status' => ''
    //         ];

    //         $data_temp = [
    //             'aktivitas_id' => $aktivitas_id,
    //             'nim' => $data['user']['username'],
    //             'dpl' => '',
    //             'status' => ''
    //         ];

    //         $this->db->insert('aktivitas_peserta', $data_mbkm);
    //         $this->db->insert('aktivitas_ptemp', $data_temp);
    //         success('Data anda sukses disimpan');
    //         redirect('mhs_mbkm');

    //     endif;
    // }

    public function detail_kegiatan()
    {
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['judul'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['kembali'] = "dosen_mbkm/index?periode=$periode";
        $data['action_edit'] = "dosen_mbkm/edit_kegiatan?periode=$periode&id=$aktivitas_id";
        $data['aksi_detail'] = "#";
        $data['aksi_pengajuan'] = base_url("dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id");
        $data['aksi_konversi'] = base_url("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
        $data['user'] = akses();

        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;
        $data['list_matakuliah'] = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen_mbkm/detail', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function pengajuan()
    {
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Pengajuan dan Persetujuan";
        $data['form'] = "Peserta Program MBKM";
        $data['action'] = "dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id";
        $data['kembali'] = "dosen_mbkm/detail_kegiatan?periode=$periode&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("dosen_mbkm/detail_kegiatan?periode=$periode&id=$aktivitas_id");
        $data['aksi_pengajuan'] = "#";
        $data['aksi_konversi'] = base_url("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
        $data['user'] = akses();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        $data['daftar_peserta'] = $this->M_Mbkm->get_akt_peserta($aktivitas_id)->result_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;

        $this->form_validation->set_rules('aktivitas_id', 'aktivitas_id', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mbkm/form_pengajuan', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $uniqid = $this->input->post('uniqid');
            $nim = $this->input->post('nim');
            $status = $this->input->post('status');
            $status_old = $this->input->post('status_old');
            $total = count($uniqid);

            for ($i = 0; $i <  $total; $i++) {
                if ($status[$i] != $status_old[$i]) :
                    $this->db->set('status', $status[$i]);
                    $this->db->set('account_approved', $data['user']['account_id']);
                    $this->db->where('aktivitas_id', $aktivitas_id);
                    $this->db->where('uniqid', $uniqid[$i]);
                    $this->db->where('nim', $nim[$i]);
                    $this->db->update('aktivitas_peserta');

                    $data_temp = [
                        'aktivitas_id' => $aktivitas_id,
                        'nim' =>  $nim[$i],
                        'dpl' => $data['user']['account_id'],
                        'status' =>  $status[$i]
                    ];
                    $this->db->insert('aktivitas_ptemp', $data_temp);

                    if ($status[$i] == 'tolak') :
                        $this->db->where('aktivitas_peserta', $uniqid[$i]);
                        $this->db->delete('aktivitas_pnilai');
                    endif;
                endif;
            }

            success('Data berhasil diperbaharui');
            redirect("dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id");
        endif;
    }

    public function konversi()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Konversi Nilai";
        $data['form'] = "Peserta Program MBKM";
        $data['action'] = "dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id";
        $data['action_generate'] = "dosen_mbkm/generate?periode=$periode&id=$aktivitas_id";
        $data['kembali'] = "dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("dosen_mbkm/detail_kegiatan?periode=$periode&id=$aktivitas_id");
        $data['aksi_pengajuan'] = base_url("dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id");
        $data['aksi_konversi'] = "#";
        $data['user'] = akses();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        $data['daftar_peserta'] = $this->M_Mbkm->get_nilai_peserta($aktivitas_id, null)->result_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;
        $data['list_matakuliah'] = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);

        $this->form_validation->set_rules('aktivitas_id', 'aktivitas_id', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mbkm/form_konversi', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $periode = $this->db->query('select * from periode where semester = ' . $data['user']['semester'])->row_array();
            $now = date('Y-m-d');
            $data['now'] = date('Y-m-d', strtotime($now));
            $data['start'] = date('Y-m-d', strtotime($periode['tgl_mulai_nilai']));
            $data['end'] = date('Y-m-d', strtotime($periode['tgl_akhir_nilai']));
            if (($data['now'] < $data['start']) or ($data['now'] > $data['end'])) {
                error('Masa waktu pengisian nilai anda telah habis');
                redirect("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
            }

            $uniqid = $this->input->post('uniqid');
            $nilai = $this->input->post('nilai');
            $nilai_old = $this->input->post('nilai_old');
            $total = count($uniqid);

            for ($i = 0; $i <  $total; $i++) {
                $cek = $this->db->query("select * from aktivitas_pnilai where aktivitas_peserta = '$uniqid[$i]'")->num_rows();
                if ($cek == 0) :
                    $insert = [
                        'aktivitas_peserta' => $uniqid[$i],
                        'nilai' =>  $nilai[$i],
                        'diisi_oleh' => $data['user']['account_id']
                    ];
                    $this->db->insert('aktivitas_pnilai', $insert);
                else :
                    if ($nilai[$i] != $nilai_old[$i]) :
                        $this->db->set('nilai', $nilai[$i]);
                        $this->db->set('diubah_oleh', $data['user']['account_id']);
                        $this->db->where('aktivitas_peserta', $uniqid[$i]);
                        $this->db->update('aktivitas_pnilai');
                    endif;
                endif;
            }

            success('Data berhasil diperbaharui');
            redirect("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
        endif;
    }

    public function generate()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Konversi Nilai";
        $data['form'] = "Peserta Program MBKM";
        $data['action'] = "dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id";
        $data['action_generate'] = "dosen_mbkm/generate?periode=$periode&id=$aktivitas_id";
        $data['kembali'] = "dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("dosen_mbkm/edit_kegiatan?periode=$periode&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("dosen_mbkm/edit_penyetaraan?periode=$periode&id=$aktivitas_id");
        $data['aksi_pengajuan'] = base_url("dosen_mbkm/pengajuan?periode=$periode&id=$aktivitas_id");
        $data['aksi_konversi'] = "#";
        $data['user'] = akses();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;
        $cek = $this->M_Mbkm->get_nilai_peserta($aktivitas_id, 'tes')->result_array();
        if ($cek) :
            error('Silahkan lengkapi terlebih dahulu nilai mahasiswa baru lakukan generate');
            redirect("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
        endif;
        $data['daftar_peserta'] = $this->M_Mbkm->get_nilai_peserta($aktivitas_id, null)->result_array();
        $data['list_matakuliah'] = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);

        $this->form_validation->set_rules('isi', 'isi', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mbkm/validasi_konversi', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $isi = $this->input->post('isi', true);
            if ($isi !== 'GENERATE') :
                error('maaf silahkan coba lagi');
                redirect("dosen_mbkm/generate?periode=$periode&id=$aktivitas_id");
            endif;

            foreach ($data['daftar_peserta'] as $row) :
                foreach ($data['list_matakuliah'] as $row_mk) :
                    $cek = $this->db->query("SELECT * from nilai_transfer nt
                    where aktivitas_id = '$aktivitas_id' and nim ='$row[nim]' and diakui_mk_id='$row_mk[mk_id]'")->num_rows();
                    if ($cek == 0) :
                        if ($data['data']['jenis'] == '21') :
                            $huruf = $this->M_Skala->getby_nilai($data['data']['periode'], $row['nilai'])->row_array();
                            $insert = [
                                'asal_kode_mk' => $row_mk['asal_kode_mk'],
                                'asal_nama_mk' => $row_mk['asal_nama_mk'],
                                'asal_sks' => $row_mk['asal_sks'],
                                'asal_nilai_huruf' => $huruf['nilai_huruf'],
                                'asal_pt' => $data['data']['kode_pt']
                            ];
                        endif;

                        $insert = [
                            'nim' => $row['nim'],
                            'diakui_mk_id' =>  $row_mk['mk_id'],
                            'diakui_nilai_angka' =>  $row['nilai'],
                            'aktivitas_id' => $aktivitas_id
                        ];
                        $this->db->insert('nilai_transfer', $insert);
                    else :
                        if ($data['data']['jenis'] == '21') :
                            $huruf = $this->M_Skala->getby_nilai($data['data']['periode'], $row['nilai'])->row_array();
                            $this->db->set('asal_kode_mk', $row_mk['asal_kode_mk']);
                            $this->db->set('asal_nama_mk', $row_mk['asal_nama_mk']);
                            $this->db->set('asal_sks', $row_mk['asal_sks']);
                            $this->db->set('asal_nilai_huruf', $huruf['nilai_huruf']);
                            $this->db->set('asal_pt', $data['data']['kode_pt']);
                        endif;

                        $this->db->set('diakui_nilai_angka', $row['nilai']);
                        $this->db->where('aktivitas_id', $aktivitas_id);
                        $this->db->where('nim', $row['nim']);
                        $this->db->where('diakui_mk_id', $row_mk['mk_id']);
                        $this->db->update('nilai_transfer');
                    endif;
                endforeach;
            endforeach;

            success('Data berhasil diperbaharui');
            redirect("dosen_mbkm/konversi?periode=$periode&id=$aktivitas_id");
        endif;
    }
}
