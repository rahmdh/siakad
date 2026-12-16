<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mbkm extends CI_Controller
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
        $this->load->model('M_Skala');
    }


    public function index_kegiatan()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['action_form'] = "mbkm/form_kegiatan?periode=$periode&kode_prodi=$kode_prodi";
        $data['action'] = "mbkm/index_kegiatan?periode=$periode&kode_prodi=$kode_prodi";


        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['list_periode'] = $this->db->query("select periode 
        FROM aktivitas
        WHERE jenis='13' OR jenis='14' OR jenis='15' OR jenis='16' OR jenis='17' OR jenis='18' OR jenis='19' OR jenis='20' OR jenis='21' OR jenis='23' 
        group by periode order by periode desc")->result_array();

        if (isset($kode_prodi) and isset($periode)) :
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
            // $data['prodi_detail'] = $this->M_Prodi->get($periode, $kode_prodi);
            $data['data'] = $this->M_Mbkm->get($periode, $kode_prodi, null)->result_array();
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mbkm/index_kegiatan', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail_kegiatan()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $periode = $this->input->get('periode', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['judul'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['kembali'] = "mbkm/index_kegiatan?periode=$periode&kode_prodi=$kode_prodi";
        $data['action_edit'] = "mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['user'] = akses();

        $data['aksi_detail'] = "#";
        $data['aksi_pengajuan'] = base_url("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_konversi'] = base_url("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");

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

    public function form_kegiatan()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['table'] = "Daftar data kegiatan MBKM";
        $data['action'] = "mbkm/form_kegiatan?periode=$periode&kode_prodi=$kode_prodi";
        $data['kembali'] = "mbkm/index_kegiatan?periode=$periode&kode_prodi=$kode_prodi";

        $data['aksi_detail'] = "#";
        $data['aksi_pengajuan'] = "";
        $data['aksi_konversi'] = "";
        $data['aksi_penyetaraan'] = "";
        $data['jenis_aktivitas'] = $this->db->query("select * from jenis_aktivitas WHERE id='13' OR id='14' OR id='15' OR id='16' OR id='17' OR id='18' OR id='19' OR id='20' OR id='21' OR id='23'")->result_array();
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['dosen'] = $this->M_Dosen->get();
        $data['mitra'] = $this->M_Mitra->get('on')->result_array();


        $jenis = $this->input->post('jenis', true);
        if ($jenis == 21) :
            $this->form_validation->set_rules('prodi', 'prodi', 'required');
        endif;
        $this->form_validation->set_rules('judul', 'judul', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mbkm/form_kegiatan', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $uniqid = uniqid();
            $dpl1 = htmlspecialchars($this->input->post('dpl1', true));
            $dpl2 = htmlspecialchars($this->input->post('dpl2', true));
            $prodi_tujuan = $this->input->post('prodi', true);

            $data_aktivitas = [
                'uniqid' => $uniqid,
                'periode' => $data['user']['semester'],
                'jenis' => htmlspecialchars($this->input->post('jenis', true)),
                'judul' => htmlspecialchars($this->input->post('judul', true)),
                'jenis_anggota' => 0,
                'mbkm' => 0,
                'start' => htmlspecialchars($this->input->post('start', true)),
                'end' => htmlspecialchars($this->input->post('end', true)),
                'account_created' => $this->session->userdata('account_id')
            ];

            $data_mbkm = [
                'uniqid' => uniqid(),
                'aktivitas_id' => $uniqid,
                'mitra' => htmlspecialchars($this->input->post('mitra', true)),
                'deskripsi' => $this->input->post('deskripsi'),
                'kompetensi' => $this->input->post('kompetensi'),
                'kapasitas' => htmlspecialchars($this->input->post('kapasitas', true))
            ];

            if ($this->session->userdata('role') == 'prodi') {
                $data_aktivitas['kode_prodi'] = $data['user']['prodi'];
                $data_mbkm['prodi'] = $prodi_tujuan;
            } else {
                $data_aktivitas['kode_prodi'] = htmlspecialchars($this->input->post('kode_prodi', true));
                $data_prodi = $this->M_Prodi->getByKode($data_aktivitas['kode_prodi']);
                if ($this->session->userdata('role') == 'fakultas') :
                    if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                        error('anda tidak berhas mengakses modul ini');
                        redirect('mbkm');
                    endif;
                endif;
                $data_mbkm['prodi'] = $prodi_tujuan;
            }

            if ($dpl1) :
                $data_dpl1 = [
                    'uniqid' => uniqid(),
                    'aktivitas_id' => $uniqid,
                    'nidn' => $dpl1,
                    'jenis_peran' => 1,
                    'urutan' => 1,
                    'kategori_kegiatan' => 110300,
                    'account_created' => $this->session->userdata('account_id')
                ];
            endif;

            if ($dpl2) :
                $data_dpl2 = [
                    'uniqid' => uniqid(),
                    'aktivitas_id' => $uniqid,
                    'nidn' => $dpl2,
                    'jenis_peran' => 1,
                    'urutan' => 2,
                    'kategori_kegiatan' => 110300,
                    'account_created' => $this->session->userdata('account_id')
                ];
            endif;

            $this->db->insert('aktivitas', $data_aktivitas);
            $this->db->insert('aktivitas_mbkm', $data_mbkm);
            $this->db->insert('aktivitas_dosen', $data_dpl1);
            if ($dpl2) :
                $this->db->insert('aktivitas_dosen', $data_dpl2);
            endif;

            success('Data anda sukses disimpan');
            redirect("mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$uniqid");
        endif;
    }

    public function edit_kegiatan()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Detail Kegiatan";
        $data['form'] = "Edit data kegiatan MBKM";
        $data['action'] = "mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['kembali'] = "mbkm/index_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";

        $data['aksi_detail'] = "#";
        $data['aksi_pengajuan'] = base_url("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_konversi'] = base_url("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['jenis_aktivitas'] = $this->db->query("select * from jenis_aktivitas WHERE id='13' OR id='14' OR id='15' OR id='16' OR id='17' OR id='18' OR id='19' OR id='20' OR id='21' OR id='23'")->result_array();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['dosen'] = $this->M_Dosen->get();
        $data['mitra'] = $this->M_Mitra->get('on')->result_array();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;

        $jenis = $this->input->post('jenis', true);
        if ($jenis == 21) :
            $this->form_validation->set_rules('prodi', 'prodi', 'required');
        endif;
        $this->form_validation->set_rules('jenis', 'jenis', 'required');
        $this->form_validation->set_rules('judul', 'judul', 'required');
        $this->form_validation->set_rules('start', 'start', 'required');
        $this->form_validation->set_rules('end', 'end', 'required');
        $this->form_validation->set_rules('mitra', 'mitra', 'required');
        $this->form_validation->set_rules('deskripsi', 'deskripsi', 'required');
        $this->form_validation->set_rules('kompetensi', 'kompetensi', 'required');
        $this->form_validation->set_rules('kapasitas', 'kapasitas', 'required');
        $this->form_validation->set_rules('dpl1', 'dpl1', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mbkm/form_kegiatan', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $dpl1 = htmlspecialchars($this->input->post('dpl1', true));
            $dpl2 = htmlspecialchars($this->input->post('dpl2', true));
            $prodi_tujuan = $this->input->post('prodi', true);

            $data_aktivitas = [
                'jenis' => htmlspecialchars($this->input->post('jenis', true)),
                'judul' => htmlspecialchars($this->input->post('judul', true)),
                'jenis_anggota' => 0,
                'mbkm' => 0,
                'start' => htmlspecialchars($this->input->post('start', true)),
                'end' => htmlspecialchars($this->input->post('end', true)),
                'account_modified' => $this->session->userdata('account_id')
            ];

            $data_mbkm = [
                'mitra' => htmlspecialchars($this->input->post('mitra', true)),
                'deskripsi' => $this->input->post('deskripsi'),
                'kompetensi' => $this->input->post('kompetensi'),
                'prodi' => $prodi_tujuan,
                'kapasitas' => htmlspecialchars($this->input->post('kapasitas', true))
            ];

            if ($this->session->userdata('role') !== 'prodi') {
                $data_aktivitas['kode_prodi'] = htmlspecialchars($this->input->post('kode_prodi', true));
            }

            if ($dpl1) :
                $data_dpl1 = [
                    'nidn' => $dpl1,
                    'jenis_peran' => 1,
                    'urutan' => 1,
                    'kategori_kegiatan' => 110300,
                    'account_modified' => $this->session->userdata('account_id')
                ];
            endif;

            if ($dpl2) :
                $data_dpl2 = [
                    'nidn' => $dpl2,
                    'jenis_peran' => 1,
                    'urutan' => 2,
                    'kategori_kegiatan' => 110300,
                    'account_modified' => $this->session->userdata('account_id')
                ];
            endif;

            $this->M_Mbkm->update_aktivitas($aktivitas_id, $data_aktivitas);
            $this->M_Mbkm->update_mbkm($aktivitas_id, $data_mbkm);
            $this->M_Mbkm->update_aktivitas_dosen($aktivitas_id, 1, $data_dpl1);

            if ($dpl2) :
                $this->M_Mbkm->update_aktivitas_dosen($aktivitas_id, 2, $data_dpl2);
            else :
                if (isset($data['data']['dpl2'])) :
                    $this->M_Mbkm->delete_aktivitas_dosen($aktivitas_id, 2, $data_dpl2);
                endif;
            endif;

            if ($this->session->userdata('role') !== 'prodi') {
                if ($data_aktivitas['kode_prodi'] != $data['data']['kode_prodi']) :
                    $this->M_Mbkm->delete_selected_mk($aktivitas_id);
                endif;
            }

            if ($data['data']['jenis'] == '21' and $data_aktivitas['jenis'] != $data['data']['jenis']) :
                $this->M_Mbkm->delete_selected_mk($aktivitas_id);
            endif;

            success('Data anda sukses disimpan');
            redirect("mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        endif;
    }

    // TES INPUT MK MULTIPLE
    public function edit_penyetaraan()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Penyetaraan Bobot SKS";
        $data['form'] = "Edit data kegiatan MBKM";
        $data['kembali'] = "mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";

        $data['aksi_detail'] = base_url("mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = "#";
        $data['aksi_pengajuan'] = base_url("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_konversi'] = "";
        $data['jenis_aktivitas'] = $this->db->query("select * from jenis_aktivitas WHERE id='13' OR id='14' OR id='15' OR id='16' OR id='17' OR id='18' OR id='19' OR id='20' OR id='21' OR id='23'")->result_array();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['dosen'] = $this->M_Dosen->get();
        $data['mitra'] = $this->M_Mitra->get('on')->result_array();
        $data['data'] = $this->M_Mbkm->getById($aktivitas_id)->row_array();
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect(base_url($data['kembali']));
        endif;

        if ($data['data']['jenis'] != '21') :
            $data['action'] = "mbkm/simpan_mk?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        else :
            $data['action'] = "mbkm/simpan_mk_pp?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
            $data['action_hapus'] = "mbkm/hapus_mk?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id&hapus_id=";
        endif;

        $data['selected_mata_kuliah'] = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);
        $kurikulum = $this->M_Kurikulum->get_kurikulum_byprodi($data['data']['kode_prodi'], $data['data']['periode']);
        $data['mata_kuliah'] = $this->M_Mk->get($kurikulum[0]['kurikulum_id'], null);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mbkm/form_penyetaraan', $data);
        $this->load->view('admin/templates/footer', $data);
    }


    public function simpan_mk()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $mata_kuliah = $this->input->post('mata_kuliah');

        // Update mata kuliah yang dipilih
        $this->M_Mbkm->update_selected_mata_kuliah($mata_kuliah, $aktivitas_id);

        // Dapatkan data mata kuliah yang sudah dipilih setelah update
        $selected_mata_kuliah = $this->M_Mbkm->get_selected_mata_kuliah($aktivitas_id);

        // Kembalikan data mata kuliah yang sudah dipilih dalam format JSON
        echo json_encode($selected_mata_kuliah);
    }

    public function simpan_mk_pp()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data_mk = [
            'aktivitas_id' => $aktivitas_id,
            'mk_id' => htmlspecialchars($this->input->post('mk_id', true)),
            'asal_kode_mk' => htmlspecialchars($this->input->post('asal_kode_mk', true)),
            'asal_nama_mk' => htmlspecialchars($this->input->post('asal_nama_mk', true)),
            'asal_sks' => htmlspecialchars($this->input->post('asal_sks', true)),
            'asal_nilai_huruf' => htmlspecialchars($this->input->post('asal_nilai_huruf', true))
        ];

        $this->db->insert('aktivitas_mk', $data_mk);
        success('Data anda sukses disimpan');
        redirect("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
    }

    public function hapus_mk()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $hapus_id = $this->input->get('hapus_id', TRUE);

        $this->db->where('id', $hapus_id);
        $this->db->where('aktivitas_id', $aktivitas_id);
        $this->db->delete('aktivitas_mk');
        success('Data anda sukses dihapus');
        redirect("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
    }


    public function pengajuan()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;


        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Pengajuan dan Persetujuan";
        $data['form'] = "Peserta Program MBKM";
        $data['action'] = "mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['kembali'] = "mbkm/detail_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("mbkm/detail_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_pengajuan'] = "#";
        $data['aksi_konversi'] = base_url("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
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
            redirect("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        endif;
    }

    public function konversi()
    {
        $periode = $this->input->get('periode', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $aktivitas_id = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Pengelolaan Kegiatan";
        $data['subsubtitle'] = "Konversi Nilai";
        $data['form'] = "Peserta Program MBKM";
        $data['action'] = "mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['action_generate'] = "mbkm/generate?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['kembali'] = "mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("mbkm/detail_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_pengajuan'] = base_url("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_konversi'] = "#";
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
            if ($data['user']['role'] == 'prodi') :
                error('anda tidak berhak akses modul ini');
                redirect("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
            endif;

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
            redirect("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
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
        $data['action'] = "mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['action_generate'] = "mbkm/generate?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";
        $data['kembali'] = "mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id";

        $data['aksi_detail'] =  base_url("mbkm/edit_kegiatan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_penyetaraan'] = base_url("mbkm/edit_penyetaraan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        $data['aksi_pengajuan'] = base_url("mbkm/pengajuan?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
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
            redirect("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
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
                redirect("mbkm/generate?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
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
            redirect("mbkm/konversi?periode=$periode&kode_prodi=$kode_prodi&id=$aktivitas_id");
        endif;
    }
}
