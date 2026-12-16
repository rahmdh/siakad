<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_krs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Krs');
        $this->load->model('M_Khs');
        $this->load->model('M_Batas');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
        $this->load->model('M_Pa');
        $this->load->model('M_Akm');
        $this->load->model('M_Data');
        $this->load->model('M_Edom');
        $this->load->model('M_Nilai');
        $this->load->model('M_Tagihan');
    }

    public function index()
    {
        $data['title'] = "Kartu Rencana Studi";
        $data['table'] = "Kartu Rencana Studi";
        $data['form'] = "Form Tambah Data  Kartu Rencana Studi";
        $data['action'] = "mhs_krs/form";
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

        $cek_pa = $this->db->query('select * from pa where nim = ' . $data['user']['username'])->num_rows();
        if ($cek_pa == 0) :
            error('Dosen PA anda belum diset.<br>Silahkan hubungi akademik untuk membantu menset dosen PA anda');
            redirect('app');
        endif;

        // $cek_ukt = $this->db->query('select * from biaya_ukt where nim = ' . $data['user']['username'])->num_rows();
        // if ($cek_ukt == 0) :
        //     error('UKT anda belum diset.<br>Silahkan hubungi keuangan untuk membantu menset UKT anda');
        //     redirect('app');
        // endif;

        // $cek_bayar = $this->db->query('select * from akm where nim = ' . $data['user']['username'] . ' AND semester = ' . $data['user']['semester'] . ' AND (status_akm = "A" OR status_akm = "M")')->num_rows();
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;

        $data['krs'] = $this->M_Krs->get($data['user']['username'], $data['user']['semester']);
        $data['total_sks'] = $this->M_Krs->total_sks($data['user']['username'], $data['user']['semester']);
        if (empty($data['total_sks'])) :
            $data['total_sks']['total_sks'] = 0;
        endif;

        $data['semester'] = $this->M_Mahasiswa->getSemester($data['user']['username'], $data['user']['semester']);
        $data['pa'] = $this->M_Pa->getByNim($data['user']['username']);

        $data['cek_status'] = $this->db->query('select * from krs_status where nim = "' . $data['user']['username'] . '" and periode = "' . $data['user']['semester'] . '"')->row_array();
        if (empty($data['cek_status']['status'])) :
            $data['status'] = 'Belum diajukan ke dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 1) :
            $data['status'] = 'Belum diajukan ke dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 2) :
            $data['status'] = 'Sudah diajukan dan menunggu proses pengecekan oleh dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 3) :
            $data['status'] = '<div class="text-danger">KRS anda ditolak oleh dosen PA (' . $data['pa']['nama_dosen'] . '), silahkan perbaiki dan ajukan kembali</div>';
        elseif ($data['cek_status']['status'] == 4) :
            $data['status'] = '<div class="badge badge-success text-wrap">Selamat KRS anda telah disetujui oleh dosen PA (' . $data['pa']['nama_dosen'] . ') anda</div>';
        elseif ($data['cek_status']['status'] == 5) :
            $data['status'] = '<div class="badge badge-danger text-wrap">KRS anda dibatalkan oleh dosen PA (' . $data['pa']['nama_dosen'] . ') anda. Silahkan perbaiki lalu ajukan kembali KRS anda.</div>';
        endif;

        $data['krs_tolak'] = $this->db->query('select * from krs_tolak where nim = "' . $data['user']['username'] . '" and periode = "' . $data['user']['semester'] . '" order by id desc limit 1')->row_array();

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


        // print_r($akm);
        // die();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_krs/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['user'] = akses();
        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $now = date('Y-m-d');
        $now = date('Y-m-d', strtotime($now));

        $start = date('Y-m-d', strtotime($data['periode']['tgl_mulai_krs']));
        $end = date('Y-m-d', strtotime($data['periode']['tgl_akhir_krs'] . ' + 1 days'));

        if (($now < $start)) {
            error('Jadwal penginputan KRS belum dimulai.<br>Silahkan untuk selalu mengakses web siakad untuk mendapatkan informasi terbaru atau hubungi akademik terkait info lebih lanjut.');
            redirect('mhs_krs');
        } elseif ($now > $end) {
            error('Masa waktu pengisian KRS anda telah habis.<br>Silahkan hubungi akademik terkait info lebih lanjut.');
            redirect('mhs_krs');
        }

        $data['title'] = "Kartu Rencana Studi";
        $data['table'] = "List kelas yang tersedia";
        $data['action'] = "mhs_krs/form";

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;

        $akm = $this->M_Akm->getDetail($data['user']['username'], $data['user']['semester'])->row_array();
        if (isset($akm['akm']) and $akm['akm'] == 'M') :
            $data['jadwal'] = $this->M_Krs->get_jadwal_mbkm($data['mahasiswa']['kode_prodi'], $data['user']['username'], $data['user']['semester']);
        else :
            $data['jadwal'] = $this->M_Krs->get_jadwal($data['mahasiswa']['kode_prodi'], $data['user']['username'], $data['user']['semester']);
        endif;

        $this->form_validation->set_rules('nim', 'nim', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_krs/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $jadwal_id = $this->input->post('jadwal_id');
            $array_sebelum = array();
            $totalsks = 0;
            $username = $data['user']['username'];
            $semester = $data['user']['semester'];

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

            if ($jadwal_id) :
                foreach ($jadwal_id as $row) :
                    // CEK KUOTA
                    if (isset($akm['akm']) and $akm['akm'] == 'M') :
                        $cekKuota = $this->M_Krs->CekKuota(null, $data['user']['username'], $data['user']['semester'], $row);
                    else :
                        $cekKuota = $this->M_Krs->CekKuota($data['mahasiswa']['kode_prodi'], $data['user']['username'], $data['user']['semester'], $row);
                    endif;
                    if ($cekKuota['kapasitas'] < ($cekKuota['jadwal_terisi'] + 1)) :
                        error('Terdapat matakuliah yang kuotanya sudah penuh');
                        redirect('mhs_krs/form');
                    endif;

                    // CEK DUPLIKASI JADWAL
                    $cek = $this->db->query('select * from krs where nim = "' . $data['user']['username'] . '" and jadwal_id = "' . $row . '"')->num_rows();
                    if ($cek == 1) :
                        error('Jadwal yang anda input telah anda input sebelumnya');
                        redirect('mhs_krs/form');
                    endif;

                    // AMBIL DATA JADWAL
                    $get_jadwal = $this->db->query('
                    select jadwal.*, (b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi) total_sks, b.nama_mk, b.mk_bersyarat, mk.nama_mk nama_mk_bersyarat
                    , b.mk_bersyarat_old, mk_old.nama_mk nama_mk_bersyarat_old
                    from jadwal 
                    join matakuliah b on b.mk_id = jadwal.mk_id 
                    left join matakuliah mk on mk.mk_id = b.mk_bersyarat
                    left join matakuliah mk_old on mk_old.mk_id = b.mk_bersyarat_old
                    where jadwal.jadwal_id = "' . $row . '"')->row_array();

                    // CEK APAKAH ADA JADWAL YANG BERTABRAKAN
                    $cek_jam = $this->db->query("
                    select krs.*, jadwal.* from krs 
                    join jadwal on jadwal.jadwal_id = krs.jadwal_id 
                    where (ADDTIME(jadwal.start, '1') BETWEEN '" . $get_jadwal['start'] . "' AND '" . $get_jadwal['end'] . "') and jadwal.hari = '" . $get_jadwal['hari'] . "' AND krs.nim = '" . $data['user']['username'] . "' and jadwal.periode = '" . $data['user']['semester'] . "'")->num_rows();
                    if ($cek_jam > 0) :
                        error('Jadwal KRS yang anda input bertabrakan dengan jadwal yang sudah diinput sebelumnya.<br>Perbaiki dan ajukan kembali');
                        redirect('mhs_krs/form');
                    endif;

                    // CEK APAKAH JADWAL B (SEKARANG) BERTABRAKAN DENGAN A (SEBELUM)
                    foreach ($array_sebelum as $row9) :
                        $get_jadwal_a = $this->db->query('
                        select jadwal.*, (b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi) total_sks, b.nama_mk from jadwal 
                        join matakuliah b on b.mk_id = jadwal.mk_id 
                        where jadwal.jadwal_id = "' . $row9 . '"')->row_array();
                        // $get_jadwal_a = $this->db->query('select * from jadwal where jadwal_id = "' . $row9 . '"')->row_array();
                        $start = $get_jadwal['start'];
                        $start1 = $get_jadwal_a['start'];
                        $end = $get_jadwal['end'];
                        $end1 = $get_jadwal_a['end'];

                        $start = new DateTime($start);
                        $start1 = new DateTime($start1);
                        $end = new DateTime($end);
                        $end1 = new DateTime($end1);

                        if ($get_jadwal['hari'] == $get_jadwal_a['hari'] and (($start >= $start1 and $start < $end1) or ($end > $start1 and $end <= $end1))) {
                            error('<b>Ada jadwal yang bertabrakan.</b><br>(MK ' . $get_jadwal['nama_mk'] . ' (' . hari($get_jadwal['hari']) . ', ' . $get_jadwal['start'] . ' - ' . $get_jadwal['end'] . ') dengan MK ' . $get_jadwal_a['nama_mk'] . ' (' . hari($get_jadwal_a['hari']) . ', ' . $get_jadwal_a['start'] .  ' - ' . $get_jadwal_a['end'] . ')<br>Perbaiki dan ajukan kembali');
                            redirect('mhs_krs/form');
                        }
                    endforeach;

                    // CEK AKM
                    $akm = $this->M_Akm->getAktif($data['mahasiswa']['nim'], $data['user']['semester'], $data['mahasiswa']['mulai_semester']);

                    // CEK BATAS SKS DAN IPS SEBELUMNYA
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

                        // CEK BATAS SKS JIKA MAHASISWA TERSEBUT BUKAN MAHASISWA BARU
                        $batas = $this->M_Batas->batasSks($data['ipslalu']);
                        $data['batas'] = $batas['batas_sks'];
                    endif;

                    // MENJUMLAHKAN TOTAL SKS
                    $totalsks = $totalsks + $get_jadwal['total_sks'];

                    // CEK APAKAH TOTAL SKS YANG DIAJUKAN MELEBIHI DARI BATAS SKS YANG BISA DIAMBIL
                    if ($totalsks > $data['batas']) :
                        error('KRS yang anda ajukan melebih dari batas SKS yang ditetapkan. Mohon perbaiki kembali ajuan KRS anda');
                        redirect('mhs_krs/form');
                    endif;

                    // CEK MK BERSYARAT
                    if ($get_jadwal['mk_bersyarat'] != null) {
                        $cek_nilai = $this->M_Nilai->getAll($data['user']['username'], $get_jadwal['mk_bersyarat'])->row_array();
                        if (empty($cek_nilai)) {
                            // CEK ADA MK BERSYARAT KURIKULUM SEBELUM TIDAK ?
                            if ($get_jadwal['mk_bersyarat_old'] != null) {
                                $cek_nilai_old = $this->M_Nilai->getAll($data['user']['username'], $get_jadwal['mk_bersyarat_old'])->row_array();
                                if (empty($cek_nilai_old)) {
                                    error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna anda belum mengambil MK ' . $get_jadwal['nama_mk_bersyarat_old']);
                                    redirect('mhs_krs/form');
                                    // error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna anda belum mengambil MK ' . $get_jadwal['nama_mk_bersyarat']);
                                    // redirect('mhs_krs/form');
                                } elseif ($cek_nilai_old and ($cek_nilai_old['nilai_huruf'] == 'D' or $cek_nilai_old['nilai_huruf'] == 'E')) {
                                    error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna nilai MK ' . $get_jadwal['nama_mk_bersyarat_old'] . ' anda <b>' . $cek_nilai_old['nilai_huruf'] . '</b>');
                                    redirect('mhs_krs/form');
                                }
                            } else {
                                error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna anda belum mengambil MK ' . $get_jadwal['nama_mk_bersyarat']);
                                redirect('mhs_krs/form');
                            }
                        } elseif ($cek_nilai and ($cek_nilai['nilai_huruf'] == 'D' or $cek_nilai['nilai_huruf'] == 'E')) {
                            error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna nilai MK ' . $get_jadwal['nama_mk_bersyarat'] . ' anda <b>' . $cek_nilai['nilai_huruf'] . '</b>');
                            redirect('mhs_krs/form');
                        }
                    } elseif ($get_jadwal['mk_bersyarat_old'] != null) {
                        $cek_nilai = $this->M_Nilai->getAll($data['user']['username'], $get_jadwal['mk_bersyarat_old'])->row_array();
                        if (empty($cek_nilai)) {
                            error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna anda belum mengambil MK ' . $get_jadwal['nama_mk_bersyarat_old']);
                            redirect('mhs_krs/form');
                        } elseif ($cek_nilai and ($cek_nilai['nilai_huruf'] == 'D' or $cek_nilai['nilai_huruf'] == 'E')) {
                            error('Anda tidak bisa mengambil MK ' . $get_jadwal['nama_mk'] . ' karna nilai MK ' . $get_jadwal['nama_mk_bersyarat_old'] . ' anda <b>' . $cek_nilai['nilai_huruf'] . '</b>');
                            redirect('mhs_krs/form');
                        }
                    }

                    // PUSH ARRAY JADWAL UNTUK SETELAHNYA DICEK DENGAN JADWAL YANG LAIN
                    array_push($array_sebelum, $row);
                endforeach;
            endif;

            foreach ($jadwal_id as $row) :
                $data1 = [
                    'nim' => $data['user']['username'],
                    'jadwal_id' => $row
                ];
                $this->db->insert('krs', $data1);
            endforeach;

            success('Data anda sukses disimpan');
            redirect('mhs_krs');
        endif;
    }

    public function ajukan()
    {
        $data['user'] = akses();
        $data['periode'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $now = date('Y-m-d');
        $now = date('Y-m-d', strtotime($now));

        $start = date('Y-m-d', strtotime($data['periode']['tgl_mulai_krs']));
        $end = date('Y-m-d', strtotime($data['periode']['tgl_akhir_krs'] . ' + 1 days'));

        if (($now < $start) or ($now > $end)) {
            error('Masa waktu pengisian KRS anda telah habis');
            redirect('mhs_krs');
        }

        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;
        $krs = $this->M_Krs->get($data['user']['username'], $data['user']['semester']);
        foreach ($krs as $row) {
            if ($row['jadwal_id'] != 0) :
                $akm = $this->M_Akm->getDetail($data['user']['username'], $data['user']['semester'])->row_array();
                if (isset($akm['akm']) and $akm['akm'] == 'M') :
                    $cekKuota = $this->M_Krs->CekKuota(null, $data['user']['username'], $data['user']['semester'], $row['jadwal_id']);
                else :
                    $cekKuota = $this->M_Krs->CekKuota($data['mahasiswa']['kode_prodi'], $data['user']['username'], $data['user']['semester'], $row['jadwal_id']);
                endif;
                // echo $cekKuota['jadwal_terisi'];
                if ($cekKuota['kapasitas'] < ($cekKuota['jadwal_terisi'] + 1)) :
                    error('Maaf, ada kelas yang anda ajukan sudah terpenuhi kuotanya, Silahkan ganti kelas tersebut dengan kelas yang masih tersedia dan ajukan kembali');
                    redirect('mhs_krs');
                endif;
            endif;
        }

        date_default_timezone_set("Asia/Bangkok");
        $date = date("Y-m-d");
        $time = date("H:i:s");
        $wktu_skarang =  $date . ' ' . $time;

        $cek = $this->db->query('select * from krs_status where nim = "' . $data['user']['username'] . '" and periode = "' . $data['user']['semester'] . '"')->num_rows();
        if ($cek == 0) :
            $data1 = [
                'nim' => $data['user']['username'],
                'periode' => $data['user']['semester'],
                'status' => 2,
                'date_created' => $wktu_skarang
            ];
            $this->db->insert('krs_status', $data1);
        else :
            $this->db->set('status', 2);
            $this->db->set('date_created', $wktu_skarang);
            $this->db->where('nim', $data['user']['username']);
            $this->db->where('periode', $data['user']['semester']);
            $this->db->update('krs_status');
        endif;

        successbutton('KRS anda telah berhasil diajukan,<br>silahkan hubungi dosen PA agar segera mengecek pengajuan KRS anda');
        redirect('mhs_krs');
    }

    public function hapus()
    {
        $data['user'] = akses();
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        if ($data['mahasiswa']['jenis_pembiayaan'] != 3 and $data['mahasiswa']['jenis_beasiswa'] != 1) :
            $cek_bayar = $this->M_Tagihan->getByNim($data['user']['username'], $data['user']['semester']);
            if ($cek_bayar == null or $cek_bayar['status_bayar'] == 'unpaid') :
                error('Status pembayaran anda saat ini <b>belum terbayarkan</b>.<br>Apakah anda sudah melakukan pembayaran uang kuliah ?. Apabila sudah, silahkan hubungi keuangan untuk membantu masalah ini');
                redirect('app');
            endif;
        endif;

        $krs_id = $this->input->get('krs_id', TRUE);
        $this->db->where('krs_id', $krs_id);
        if ($this->session->userdata('role') == 'mahasiswa') :
            $this->db->where('nim', $data['user']['username']);
        endif;
        $this->db->delete('krs');
        success('Data anda berhasil dihapus');
        redirect('mhs_krs');
    }

    public function view()
    {
        $data['title'] = "Kartu Rencana Studi";
        $data['table'] = "List Kartu Rencana Studi (KRS) Keseluruhan";

        $data['user'] = akses();
        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($data['user']['username']);
        $data['khssemester'] = $this->M_Khs->getsemester($data['user']['username']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_krs/list', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function cetak($nim = null, $semester = null)
    {
        $data['title'] = "Kartu Rencana Studi";
        $data['table'] = "List Data Kartu Rencana Studi";
        $data['form'] = "Form Tambah Data  Kartu Rencana Studi";
        $data['action'] = "mhs_krs/form";

        $data['user'] = akses();
        if ($data['user']['role'] == 'mahasiswa') :
            $nim = $data['user']['username'];
            if ($semester == null) :
                $semester = $data['user']['semester'];
            endif;
        endif;

        $cek_pa = $this->db->query('select * from pa where nim = ' . $nim)->num_rows();
        if ($cek_pa == 0) :
            error('Dosen PA anda belum diset.<br>Silahkan hubungi akademik untuk membantu menset dosen PA anda');
            redirect('app');
        endif;

        $data['periode'] = $this->db->query('select * from periode where semester = ' . $semester)->row_array();

        $data['krs'] = $this->M_Khs->get($nim, $semester);
        // $data['total_sks'] = $this->M_Krs->total_sks($nim, $semester);
        // if (empty($data['total_sks'])) :
        //     $data['total_sks']['total_sks'] = 0;
        // endif;
        $m_ips = $this->M_Data->ips($nim, $semester);
        if (empty($m_ips)) :
            $data['total_sks']['total_sks'] = 0;
        else :
            $data['total_sks']['total_sks'] = $m_ips['total_sks'];
        endif;


        $data['mahasiswa'] = $this->M_Mahasiswa->getByNim($nim);
        $data['pa'] = $this->M_Pa->getByNim($nim);

        $data['cek_status'] = $this->db->query('select * from krs_status where nim = "' . $nim . '" and periode = "' . $semester . '"')->row_array();
        if (empty($data['cek_status']['status'])) :
            $data['status'] = 'Belum diajukan ke dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 1) :
            $data['status'] = 'Belum diajukan ke dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 2) :
            $data['status'] = 'Sudah diajukan dan menunggu proses pengecekan oleh dosen PA (' . $data['pa']['nama_dosen'] . ')';
        elseif ($data['cek_status']['status'] == 3) :
            $data['status'] = '<div class="text-danger">KRS anda ditolak oleh dosen PA (' . $data['pa']['nama_dosen'] . '), silahkan perbaiki dan ajukan kembali</div>';
        elseif ($data['cek_status']['status'] == 4) :
            $data['status'] = '<div class="badge badge-success text-wrap">Selamat KRS anda telah disetujui oleh dosen PA (' . $data['pa']['nama_dosen'] . ') anda</div>';
        elseif ($data['cek_status']['status'] == 5) :
            $data['status'] = '<div class="badge badge-danger text-wrap">KRS anda dibatalkan oleh dosen PA (' . $data['pa']['nama_dosen'] . ') anda. Silahkan perbaiki lalu ajukan kembali KRS anda.</div>';
        endif;

        $data['krs_tolak'] = $this->db->query('select * from krs_tolak where nim = "' . $nim . '" and periode = "' . $semester . '" order by id desc limit 1')->row_array();

        $this->load->view('admin/module/mhs_krs/cetak', $data);
    }
}
