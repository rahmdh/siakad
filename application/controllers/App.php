<?php
defined('BASEPATH') or exit('No direct script access allowed');

class App extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Periode');
        $this->load->model('M_Jadwal');
        $this->load->model('M_Bayar');
        $this->load->model('M_Data');
        $this->load->model('M_Edom');
        $this->load->model('M_Pengumuman');
        $this->load->model('M_Akm');
        $this->load->model('M_Keluar');
        $this->load->model('M_Dokumen');
        $this->load->model('M_Fakultas');
        $this->load->model('M_Ruang');
        $this->load->model('M_Tagihan');
        $this->load->model('M_Prodi');
        $this->load->model('M_Pa');
        $this->load->model('M_Krs');
        $this->load->model('M_Survei');
    }

    public function getDataByProdi()
    {
        $prodi = $this->input->get('prodi');
        $data['user'] = akses();
        if ($this->session->userdata('role') == 'prodi') :
            $prodi = $data['user']['prodi'];
        endif;
        $data['user'] = akses();
        $data['prodi'] = $prodi;

        if ($prodi == 'all') {
            $data['total_mhs_aktif'] = $this->M_Akm->get_aktif($data['user']['semester'])->num_rows();
            $data['total_mhs_cuti'] = $this->M_Akm->get_cuti($data['user']['semester'])->num_rows();
            $data['total_mhs_mbkm'] = $this->M_Akm->get_mbkm($data['user']['semester'])->num_rows();
            $data['total_semua_mhs'] = $this->M_Akm->get_all($data['user']['semester'])->num_rows();
            $data['total_mhs_nonaktif'] = $data['total_semua_mhs'] - $data['total_mhs_aktif'] - $data['total_mhs_cuti'] - $data['total_mhs_mbkm'];
            $data['laki'] = $this->M_Akm->get_all($data['user']['semester'], 'L')->num_rows();
            $data['perempuan'] = $this->M_Akm->get_all($data['user']['semester'], 'P')->num_rows();
            $data['keluar'] = $this->M_Keluar->get_total($data['user']['semester'])->num_rows();
            $this->load->view('admin/module/home/data_prodi', $data);
        } else {
            $data['total_mhs_aktif'] = $this->M_Akm->get_aktif($data['user']['semester'], $prodi)->num_rows();
            $data['total_mhs_cuti'] = $this->M_Akm->get_cuti($data['user']['semester'], $prodi)->num_rows();
            $data['total_mhs_mbkm'] = $this->M_Akm->get_mbkm($data['user']['semester'], $prodi)->num_rows();
            $data['total_semua_mhs'] = $this->M_Akm->get_all($data['user']['semester'], null, $prodi)->num_rows();
            $data['total_mhs_nonaktif'] = $data['total_semua_mhs'] - $data['total_mhs_aktif'] - $data['total_mhs_cuti'] - $data['total_mhs_mbkm'];
            $data['laki'] = $this->M_Akm->get_all($data['user']['semester'], 'L', $prodi)->num_rows();
            $data['perempuan'] = $this->M_Akm->get_all($data['user']['semester'], 'P', $prodi)->num_rows();
            $data['keluar'] = $this->M_Keluar->get_total($data['user']['semester'], $prodi)->num_rows();
            $this->load->view('admin/module/home/data_prodi', $data);
        }
    }

    public function index()
    {
        $this->load->model('M_Krs');
        $data['title'] = "Dashboard";
        $data['action'] = "adm/grafik";
        $data['user'] = akses();
        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $data['pengumuman'] = $this->M_Pengumuman->get('on', null, null);

        if ($data['user']['role'] == 'prodi') :
            $data['dosen_belum_setujui'] = $this->M_Krs->getKrsStatus($data['user']['semester'], '2', $data['user']['prodi'])->num_rows();
            $data['dosen_belum_nilai'] = $this->M_Krs->getKrs($data['user']['semester'], '4', '', null, $data['user']['prodi'])->num_rows();
            $data['mhs_belum_krs'] = $this->M_Krs->getBelumInputKrs($data['user']['semester'], $data['user']['prodi'])->num_rows();
        elseif ($data['user']['role'] == 'fakultas') :
            $data['dosen_belum_setujui'] = $this->M_Krs->getKrsStatus($data['user']['semester'], '2', null, $data['user']['fakultas'])->num_rows();
            $data['dosen_belum_nilai'] = $this->M_Krs->getKrs($data['user']['semester'], '4', '', null, null, $data['user']['fakultas'])->num_rows();
            $data['mhs_belum_krs'] = $this->M_Krs->getBelumInputKrs($data['user']['semester'], null, $data['user']['fakultas'])->num_rows();
        elseif ($data['user']['role'] == 'superadmin' || $data['user']['role'] == 'akademik' || $data['user']['role'] == 'keuangan') :
            $data['dokumen'] = $this->M_Dokumen->get_total()->num_rows();
            $data['pengumuman_tot'] = $this->M_Pengumuman->get_total()->num_rows();
            $data['fakultas'] = $this->M_Fakultas->get_total()->num_rows();
            $data['ruang'] = $this->M_Ruang->get_total()->num_rows();
            $data['total_dosen'] = $this->db->query('select * from dosen')->num_rows();
            $data['total_prodi'] = $this->db->query('select * from prodi')->num_rows();
            $data['dosen_belum_setujui'] = $this->M_Krs->getKrsStatus($data['user']['semester'], '2')->num_rows();
            $data['dosen_belum_nilai'] = $this->M_Krs->getKrs($data['user']['semester'], '4', '', null, null)->num_rows();
            $data['mhs_belum_krs'] = $this->M_Krs->getBelumInputKrs($data['user']['semester'])->num_rows();

            if ($data['user']['role'] == 'superadmin' || $data['user']['role'] == 'akademik' || $data['user']['role'] == 'keuangan') :
                $data['prodi'] = $this->M_Prodi->get_on();
                $data['total_wisuda'] = $this->db->query('select * from keluar where jenis_keluar = 1')->num_rows();
                $data['total_do'] = $this->db->query('select * from keluar where jenis_keluar = 3')->num_rows();
                $data['total_undur'] = $this->db->query('select * from keluar where jenis_keluar = 4')->num_rows();
                $data['total_keluar'] = $this->db->query('select * from keluar where jenis_keluar != 1 and jenis_keluar != 3  and jenis_keluar != 4')->num_rows();
            else :
                $data['total_wisuda'] = $this->db->query('select keluar.* from keluar 
                join mahasiswa_histori b on b.nim = keluar.nim 
                where keluar.jenis_keluar = 1 and b.kode_prodi = "' . $data['user']['prodi'] . '"')->num_rows();
                $data['total_do'] = $this->db->query('select keluar.* from keluar 
                join mahasiswa_histori b on b.nim = keluar.nim 
                where keluar.jenis_keluar = 3 and b.kode_prodi = "' . $data['user']['prodi'] . '"')->num_rows();
                $data['total_undur'] = $this->db->query('select keluar.* from keluar 
                join mahasiswa_histori b on b.nim = keluar.nim 
                where keluar.jenis_keluar = 4 and b.kode_prodi = "' . $data['user']['prodi'] . '"')->num_rows();
                $data['total_keluar'] = $this->db->query('select keluar.* from keluar 
                join mahasiswa_histori b on b.nim = keluar.nim 
                where jenis_keluar != 1 and jenis_keluar != 3  and jenis_keluar != 4 and b.kode_prodi = "' . $data['user']['prodi'] . '"')->num_rows();
            endif;

            if ($data['user']['role'] == 'superadmin' || $data['user']['role'] == 'keuangan') :
                $data['total_tagihan'] = $this->db->query('select * from h2h_tagihan where semester = "' . $data['user']['semester'] . '"')->num_rows();
                $data['tagihan_paid'] = $this->db->query('select * from h2h_tagihan where semester = "' . $data['user']['semester'] . '" and status_bayar = "paid"')->num_rows();
                $data['tagihan_unpaid'] = $this->db->query('select * from h2h_tagihan where semester = "' . $data['user']['semester'] . '" and status_bayar = "unpaid"')->num_rows();
                $data['tagihan_reversal'] = $this->db->query('select * from h2h_tagihan where semester = "' . $data['user']['semester'] . '" and status_bayar = "reversal"')->num_rows();
                $data['total_uang'] = $this->M_Tagihan->get_total($data['user']['semester']);
            endif;

        elseif ($data['user']['role'] == 'dosen') :
            // $data['total_mhs_pa'] = $this->db->query('select count(nim) as total_mhs from pa 
            // where NOT EXISTS
            // (SELECT * FROM keluar WHERE keluar.nim = pa.nim)
            // and nidn = ' . $this->db->escape($data['user']['username']))->row_array();
            $data['total_mhs_pa'] = $this->db->query('
            select COUNT(pa.nim) total_mhs, COUNT(b.nim) ditolak, COUNT(c.nim) disetujui from pa 
            LEFT join krs_status b on b.nim = pa.nim and b.status = "3" and b.periode = "' . $data['user']['semester'] . '" 
            LEFT join krs_status c on c.nim = pa.nim and c.status = "4" and c.periode = "' . $data['user']['semester'] . '" 
            WHERE nidn = "' . $data['user']['username'] . '" AND NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = pa.nim AND keluar.semester_keluar < "' . $data['user']['semester'] . '")
            ')->row_array();
            $data['mhs_belum_ajukan'] = $this->db->query('
            select COUNT(pa.nim) total_mhs, COUNT(b.nim) ditolak, COUNT(c.nim) disetujui from pa 
            LEFT join krs_status b on b.nim = pa.nim and b.status = "3" and b.periode = "' . $data['user']['semester'] . '" 
            LEFT join krs_status c on c.nim = pa.nim and c.status = "4" and c.periode = "' . $data['user']['semester'] . '" 
            WHERE nidn = "' . $data['user']['username'] . '" AND NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = pa.nim AND keluar.semester_keluar < "' . $data['user']['semester'] . '")
            ')->row_array();
            $data['belum_ajukan'] = $this->M_Pa->get_belum_ajukan($data['user']['username'], $data['user']['semester'])->num_rows();
            $data['belum_disetujui'] = $this->M_Pa->get_belum_disetujui($data['user']['username'], $data['user']['semester'])->num_rows();
            $data['jadwal_mengajar'] = $this->M_Jadwal->jadwalByDosen($data['user']['username'], $data['user']['semester'])->num_rows();
        elseif ($data['user']['role'] == 'mahasiswa') :
            if (!check_empty_data($this->session->userdata('account_id'), $data['user']['semester'], $data['user']['username'])) {
                error('Silahkan lengkapi data diri anda terlebih dahulu');
                redirect('mhs_profil/edit');
            }

            // $kode_prodi = $this->db->query("select mh.kode_prodi kode_prodi, f.kode kode_fakultas from mahasiswa_histori mh 
            // INNER JOIN prodi p ON p.kode_prodi=mh.kode_prodi
            // INNER JOIN fakultas f ON f.uniqid=p.fakultasId
            // where mh.nim = '" . $data['user']['username'] . "'")->row_array();

            $mahasiswa = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
            $data['pengumuman'] = $this->M_Pengumuman->get_mahasiswa($mahasiswa['kode_prodi'], $mahasiswa['kode_fakultas']);

            $data['jadwal'] = $this->M_Jadwal->jadwalByMhs($data['user']['username'], $data['user']['semester'])->num_rows();

            $date = date("Y-m-d");
            $time = date("H:i:s");
            $now =  $date . ' ' . $time;
            $data['belum_bayar'] = $this->M_Bayar->getRiwayatBelumBayar($data['user']['username'], $now, $data['user']['semester'])->result_array();

            $data['tagihan'] = "";
            if ($data['belum_bayar']) :
                $data['tagihan'] = "Anda memiliki beberapa tagihan yang belum dibayar, Mohon selesaikan tagihan anda terlebih dahulu<hr>";
            endif;

            $periode = $this->db->query('select * from periode where semester < "' . $data['user']['semester'] . '" order by semester desc limit 1')->row_array();

            $m_ipk = $this->M_Data->ipk($data['user']['username'], $periode['semester']);

            if (isset($m_ipk['total_mutu'])) :
                $data['ipk'] = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
                $data['sks_total'] = $m_ipk['total_sks'];
            else :
                $data['ipk'] = 0;
                $data['sks_total'] = 0;
            endif;

            // 2023 UPDATE EDOM
            $cek_edom = $this->M_Edom->cekSisaPertanyaan($data['user']['username'])->num_rows();
            if ($cek_edom > 0) :
                error('Maaf, sebelum anda mengakses fitur pada SIAKAD.<br>Saat ini anda <b>diwajibkan</b> untuk terlebih dahulu melengkapi keseluruhan survey Evaluasi Dosen Mengajar Oleh Mahasiswa (EDOM) pada setiap jadwal matakuliah yang telah diambil pada KRS periode perkuliahan sebelumnya.<br>Terimakasih');
                redirect('mhs_khs');
            endif;

            // SURVEI
            cek_survey($data['user']['username']);
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail_mahasiswa()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;
        $prodi = $this->input->get('prodi', TRUE);
        $data['user'] = akses();
        if ($this->session->userdata('role') == 'prodi') :
            $prodi = $data['user']['prodi'];
        endif;
        $data['prodi'] = $prodi;
        $data['title'] = "Dashboard";
        $data['header'] = "Data Mahasiswa";
        $x = '';
        if ($prodi != 'all') :
            $x = "WHERE mh.kode_prodi = '$prodi'";
        endif;

        $data['program_studi'] = $this->M_Prodi->getByKode($prodi);
        $data['periode'] = $this->M_Periode->get_limit(6);


        $data['total_mhs_per_periode_perjk'] = $this->db->query('
            SELECT sem.mulai_semester, jk.nama AS jenis_keluar, jk.id jenis_kelamin, COUNT(k.id) AS total 
            FROM 
            (
                SELECT semester as mulai_semester from periode
                WHERE semester LIKE "%1"
                ORDER BY semester DESC limit 6
            ) sem
            CROSS JOIN jenis_kelamin jk
            LEFT JOIN (
                SELECT m.id, m.jenis_kelamin, mh.mulai_semester
                FROM mahasiswa m
                JOIN mahasiswa_histori mh ON mh.mahasiswa_id = m.mahasiswa_id
                ' . $x . '
            ) k ON k.jenis_kelamin = jk.id AND k.mulai_semester = sem.mulai_semester
            GROUP BY sem.mulai_semester, jk.id
            ORDER BY sem.mulai_semester, jk.id
        ')->result_array();

        $data['total_mhs_keluar_per_periode'] = $this->db->query('SELECT sem.semester_keluar, jk.nama AS jenis_keluar, jk.id jk_id, COUNT(k.keluar_id) AS total 
                FROM 
                (
                    SELECT semester as semester_keluar from periode
                    ORDER BY semester DESC limit 8
                ) sem
                CROSS JOIN jenis_keluar jk
                LEFT JOIN keluar k ON k.jenis_keluar = jk.id AND k.semester_keluar = sem.semester_keluar
                LEFT JOIN mahasiswa_histori mh ON mh.nim = k.nim
                ' . $x . '
                GROUP BY sem.semester_keluar, jk.id
                ORDER BY sem.semester_keluar, jk.id')->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/detail_mahasiswa', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail_keluar()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;
        $prodi = $this->input->get('prodi', TRUE);
        $data['user'] = akses();
        if ($this->session->userdata('role') == 'prodi') :
            $prodi = $data['user']['prodi'];
        endif;
        $data['prodi'] = $prodi;
        $data['title'] = "Dashboard";
        $data['header'] = "Data Mahasiswa";
        $x = '';
        if ($prodi != 'all') :
            $x = "WHERE mh.kode_prodi = '$prodi'";
        endif;

        $data['program_studi'] = $this->M_Prodi->getByKode($prodi);

        // $data['total_mhs_keluar_per_periode'] = $this->db->query('SELECT sem.semester_keluar, jk.nama AS jenis_keluar, jk.id jk_id, COUNT(k.keluar_id) AS total 
        //         FROM 
        //         (
        //             SELECT semester as semester_keluar from periode
        //             ORDER BY semester DESC limit 8
        //         ) sem
        //         CROSS JOIN jenis_keluar jk
        //         LEFT JOIN keluar k ON k.jenis_keluar = jk.id AND k.semester_keluar = sem.semester_keluar
        //         LEFT JOIN mahasiswa_histori mh ON mh.nim = k.nim
        //         ' . $x . '
        //         GROUP BY sem.semester_keluar, jk.id
        //         ORDER BY sem.semester_keluar, jk.id')->result_array();

        $data['total_mhs_keluar_per_periode'] = $this->db->query("
        SELECT sem.semester_keluar, jk.nama AS jenis_keluar, jk.id jk_id, COUNT(k.keluar_id) AS total 
        FROM 
        (
            SELECT semester as semester_keluar from periode
            ORDER BY semester DESC limit 8
        ) sem
        CROSS JOIN jenis_keluar jk
        LEFT JOIN (
            SELECT k.keluar_id, k.jenis_keluar, k.semester_keluar
            FROM keluar k
            JOIN mahasiswa_histori mh ON mh.nim = k.nim
            $x
        ) k ON k.jenis_keluar = jk.id AND k.semester_keluar = sem.semester_keluar
        GROUP BY sem.semester_keluar, jk.id
        ORDER BY sem.semester_keluar, jk.id")->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/detail_keluar', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail_keuangan()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;
        $data['title'] = "Dashboard";
        $data['header'] = "Data Mahasiswa";
        $data['user'] = akses();

        $data['periode'] = $this->M_Periode->get_limit(6);
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/detail_keuangan', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function detail_pengumuman()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;
        $data['title'] = "App";
        $data['user'] = akses();

        $data['data'] = $this->M_Pengumuman->getById($id);

        if ($data['user']['role'] == 'mahasiswa') :
            $kode_prodi = $this->db->query("select kode_prodi from mahasiswa_histori where mahasiswa_id = '" . $data['user']['account_id'] . "' AND nim ='" . $data['user']['username'] . "'")->row_array();
            if (($data['data']['role'] == 'prodi' or $data['data']['role'] == 'fakultas') and $data['data']['prodi'] != $kode_prodi['kode_prodi']) :
                error('anda tidak berhak akses halaman ini');
                redirect('app');
            endif;
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/pengumuman', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function dosen_belum_setujui()
    {
        $data['title'] = "Dashboard";
        $data['header'] = "Daftar dosen yang belum menyetujui KRS periode ini";
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/dosen_belum_setujui', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function dosen_belum_setujui_JSON()
    {
        $user = akses();
        header('Content-Type: application/json');
        if ($user['role'] == 'prodi') :
            $a = $user['prodi'];
            $b = null;
        elseif ($user['role'] == 'fakultas') :
            $a = null;
            $b = $user['fakultas'];
        else :
            $a = null;
            $b = null;
        endif;
        echo $this->M_Krs->getKrsStatusDetail($user['semester'], '2', $a, $b);
    }

    public function dosen_belum_nilai()
    {
        $data['title'] = "Dashboard";
        $data['header'] = "Daftar dosen yang belum memberikan nilai KRS periode ini";
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/dosen_belum_nilai', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function dosen_belum_nilai_JSON()
    {
        $user = akses();
        header('Content-Type: application/json');
        if ($user['role'] == 'prodi') :
            $a = $user['prodi'];
            $b = null;
        elseif ($user['role'] == 'fakultas') :
            $a = null;
            $b = $user['fakultas'];
        else :
            $a = null;
            $b = null;
        endif;
        echo $this->M_Krs->getKrs_detail($user['semester'], '4', '', null, $a, $b);
    }

    public function mhs_belum_krs()
    {
        $data['title'] = "Dashboard";
        $data['header'] = "Daftar mahasiswa yang belum input KRS";
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/home/mhs_belum_krs', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function mhs_belum_krs_JSON()
    {
        $user = akses();
        header('Content-Type: application/json');
        if ($user['role'] == 'prodi') :
            $a = $user['prodi'];
            $b = null;
        elseif ($user['role'] == 'fakultas') :
            $a = null;
            $b = $user['fakultas'];
        else :
            $a = null;
            $b = null;
        endif;
        echo $this->M_Krs->getBelumInputKrs_detail($user['semester'], $a, $b);
    }

    // DONE
    public function profile()
    {
        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik' and $this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'keuangan') :
            error('Anda tidak berhak akses ini');
            redirect('app');
        endif;

        $data['title'] = "App";
        $data['form'] = "Form Edit Data Profile";
        $data['action'] = "app/profile/" . $this->session->userdata('account_id');

        $data['user'] = akses();
        $data['account'] = akses();

        $this->form_validation->set_rules('nama', 'Nama user', 'required');
        $this->form_validation->set_rules('password1', 'Password', 'required');

        if ($this->input->post('password2', true) !== null) :
            $password2 = htmlspecialchars($this->input->post('password2', true));
        endif;

        if (!empty($password2)) :
            $this->form_validation->set_rules('password2', 'Password Baru', 'required|trim|min_length[3]|matches[password3]', [
                'matches' => "password dont match!",
                'min_length' => "password too short!"
            ]);
            $this->form_validation->set_rules('password3', 'Konfirmasi Perubahan Password', 'required|trim|matches[password2]');
        endif;

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/home/profile', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data['user'] = akses();
            // $username = htmlspecialchars($this->input->post('username', true));
            $nama = htmlspecialchars($this->input->post('nama', true));
            $email = htmlspecialchars($this->input->post('email', true));

            $password1 = htmlspecialchars($this->input->post('password1', true));
            $password3 = htmlspecialchars($this->input->post('password3', true));
            $account_id = $data['user']['account_id'];

            if ($password1) :
                if (!password_verify($password1, $data['user']['password'])) {
                    error('Password yang anda input salah');
                    redirect('app/profile');
                }
            endif;

            if ($password3 != null) :
                $password = password_hash($password3, PASSWORD_DEFAULT);
                $this->db->set('password', $password);
            endif;

            $upload_file = $_FILES['uploadImg2']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/profile/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('uploadImg2')) :
                    // $data['account'] = $this->M_Mahasiswa->getLengkap($id);
                    $old_file = $data['account']['foto'];
                    if (!empty($old_file)) :
                        unlink(FCPATH . 'assets/profile/' . $old_file);
                    endif;

                    $new_file = $this->upload->data('file_name');
                    $size = $this->upload->data('file_size');
                    $ds          = DIRECTORY_SEPARATOR;
                    $storeFolder = 'assets/profile';
                    $targetPath = dirname(__FILE__, 3) . $ds . $storeFolder . $ds;

                    $source_photo = $targetPath . $new_file;
                    if ($size >= '1000') :
                        compress_gambar($source_photo, $size);
                    endif;

                    $this->db->set('foto', $new_file);
                else :
                    $this->session->set_flashdata('message', 'Swal.fire("' . $this->upload->display_errors() . '")');
                    redirect('mhs_profil/edit');
                endif;
            endif;

            $this->db->set('nama', $nama);
            $this->db->set('email', $email);
            $this->db->where('account_id', $account_id);
            $this->db->update('account');
            success('Data anda berhasil diperbaharui');
            redirect('app/profile');
        endif;
    }

    // public function bayar()
    // {
    //     $data['user'] = akses();
    //     $bayar = $this->db->query('select * from bukti_bayar where nisn = "' . $data['user']['username'] . '"')->row_array();

    //     $upload_file = $_FILES['bayar']['name'];
    //     if ($upload_file) :
    //         $config['upload_path'] = './assets/bukti_bayar/';
    //         $config['allowed_types'] = 'jpg|jpeg|png|gif';
    //         $config['max_size']     = '10240';
    //         $config['encrypt_name'] = TRUE;

    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('bayar')) :
    //             if (!empty($bayar)) :
    //                 $old_file = $bayar['image'];
    //                 if (!empty($old_file)) :
    //                     unlink(FCPATH . 'assets/bukti_bayar/' . $old_file);
    //                 endif;
    //             endif;

    //             $new_file = $this->upload->data('file_name');
    //         else :
    //             $this->session->set_flashdata('message', 'Swal.fire("' . $this->upload->display_errors() . '")');
    //             redirect('adm');
    //         endif;
    //     endif;

    //     if (!empty($bayar)) :
    //         $this->db->set('image', $new_file);
    //         $this->db->set('status', 'menunggu');
    //         $this->db->where('nisn', $data['user']['username']);
    //         $this->db->update('bukti_bayar');
    //     else :
    //         $data = [
    //             'nisn' => $data['user']['username'],
    //             'image' => $new_file,
    //             'date_created' => date("Y-m-d H:i:s")
    //         ];

    //         $this->db->insert('bukti_bayar', $data);
    //     endif;
    //     successbutton('Bukti bayar anda telah selesai diupload, Silahkan menunggu konfirmasi dari admin atau bisa juga hubungi nomor berikut <a href="https://wa.me/6285265803433?text=Hai,%20saya%20atas%20nisn%20' . $data['user']['username'] . '%20Telah%20Melakukan%20Pembayaran.%20Tolong%20dikonfirmasi%20pembayaran%20saya." class="btn btn-primary" target="_blank">Hubungi</a>');
    //     redirect('adm');
    // }
}
