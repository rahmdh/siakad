<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Mahasiswa extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Khs');
        $this->load->model('M_Krs');
        $this->load->model('M_Batas');
        $this->load->model('M_Akm');
        $this->load->model('M_Keluar');
        $this->load->model('M_Data');
        $this->load->model('M_Nilai');
        $this->load->model('Mahasiswa_model');
        $this->load->model('M_Bayar');
    }

    function get_produk_json()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        header('Content-Type: application/json');
        echo $this->M_Mahasiswa->get($kode_prodi, $mulai_semester, $status_mhs);
    }

    // public function get_mahasiswa_data()
    // {
    //     $columns = ['mh.mahasiswa_id', 'm.nama', 'mh.nim', 'm.jenis_kelamin', 'p.nama_prodi', 'mh.mulai_semester', 'status_mhs'];

    //     $limit = $this->input->post('length');
    //     $start = $this->input->post('start');
    //     $order = $columns[$this->input->post('order')[0]['column']];
    //     $dir = $this->input->post('order')[0]['dir'];

    //     $totalData = $this->Mahasiswa_model->all_mahasiswa_count();
    //     $totalFiltered = $totalData;

    //     if (empty($this->input->post('search')['value'])) {
    //         $posts = $this->Mahasiswa_model->all_mahasiswa($limit, $start, $order, $dir);
    //     } else {
    //         $search = $this->input->post('search')['value'];
    //         $posts = $this->Mahasiswa_model->mahasiswa_search($limit, $start, $search, $order, $dir);
    //         $totalFiltered = $this->Mahasiswa_model->mahasiswa_search_count($search);
    //     }

    //     $data = [];
    //     if (!empty($posts)) {
    //         foreach ($posts as $post) {
    //             $nestedData['mahasiswa_id'] = $post->mahasiswa_id;
    //             $nestedData['nama'] = $post->nama;
    //             $nestedData['nim'] = $post->nim;
    //             $nestedData['jenis_kelamin'] = $post->jenis_kelamin;
    //             $nestedData['nama_prodi'] = $post->nama_prodi;
    //             $nestedData['mulai_semester'] = $post->mulai_semester;
    //             $nestedData['status_mhs'] = $post->status_mhs;
    //             $data[] = $nestedData;
    //         }
    //     }

    //     $json_data = [
    //         "draw" => intval($this->input->post('draw')),
    //         "recordsTotal" => intval($totalData),
    //         "recordsFiltered" => intval($totalFiltered),
    //         "data" => $data
    //     ];

    //     echo json_encode($json_data);
    // }

    public function index()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);

        $data['title'] = "Mahasiswa";
        $data['table'] = "List Data Mahasiswa";
        $data['form'] = "Form Tambah Data Mahasiswa";
        $data['action'] = "mahasiswa/index";
        $data['action_form'] = "mahasiswa/form?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";
        $data['action_import'] = "mahasiswa/import?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";
        $data['action_kip'] = "mahasiswa/kip_import?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";
        $data['kembali'] = "mahasiswa/index?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";
        $data['user'] = akses();

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $data['periode'] = $this->db->query('select mh.mulai_semester 
        FROM mahasiswa_histori mh
        LEFT JOIN mahasiswa ON mahasiswa.mahasiswa_id = mh.mahasiswa_id
        group by mulai_semester order by mulai_semester desc')->result_array();
        $data['status'] = $this->db->query("
            SELECT id, nama FROM `jenis_keluar`
            UNION 
            SELECT id, nama FROM akm_jenis
        ")->result_array();

        if ($this->session->userdata('role') == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
            if (empty($mulai_semester)) :
                $mulai_semester = 'all';
            endif;
        endif;

        if (isset($kode_prodi) and isset($mulai_semester) and isset($status_mhs)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['mulai_semester'] = $mulai_semester;
            $data['status_mhs'] = $status_mhs;
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function view($id)
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $data['status_mhs'] = $status_mhs;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;
        $data['form'] = "Form Edit Data Mahasiswa";
        $data['action'] = "mahasiswa/edit/$id?" . $url . "nim=$nim";
        $variabel = $url . "nim=$nim&mahasiswa_id=$id";
        $data['aksi_detail'] = "#";
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");
        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");

        $data['data'] = $this->M_Mahasiswa->getLengkap($id, $data['user']['semester'], $nim);
        $data['histori'] = $this->M_Mahasiswa->getHistori($id)->result_array();
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        if ($this->session->userdata('role') == 'prodi') :
            if ($data['data']['kode_prodi'] != $data['user']['prodi']) :
                error('anda tidak berhak akses mahasiswa ini');
                redirect('mahasiswa');
            endif;
        endif;

        // $data['keluar'] = $this->M_Keluar->getByNim($data['data']['nim']);

        // $data['khssemester'] = $this->M_Khs->getsemester($data['data']['nim']);
        // $data['akm'] = $this->M_Akm->get($data['data']['nim']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_profil/index_new', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function histori_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $data['status_mhs'] = $status_mhs;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;

        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = "#";
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");

        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");

        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['histori'] = $this->M_Mahasiswa->getHistori($mahasiswa_id)->result_array();
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_profil/lihat/histori', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function histori_tambah()
    {
        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['status_mhs'] = $status_mhs;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form Tambah Data Histori Mahasiswa";
        $data['kembali'] = base_url("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi'] = base_url("mahasiswa/histori_tambah?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['user'] = akses();

        $data['mahasiswa'] = $this->M_Mahasiswa->getBasic($mahasiswa_id)->row_array();

        $data['jalur_pendaftaran'] = $this->db->query('select * from jalur_pendaftaran where status = "on"')->result_array();
        $data['jenis_pendaftaran'] = $this->db->query('select * from jenis_pendaftaran where status = "on"')->result_array();
        $data['jenis_beasiswa'] = $this->db->query('select * from jenis_beasiswa')->result_array();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['jenis_pembiayaan'] = $this->db->query('select * from jenis_pembiayaan')->result_array();
        $data['jenis_sekolah'] = $this->db->query('select * from jenis_sekolah')->result_array();
        $data['kecamatan'] = $this->db->query('select * from data_wilayah')->result_array();
        $data['kewarganegaraan'] = $this->db->query('select * from kewarganegaraan')->result_array();

        $this->form_validation->set_rules('nim', 'nim', 'required|trim|is_unique[mahasiswa_histori.nim]', [
            'is_unique' => 'NIM mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('mulai_semester', 'mulai_semester', 'exact_length[5]');
        $this->form_validation->set_rules('jalur_pendaftaran', 'jalur_pendaftaran', 'required');
        $this->form_validation->set_rules('jenis_pendaftaran', 'jenis_pendaftaran', 'required');
        $this->form_validation->set_rules('tgl_masuk_kuliah', 'tgl_masuk_kuliah', 'required');
        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');
        $this->form_validation->set_rules('jenis_pembiayaan', 'jenis_pembiayaan', 'required');
        $this->form_validation->set_rules('jumlah_biaya_masuk', 'jumlah_biaya_masuk', 'required');

        $jenis_pendaftaran = $this->input->post('jenis_pendaftaran', true);
        if ($jenis_pendaftaran !== null and $jenis_pendaftaran == 2) {
            $this->form_validation->set_rules('asal_pt', 'asal_pt', 'required');
            $this->form_validation->set_rules('asal_prodi', 'asal_prodi', 'required');
        }

        $jenis_pembiayaan = $this->input->post('jenis_pembiayaan', true);
        if ($jenis_pembiayaan !== null and $jenis_pembiayaan == 3) {
            $this->form_validation->set_rules('jenis_beasiswa', 'jenis_beasiswa', 'required');
        }

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/histori_form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $user = akses();
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
            $data1['getprodi'] = $kode_prodi;
            $data1['getsemester'] = $mulai_semester;
            $data1['nim'] = $nim;
            $data1['mahasiswa_id'] = $mahasiswa_id;

            // CEK APAKAH HISTORI PENDIDIKAN MAHASISWA TERSEBUT SEBELUMNYA SUDAH ADA DI DAFTAR MAHASISWA KELUAR
            $histori = $this->M_Mahasiswa->getHistori($mahasiswa_id)->result_array();
            foreach ($histori as $row) {
                $cek_keluar = $this->M_Keluar->getByNim($row['nim']);
                if ($cek_keluar == null) {
                    error('Anda tidak bisa menambahkan histori pendidikan baru jika histori pendidikan sebelumnya belum terdapat di mahasiswa keluar');
                    redirect("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
                }
            }
            // 

            $mahasiswa = $this->db->query("select m.*, a.foto from mahasiswa m 
            join account a on a.account_id = m.mahasiswa_id and a.status = 'on' 
            where m.mahasiswa_id = '$mahasiswa_id'")->row_array();

            // CEK APAKAH MAHASISWA TERSEBUT BETULAN ADA SESUAI DENGAN MAHASISWA ID
            if ($mahasiswa == null) {
                redirect('auth/logout');
            }

            $data = [
                'mahasiswa_id' => $mahasiswa_id,
                'nim' => htmlspecialchars($this->input->post('nim', true)),
                'jalur_pendaftaran' => htmlspecialchars($this->input->post('jalur_pendaftaran', true)),
                'jenis_pendaftaran' => htmlspecialchars($this->input->post('jenis_pendaftaran', true)),
                'tgl_masuk_kuliah' => htmlspecialchars($this->input->post('tgl_masuk_kuliah', true)),
                'mulai_semester' => $user['semester'],
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true)),
                'jenis_pembiayaan' => htmlspecialchars($this->input->post('jenis_pembiayaan', true)),
                'jenis_beasiswa' => htmlspecialchars($this->input->post('jenis_beasiswa', true)),
                'jumlah_biaya_masuk' => htmlspecialchars($this->input->post('jumlah_biaya_masuk', true)),
                'asal_pt' => htmlspecialchars($this->input->post('asal_pt', true)),
                'asal_prodi' => htmlspecialchars($this->input->post('asal_prodi', true))
            ];

            $cekAccount = $this->db->query('select * from account where username = "' . $data['nim'] . '"')->num_rows();
            if ($cekAccount > 0) :
                error('NIM telah digunakan di data akun');
                redirect('mahasiswa/histori_tambah');
            endif;

            $password = '123456';
            $account = [
                'account_id' => $data['mahasiswa_id'],
                'nama' => $mahasiswa['nama'],
                'username' => htmlspecialchars($this->input->post('nim', true)),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'email' => $mahasiswa['email'],
                'role' => 'mahasiswa',
                'foto' => $mahasiswa['foto'],
                'status' => 'on',
                'date_created' => time()
            ];

            $this->db->insert('mahasiswa_histori', $data);
            $this->db->insert('account', $account);

            success('Data anda sukses disimpan');
            redirect("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function histori_edit()
    {
        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $histori_id = $this->input->get('id', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;
        $data['histori_id'] = $histori_id;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form Edit Data Histori Mahasiswa";
        $data['kembali'] = base_url("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi'] = base_url("mahasiswa/histori_edit?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id&id=$histori_id");
        $data['user'] = akses();

        $data['data'] = $this->M_Mahasiswa->getHistoriDetail($histori_id)->row_array();

        $data['jalur_pendaftaran'] = $this->db->query('select * from jalur_pendaftaran where status = "on"')->result_array();
        $data['jenis_pendaftaran'] = $this->db->query('select * from jenis_pendaftaran where status = "on"')->result_array();
        $data['jenis_beasiswa'] = $this->db->query('select * from jenis_beasiswa')->result_array();
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['jenis_pembiayaan'] = $this->db->query('select * from jenis_pembiayaan')->result_array();
        $data['jenis_sekolah'] = $this->db->query('select * from jenis_sekolah')->result_array();

        $this->form_validation->set_rules('mulai_semester', 'mulai_semester', 'exact_length[5]');
        $this->form_validation->set_rules('jalur_pendaftaran', 'jalur_pendaftaran', 'required');
        $this->form_validation->set_rules('jenis_pendaftaran', 'jenis_pendaftaran', 'required');
        $this->form_validation->set_rules('tgl_masuk_kuliah', 'tgl_masuk_kuliah', 'required');
        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');
        $this->form_validation->set_rules('jenis_pembiayaan', 'jenis_pembiayaan', 'required');
        $this->form_validation->set_rules('jumlah_biaya_masuk', 'jumlah_biaya_masuk', 'required');

        $jenis_pendaftaran = $this->input->post('jenis_pendaftaran', true);
        if ($jenis_pendaftaran !== null and $jenis_pendaftaran == 2) {
            $this->form_validation->set_rules('asal_pt', 'asal_pt', 'required');
            $this->form_validation->set_rules('asal_prodi', 'asal_prodi', 'required');
        }

        $jenis_pembiayaan = $this->input->post('jenis_pembiayaan', true);
        if ($jenis_pembiayaan !== null and $jenis_pembiayaan == 3) {
            $this->form_validation->set_rules('jenis_beasiswa', 'jenis_beasiswa', 'required');
        }

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/histori_edit', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
            $histori_id = $this->input->get('id', TRUE);

            // $histori = $this->M_Mahasiswa->getHistoriDetail($histori_id)->row_array();

            $mahasiswa = $this->db->query("select m.*, a.foto from mahasiswa m 
            join account a on a.account_id = m.mahasiswa_id and a.status = 'on' 
            where m.mahasiswa_id = '$mahasiswa_id'")->row_array();

            if ($mahasiswa == null) {
                redirect('auth/logout');
            }

            $data = [
                'jalur_pendaftaran' => htmlspecialchars($this->input->post('jalur_pendaftaran', true)),
                'jenis_pendaftaran' => htmlspecialchars($this->input->post('jenis_pendaftaran', true)),
                'tgl_masuk_kuliah' => htmlspecialchars($this->input->post('tgl_masuk_kuliah', true)),
                // 'mulai_semester' => $histori['mulai_semester'],
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true)),
                'jenis_pembiayaan' => htmlspecialchars($this->input->post('jenis_pembiayaan', true)),
                'jenis_beasiswa' => htmlspecialchars($this->input->post('jenis_beasiswa', true)),
                'jumlah_biaya_masuk' => htmlspecialchars($this->input->post('jumlah_biaya_masuk', true)),
                'asal_pt' => htmlspecialchars($this->input->post('asal_pt', true)),
                'asal_prodi' => htmlspecialchars($this->input->post('asal_prodi', true))
            ];

            if ($data['jenis_pembiayaan'] != 3) :
                $data['jenis_beasiswa'] = '';
            endif;

            $this->db->set('jalur_pendaftaran', $data['jalur_pendaftaran']);
            $this->db->set('jenis_pendaftaran', $data['jenis_pendaftaran']);
            $this->db->set('tgl_masuk_kuliah', $data['tgl_masuk_kuliah']);
            // $this->db->set('mulai_semester', $data['mulai_semester']);
            $this->db->set('kode_prodi', $data['kode_prodi']);
            $this->db->set('jenis_pembiayaan', $data['jenis_pembiayaan']);
            $this->db->set('jenis_beasiswa', $data['jenis_beasiswa']);
            $this->db->set('jumlah_biaya_masuk', $data['jumlah_biaya_masuk']);
            $this->db->set('asal_prodi', $data['asal_prodi']);
            $this->db->set('asal_prodi', $data['asal_prodi']);
            $this->db->where('id', $histori_id);
            $this->db->update('mahasiswa_histori');

            success('Data anda sukses diperbaharui');
            redirect("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function histori_hapus()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $nim_aksi = $this->input->get('nim_aksi', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;
        $data['user'] = akses();

        $mahasiswa = $this->M_Mahasiswa->getByNimNew($nim_aksi);
        if (isset($mahasiswa['jenis_keluar'])) :
            error('Mahasiswa yang telah masuk ke data mahasiswa keluar tidak bisa dihapus riwayat histori pendidikannya');
            redirect('app');
        endif;

        $mahasiswa_histori = $this->M_Mahasiswa->getHistori($mahasiswa_id)->num_rows();
        if ($mahasiswa_histori < 2) :
            error('Silahkan hapus mahasiswa dari daftar mahasiswa');
            redirect('app');
        endif;

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('akm');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('biaya_history');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('biaya_ukt');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('h2h_tagihan');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('keluar');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('krs');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('krs_status');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('krs_tolak');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('nilai_transfer');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('pa');

        $this->db->where('username', $nim_aksi);
        $this->db->delete('account');

        $this->db->where('nim', $nim_aksi);
        $this->db->delete('mahasiswa_histori');

        activity_log("mahasiswa_histori", "hapus", $nim_aksi, 'dihapus pada periode ' . $data['user']['periode']);
        success('Data anda berhasil dihapus');
        redirect("mahasiswa/histori_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
    }

    public function transfer_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['status_mhs'] = $status_mhs;
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;

        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = "#";
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");

        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_profil/lihat/transfer', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function transfer_tambah()
    {
        $this->load->model('M_Mk');
        $this->load->model('M_Skala');

        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form Tambah Data Nilai Transfer Mahasiswa Pindahan";
        $data['kembali'] = base_url("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi'] = base_url("mahasiswa/transfer_tambah?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['user'] = akses();

        $data['mahasiswa'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, null, $nim);
        // PANGGIL DATA MATAKULIAH
        $kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $data['mahasiswa']['kode_prodi'] . '" and mulai_berlaku <= "' . $data['mahasiswa']['mulai_semester'] . '" order by mulai_berlaku DESC limit 1')->row_array();
        if (empty($kurikulum['kurikulum_id'])) :
            error('Silahkan input kurikulum terlebih dahulu sebelum membuat jadwal');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
        $data['mk'] = $this->M_Mk->getByKurikulum($kurikulum['kurikulum_id']);
        // 
        // PANGGIL DATA SKALA
        $skala_semester = $this->db->query('select skala.semester from skala where semester <= "' . $data['mahasiswa']['mulai_semester'] . '" order by semester DESC limit 1')->row_array();
        if (empty($skala_semester['semester'])) :
            error('Tidak tersedia skala nilai untuk mahasiswa ini');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
        $data['skala'] = $this->M_Skala->getBySemester($skala_semester['semester'])->result_array();
        // 
        $this->form_validation->set_rules('asal_kode_mk', 'asal_kode_mk', 'required');
        $this->form_validation->set_rules('asal_nama_mk', 'asal_nama_mk', 'required');
        $this->form_validation->set_rules('asal_sks', 'asal_sks', 'required');
        $this->form_validation->set_rules('asal_nilai_huruf', 'asal_nilai_huruf', 'required');
        $this->form_validation->set_rules('diakui_mk_id', 'diakui_mk_id', 'required');
        $this->form_validation->set_rules('diakui_nilai_angka', 'diakui_nilai_angka', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/transfer_form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);

            // CEK APAKAH MAHASISWA TERSEBUT BETULAN ADA SESUAI DENGAN MAHASISWA ID
            $mahasiswa = $this->M_Mahasiswa->getBasic($mahasiswa_id);
            if ($mahasiswa == null) {
                redirect('auth/logout');
            };
            // $nilai_angka = htmlspecialchars($this->input->post('diakui_nilai_angka', true));
            // $skala = $this->M_Skala->getby_nilai($data['mahasiswa']['mulai_semester'], $nilai_angka);

            $data_trf = [
                'nim' => $nim,
                'asal_kode_mk' => htmlspecialchars($this->input->post('asal_kode_mk', true)),
                'asal_nama_mk' => htmlspecialchars($this->input->post('asal_nama_mk', true)),
                'asal_sks' => htmlspecialchars($this->input->post('asal_sks', true)),
                'asal_nilai_huruf' => htmlspecialchars($this->input->post('asal_nilai_huruf', true)),
                'diakui_mk_id' => htmlspecialchars($this->input->post('diakui_mk_id', true)),
                // 'diakui_nilai_huruf' => htmlspecialchars($this->input->post('diakui_nilai_huruf', true))
                'diakui_nilai_angka' => htmlspecialchars($this->input->post('diakui_nilai_angka', true))
            ];

            // print_r($data_trf);
            // die();

            $this->db->insert('nilai_transfer', $data_trf);

            success('Data anda sukses disimpan');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function transfer_edit()
    {
        $this->load->model('M_Mk');
        $this->load->model('M_Skala');

        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $transfer_id = $this->input->get('id', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;
        $data['transfer_id'] = $transfer_id;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form Edit Data transfer Mahasiswa";
        $data['kembali'] = base_url("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi'] = base_url("mahasiswa/transfer_edit?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id&id=$transfer_id");
        $data['user'] = akses();

        $data['data'] = $this->M_Mahasiswa->gettransferDetail($transfer_id, $mahasiswa_id, $nim)->row_array();
        if (!empty($data['data']['aktivitas_id'])) :
            error('anda tidak berhak akses ini');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;

        $data['mahasiswa'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, null, $nim);
        // PANGGIL DATA MATAKULIAH
        $kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $data['mahasiswa']['kode_prodi'] . '" and mulai_berlaku <= "' . $data['mahasiswa']['mulai_semester'] . '" order by mulai_berlaku DESC limit 1')->row_array();
        if (empty($kurikulum['kurikulum_id'])) :
            error('Silahkan input kurikulum terlebih dahulu sebelum membuat jadwal');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
        $data['mk'] = $this->M_Mk->getByKurikulum($kurikulum['kurikulum_id']);
        // 
        // PANGGIL DATA SKALA
        $skala_semester = $this->db->query('select skala.semester from skala where semester <= "' . $data['mahasiswa']['mulai_semester'] . '" order by semester DESC limit 1')->row_array();
        if (empty($skala_semester['semester'])) :
            error('Tidak tersedia skala nilai untuk mahasiswa ini');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
        $data['skala'] = $this->M_Skala->getBySemester($skala_semester['semester'])->result_array();
        // 

        $this->form_validation->set_rules('asal_kode_mk', 'asal_kode_mk', 'required');
        $this->form_validation->set_rules('asal_nama_mk', 'asal_nama_mk', 'required');
        $this->form_validation->set_rules('asal_sks', 'asal_sks', 'required');
        $this->form_validation->set_rules('asal_nilai_huruf', 'asal_nilai_huruf', 'required');
        $this->form_validation->set_rules('diakui_mk_id', 'diakui_mk_id', 'required');
        $this->form_validation->set_rules('diakui_nilai_angka', 'diakui_nilai_angka', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/transfer_edit', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
            $transfer_id = $this->input->get('id', TRUE);

            // CEK APAKAH MAHASISWA TERSEBUT BETULAN ADA SESUAI DENGAN MAHASISWA ID
            $mahasiswa = $this->M_Mahasiswa->getBasic($mahasiswa_id);
            if ($mahasiswa == null) {
                redirect('auth/logout');
            }

            $data = [
                'asal_kode_mk' => htmlspecialchars($this->input->post('asal_kode_mk', true)),
                'asal_nama_mk' => htmlspecialchars($this->input->post('asal_nama_mk', true)),
                'asal_sks' => htmlspecialchars($this->input->post('asal_sks', true)),
                'asal_nilai_huruf' => htmlspecialchars($this->input->post('asal_nilai_huruf', true)),
                'diakui_mk_id' => htmlspecialchars($this->input->post('diakui_mk_id', true)),
                'diakui_nilai_angka' => htmlspecialchars($this->input->post('diakui_nilai_angka', true))
            ];

            $this->db->set('asal_kode_mk', $data['asal_kode_mk']);
            $this->db->set('asal_nama_mk', $data['asal_nama_mk']);
            $this->db->set('asal_sks', $data['asal_sks']);
            $this->db->set('asal_nilai_huruf', $data['asal_nilai_huruf']);
            $this->db->set('diakui_mk_id', $data['diakui_mk_id']);
            $this->db->set('diakui_nilai_angka', $data['diakui_nilai_angka']);
            $this->db->where('id', $transfer_id);
            $this->db->update('nilai_transfer');

            success('Data anda sukses diperbaharui');
            redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function transfer_hapus()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $transfer_id = $this->input->get('id', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('id', $transfer_id);
        $this->db->delete('nilai_transfer');

        activity_log("nilai_transfer", "hapus", $transfer_id, 'dihapus pada periode ' . $data['user']['periode']);
        success('Data anda berhasil dihapus');
        redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
    }

    public function transfer_import()
    {
        $this->load->model('M_Mk');
        $this->load->model('M_Skala');

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        // $data['getprodi'] = $kode_prodi;
        // $data['getsemester'] = $mulai_semester;
        // $data['nim'] = $nim;
        // $data['mahasiswa_id'] = $mahasiswa_id;
        $data['user'] = akses();

        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Import Data Nilai Transfer";
        $data['aksi'] = base_url("mahasiswa/transfer_import_form?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi_sukses'] = base_url("mahasiswa/transfer_import_action?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['gagal'] = "mahasiswa/transfer_import?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['kembali'] = base_url("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/transfer_import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function transfer_import_form()
    {
        $this->load->model('M_Mk');
        $this->load->model('M_Skala');

        $data = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        // $data['getprodi'] = $kode_prodi;
        // $data['getsemester'] = $mulai_semester;
        // $data['nim'] = $nim;
        // $data['mahasiswa_id'] = $mahasiswa_id;
        $data['user'] = akses();

        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Import Data";
        $data['aksi'] = base_url("mahasiswa/transfer_import_form?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['aksi_sukses'] = base_url("mahasiswa/transfer_import_action?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        $data['gagal'] = "mahasiswa/transfer_import?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['kembali'] = base_url("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");


        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;
            } else { // Jika proses upload gagal
                $data['upload_error'] = $upload['error'];
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/transfer_import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function transfer_import_action()
    {
        $this->load->model('M_Mk');
        $this->load->model('M_Skala');

        $data = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        // $data['getprodi'] = $kode_prodi;
        // $data['getsemester'] = $mulai_semester;
        // $data['nim'] = $nim;
        // $data['mahasiswa_id'] = $mahasiswa_id;
        $data['user'] = akses();

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();

        $numrow = 1;
        $kode_prodi = null;
        $kurikulum_id = null;
        foreach ($sheet as $row) {
            if ($numrow > 1) {
                // if ($kode_prodi != $row['H']) {
                // $kurikulum = $this->M_Kurikulum->get_kurikulum($row['H']);
                // $kurikulum_id =  $kurikulum['kurikulum_id'];
                // // }
                // $mk = $this->M_Mk->getByKodeMK($row['A'], $kurikulum_id);
                // $ruang = $this->M_Ruang->getByNama($row['D']);

                $cek_nim = $this->M_Mahasiswa->getByNimNew($nim);
                $asal_prodi = $cek_nim['kode_prodi'];
                $mulai_berlaku = $cek_nim['mulai_semester'];

                $kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $asal_prodi  . '" and mulai_berlaku <= "' . $mulai_berlaku . '" order by mulai_berlaku DESC limit 1')->row_array();
                if ($kurikulum) {
                    $cek_kode_mk = $this->M_Mk->getByKodeMK($row['F'], $kurikulum['kurikulum_id']);
                }

                array_push($data, array(
                    'nim' => $row['A'],
                    'asal_kode_mk' => $row['B'],
                    'asal_nama_mk' => $row['C'],
                    'asal_sks' => $row['D'],
                    'asal_nilai_huruf' => $row['E'],
                    'diakui_mk_id' => $cek_kode_mk['mk_id'],
                    'diakui_nilai_angka' => $row['G']
                ));
            }
            $numrow++;
            // $kode_prodi = $row['H'];
        }

        function myFilter1($var)
        {
            return ($var['diakui_mk_id'] !== NULL && $var['diakui_mk_id'] !== FALSE && $var['diakui_mk_id'] !== "");
        }

        $data = array_filter($data, 'myFilter1');
        $this->M_Mahasiswa->insert_multiple($data, 'nilai_transfer');

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("mahasiswa/transfer_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
    }


    public function krs_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['status_mhs'] = $status_mhs;
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;
        $data['table'] = "Kartu Rencana Studi (KRS)";

        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = "#";
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");

        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");



        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['khssemester'] = $this->M_Khs->getsemester($nim);
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();


        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/krs_lihat', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function khs_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['status_mhs'] = $status_mhs;
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;
        $data['table'] = "Kartu Hasil Studi (KHS)";
        $data['action'] = "mahasiswa/khs_lihat?" . $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = "#";
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");

        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['khssemester'] = $this->M_Khs->getsemester($nim);
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        $this->form_validation->set_rules('tes', 'tes', 'required');

        if ($this->form_validation->run() == false) :
            // $this->load->view('admin/templates/header', $data);
            // $this->load->view('admin/module/mhs_khs/index', $data);
            // $this->load->view('admin/templates/footer', $data);
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/khs_lihat', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
                error('Anda tidak diperkenankan menggunakan fitur ini');
                redirect("mahasiswa/khs_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
            endif;

            $nilai_angka = $this->input->post('nilai_angka');
            $krs_id = $this->input->post('krs_id');

            if (!empty($krs_id)) :
                for ($i = 0; $i < count($krs_id); $i++) {
                    $this->db->set('nilai_angka', $nilai_angka[$i]);
                    $this->db->where('krs_id', $krs_id[$i]);
                    $this->db->where('nim', $nim);
                    $this->db->update('krs');
                }

                activity_log("khs", "update", $nim, '');
            endif;
            success('Data anda berhasil diperbaharui');
            redirect("mahasiswa/khs_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function akm_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['status_mhs'] = $status_mhs;
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;
        $data['table'] = "Aktifitas Kuliah Mahasiswa (AKM)";
        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['action'] = "mahasiswa/akm_lihat?$variabel";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = "#";
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");
        $data['aksi_bayar'] = base_url("mahasiswa/bayar_lihat?$variabel");

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['akm'] = $this->M_Akm->get($nim);
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        $this->form_validation->set_rules('status_akm', 'status_akm', 'required');
        $this->form_validation->set_rules('semester', 'semester', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/akm_lihat', $data);
            $this->load->view('admin/templates/footer', $data);
        // $this->load->view('admin/templates/header', $data);
        // $this->load->view('admin/module/akm/index', $data);
        // $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $data['nim'] = $nim;
            $data['mahasiswa_id'] = $mahasiswa_id;

            if ($data['user']['role'] == 'prodi') :
                error('Anda tidak diperkenankan menggunakan fitur ini');
                redirect("mahasiswa/akm_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
            endif;

            $status_akm = htmlspecialchars($this->input->post('status_akm', true));
            $semester = htmlspecialchars($this->input->post('semester', true));

            $cek = $this->db->query('select * from akm where nim = ' . $nim . ' and semester = ' . $semester)->num_rows();

            if ($cek > 0) :
                $this->db->set('status_akm', $status_akm);
                $this->db->where('semester', $semester);
                $this->db->where('nim', $nim);
                $this->db->update('akm');
            else :
                $data = [
                    'nim' => $nim,
                    'status_akm' => $status_akm,
                    'semester' => $semester
                ];

                $this->db->insert('akm', $data);
            endif;

            activity_log("akm", "update", $nim, 'merubah menjadi ' . $status_akm . ' pada periode ' . $semester);
            success('Data anda berhasil diperbaharui');
            redirect("mahasiswa/akm_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
        endif;
    }

    public function bayar_lihat()
    {
        $data['user'] = akses();
        $url = '';
        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $status_mhs = $this->input->get('status_mhs', TRUE);
            $data['status_mhs'] = $status_mhs;
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $url = "kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&";
        endif;
        $nim = $this->input->get('nim', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $data['nim'] = $nim;
        $data['mahasiswa_id'] = $mahasiswa_id;

        if ($data['user']['role'] == 'superadmin' or $data['user']['role'] == 'akademik' or $data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $data['title'] = "Mahasiswa";
        elseif ($data['user']['role'] == 'dosen') :
            $data['title'] = "Penasehat Akademik";
        endif;
        $data['table'] = "Aktifitas Kuliah Mahasiswa (AKM)";
        $variabel = $url . "nim=$nim&mahasiswa_id=$mahasiswa_id";
        $data['action'] = "mahasiswa/bayar_lihat?$variabel";
        $data['aksi_detail'] = base_url("mahasiswa/view/$mahasiswa_id?" . $url . "nim=$nim");
        $data['aksi_histori'] = base_url("mahasiswa/histori_lihat?$variabel");
        $data['aksi_transfer'] = base_url("mahasiswa/transfer_lihat?$variabel");
        $data['aksi_krs'] = base_url("mahasiswa/krs_lihat?$variabel");
        $data['aksi_nilai'] = base_url("mahasiswa/khs_lihat?$variabel");
        $data['aksi_akm'] = base_url("mahasiswa/akm_lihat?$variabel");
        $data['aksi_prestasi'] = base_url("mahasiswa/prestasi_lihat?$variabel");
        $data['aksi_transkip'] = base_url("mahasiswa/transkip_lihat?$variabel");
        $data['aksi_km'] = base_url("mahasiswa/km_lihat?$variabel");
        $data['aksi_bayar'] = '#';

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($mahasiswa_id, $data['user']['semester'], $nim);
        $data['bayar'] = $this->M_Bayar->history($nim);
        $data['transfer'] = $this->M_Nilai->get_nilaiTransfer($nim, $data['data']['mulai_semester'])->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/bayar_lihat', $data);
        $this->load->view('admin/templates/footer', $data);
        // $this->load->view('admin/templates/header', $data);
        // $this->load->view('admin/module/akm/index', $data);
        // $this->load->view('admin/templates/footer', $data);

    }

    public function hapus_krs()
    {
        $krs_id = $this->input->get('krs_id', TRUE);
        $mahasiswa_id = $this->input->get('mahasiswa_id', TRUE);
        $nim = $this->input->get('nim', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $dosen = $this->input->get('dosen', TRUE);
        $data['status_mhs'] = $status_mhs;

        if ($dosen == 'NILAI KONVERSI') :
            $this->db->where('id', $krs_id);
            $this->db->delete('nilai_transfer');
        else :
            $this->db->where('krs_id', $krs_id);
            $this->db->delete('krs');
        endif;
        activity_log("krs", "delete", $nim, '');
        success('Data anda berhasil dihapus');
        redirect("mahasiswa/krs_lihat?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id");
    }

    public function form()
    {
        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemeser'] = $mulai_semester;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form Tambah Data Mahasiswa";
        $data['action'] = "mahasiswa/form?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester;
        $data['user'] = akses();

        $data['prodi'] = $this->M_Prodi->get_on();
        $data['agama'] = $this->db->query('select * from agama')->result_array();
        $data['jalur_pendaftaran'] = $this->db->query('select * from jalur_pendaftaran where status = "on"')->result_array();
        $data['jenis_pendaftaran'] = $this->db->query('select * from jenis_pendaftaran where status = "on"')->result_array();
        $data['jenis_tinggal'] = $this->db->query('select * from jenis_tinggal')->result_array();
        $data['alat_transportasi'] = $this->db->query('select * from alat_transportasi where status = "on"')->result_array();
        $data['pendidikan'] = $this->db->query('select * from pendidikan where status = "on"')->result_array();
        $data['pekerjaan'] = $this->db->query('select * from pekerjaan')->result_array();
        $data['penghasilan'] = $this->db->query('select * from penghasilan where status = "on"')->result_array();
        $data['jenis_pembiayaan'] = $this->db->query('select * from jenis_pembiayaan')->result_array();
        $data['jenis_beasiswa'] = $this->db->query('select * from jenis_beasiswa')->result_array();
        $data['jenis_sekolah'] = $this->db->query('select * from jenis_sekolah')->result_array();
        $data['kecamatan'] = $this->db->query('select * from data_wilayah')->result_array();
        $data['kewarganegaraan'] = $this->db->query('select * from kewarganegaraan')->result_array();

        $this->form_validation->set_rules('nim', 'nim', 'required|trim|is_unique[mahasiswa.nim]', [
            'is_unique' => 'NIM mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nik', 'nik', 'required|exact_length[16]|trim|is_unique[mahasiswa.nik]', [
            'is_unique' => 'nik mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nisn', 'nisn', 'required|exact_length[10]|trim|is_unique[mahasiswa.nisn]', [
            'is_unique' => 'nisn mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('npwp', 'npwp', 'exact_length[15]|trim|is_unique[mahasiswa.npwp]', [
            'is_unique' => 'npwp mahasiswa sudah terdaftar!',
        ]);

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('tmpt_lahir', 'tmpt_lahir', 'required');
        $this->form_validation->set_rules('tgl_lahir', 'tgl_lahir', 'required');
        $this->form_validation->set_rules('jenis_kelamin', 'jenis_kelamin', 'required');
        $this->form_validation->set_rules('jalur_pendaftaran', 'jalur_pendaftaran', 'required');
        $this->form_validation->set_rules('jenis_pendaftaran', 'jenis_pendaftaran', 'required');
        $this->form_validation->set_rules('tgl_masuk_kuliah', 'tgl_masuk_kuliah', 'required');
        $this->form_validation->set_rules('kps', 'kps', 'required');
        $this->form_validation->set_rules('ibu_nama', 'ibu_nama', 'required');
        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');
        $this->form_validation->set_rules('jumlah_biaya_masuk', 'jumlah_biaya_masuk', 'required');
        $this->form_validation->set_rules('jenis_pembiayaan', 'jenis_pembiayaan', 'required');
        // $this->form_validation->set_rules('nik', 'NIK', 'required|exact_length[16]');
        $this->form_validation->set_rules('ayah_nik', 'ayah_NIK', 'exact_length[16]');
        $this->form_validation->set_rules('ibu_nik', 'ibu_NIK', 'exact_length[16]');
        // $this->form_validation->set_rules('nisn', 'nisn', 'required|exact_length[10]');
        // $this->form_validation->set_rules('npwp', 'npwp', 'exact_length[15]');
        $this->form_validation->set_rules('mulai_semester', 'mulai_semester', 'exact_length[5]');
        $this->form_validation->set_rules('rt', 'rt', 'max_length[3]');
        $this->form_validation->set_rules('rw', 'rw', 'max_length[3]');
        $this->form_validation->set_rules('kode_pos', 'kode_pos', 'exact_length[5]');

        $jenis_pembiayaan = $this->input->post('jenis_pembiayaan', true);
        if ($jenis_pembiayaan !== null and $jenis_pembiayaan == 3) {
            $this->form_validation->set_rules('jenis_beasiswa', 'jenis_beasiswa', 'required');
        }

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $data1['getprodi'] = $kode_prodi;
            $data1['getsemeser'] = $mulai_semester;

            $uniqid = uniqid();
            $password = '123456';
            $data = [
                'mahasiswa_id' => $uniqid,
                'nim' => htmlspecialchars($this->input->post('nim', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'tmpt_lahir' => htmlspecialchars($this->input->post('tmpt_lahir', true)),
                'tgl_lahir' => htmlspecialchars($this->input->post('tgl_lahir', true)),
                'jenis_kelamin' => htmlspecialchars($this->input->post('jenis_kelamin', true)),
                'nik' => htmlspecialchars($this->input->post('nik', true)),
                'agama' => htmlspecialchars($this->input->post('agama', true)),
                'nisn' => htmlspecialchars($this->input->post('nisn', true)),
                'jalur_pendaftaran' => htmlspecialchars($this->input->post('jalur_pendaftaran', true)),
                'npwp' => htmlspecialchars($this->input->post('npwp', true)),
                'kewarganegaraan' => htmlspecialchars($this->input->post('kewarganegaraan', true)),
                'jenis_pendaftaran' => htmlspecialchars($this->input->post('jenis_pendaftaran', true)),
                'tgl_masuk_kuliah' => htmlspecialchars($this->input->post('tgl_masuk_kuliah', true)),
                'mulai_semester' => htmlspecialchars($this->input->post('mulai_semester', true)),
                'jalan' => htmlspecialchars($this->input->post('jalan', true)),
                'rt' => htmlspecialchars($this->input->post('rt', true)),
                'rw' => htmlspecialchars($this->input->post('rw', true)),
                'nama_dusun' => htmlspecialchars($this->input->post('nama_dusun', true)),
                'kelurahan' => htmlspecialchars($this->input->post('kelurahan', true)),
                'kecamatan' => htmlspecialchars($this->input->post('kecamatan', true)),
                'kode_pos' => htmlspecialchars($this->input->post('kode_pos', true)),
                'jenis_tinggal' => htmlspecialchars($this->input->post('jenis_tinggal', true)),
                'alat_transportasi' => htmlspecialchars($this->input->post('alat_transportasi', true)),
                'telp_rumah' => htmlspecialchars($this->input->post('telp_rumah', true)),
                'no_hp' => htmlspecialchars($this->input->post('no_hp', true)),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'kps' => htmlspecialchars($this->input->post('kps', true)),
                'no_kps' => htmlspecialchars($this->input->post('no_kps', true)),
                'ayah_nik' => htmlspecialchars($this->input->post('ayah_nik', true)),
                'ayah_nama' => htmlspecialchars($this->input->post('ayah_nama', true)),
                'ayah_tgl_lahir' => htmlspecialchars($this->input->post('ayah_tgl_lahir', true)),
                'ayah_pendidikan' => htmlspecialchars($this->input->post('ayah_pendidikan', true)),
                'ayah_pekerjaan' => htmlspecialchars($this->input->post('ayah_pekerjaan', true)),
                'ayah_penghasilan' => htmlspecialchars($this->input->post('ayah_penghasilan', true)),
                'ibu_nik' => htmlspecialchars($this->input->post('ibu_nik', true)),
                'ibu_nama' => htmlspecialchars($this->input->post('ibu_nama', true)),
                'ibu_tgl_lahir' => htmlspecialchars($this->input->post('ibu_tgl_lahir', true)),
                'ibu_pendidikan' => htmlspecialchars($this->input->post('ibu_pendidikan', true)),
                'ibu_pekerjaan' => htmlspecialchars($this->input->post('ibu_pekerjaan', true)),
                'ibu_penghasilan' => htmlspecialchars($this->input->post('ibu_penghasilan', true)),
                'wali_nama' => htmlspecialchars($this->input->post('wali_nama', true)),
                'wali_tgl_lahir' => htmlspecialchars($this->input->post('wali_tgl_lahir', true)),
                'wali_pendidikan' => htmlspecialchars($this->input->post('wali_pendidikan', true)),
                'wali_pekerjaan' => htmlspecialchars($this->input->post('wali_pekerjaan', true)),
                'wali_penghasilan' => htmlspecialchars($this->input->post('wali_penghasilan', true)),
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true)),
                'jenis_pembiayaan' => htmlspecialchars($this->input->post('jenis_pembiayaan', true)),
                'jumlah_biaya_masuk' => htmlspecialchars($this->input->post('jumlah_biaya_masuk', true)),
                'sks_diakui' => htmlspecialchars($this->input->post('sks_diakui', true)),
                'asal_pt' => htmlspecialchars($this->input->post('asal_pt', true)),
                'asal_prodi' => htmlspecialchars($this->input->post('asal_prodi', true))
            ];
            $data['npwp'] = str_replace(["-", "."], "", $data['npwp']);

            if ($data['kps'] == 1 and empty($data['no_kps'])) :
                error('No KPS wajib diisi apabila mahasiswa penerima KPS');
                redirect('mahasiswa/form');
            endif;

            $cekAccount = $this->db->query('select * from account where username = "' . $data['nim'] . '"')->num_rows();
            if ($cekAccount > 0) :
                error('NIM telah digunakan di data account');
                redirect('mahasiswa/form');
            endif;


            $mh = [
                'mahasiswa_id' => $uniqid,
                'nim' => htmlspecialchars($this->input->post('nim', true)),
                'jalur_pendaftaran' => htmlspecialchars($this->input->post('jalur_pendaftaran', true)),
                'jenis_pendaftaran' => htmlspecialchars($this->input->post('jenis_pendaftaran', true)),
                'tgl_masuk_kuliah' => htmlspecialchars($this->input->post('tgl_masuk_kuliah', true)),
                'mulai_semester' => htmlspecialchars($this->input->post('mulai_semester', true)),
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true)),
                'jenis_pembiayaan' => htmlspecialchars($this->input->post('jenis_pembiayaan', true)),
                'jenis_beasiswa' => htmlspecialchars($this->input->post('jenis_beasiswa', true)),
                'jumlah_biaya_masuk' => htmlspecialchars($this->input->post('jumlah_biaya_masuk', true)),
                'sks_diakui' => htmlspecialchars($this->input->post('sks_diakui', true)),
                'asal_pt' => htmlspecialchars($this->input->post('asal_pt', true)),
                'asal_prodi' => htmlspecialchars($this->input->post('asal_prodi', true))
            ];

            $account = [
                'account_id' => $uniqid,
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('nim', true)),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'role' => 'mahasiswa',
                // 'status' => $status,
                'date_created' => time()
            ];

            $ms = [
                'nim' => $uniqid,
                'sekolah_jenis' => htmlspecialchars($this->input->post('sekolah_jenis', true)),
                'sekolah_nama' => htmlspecialchars($this->input->post('sekolah_nama', true)),
                'sekolah_alamat' => htmlspecialchars($this->input->post('sekolah_alamat', true)),
                'sekolah_kontak' => htmlspecialchars($this->input->post('sekolah_kontak', true)),
                'sekolah_kecamatan' => htmlspecialchars($this->input->post('sekolah_kecamatan', true))
            ];

            $cek = $this->db->query("SELECT * FROM `mahasiswa` WHERE nik = '$data[nik]' OR (nama='$data[nama]' AND ibu_nama='$data[ibu_nama]')")->num_rows();
            if ($cek >= 1) {
                error('data dengan nama,nama ibu, atau nik sudah ada. silahkan tambahkan histori pendidikan');
                redirect('mahasiswa');
            }

            $this->db->insert('mahasiswa', $data);
            $this->db->insert('mahasiswa_histori', $mh);
            $this->db->insert('account', $account);
            $this->db->insert('mahasiswa_sekolah', $ms);

            success('Data anda sukses disimpan');
            redirect('mahasiswa/index?kode_prodi=' . $data1['getprodi'] . '&mulai_semester=' . $data1['getsemeser']);
        endif;
    }

    public function edit($id = null)
    {
        if ($this->session->userdata('role') != 'superadmin' and $this->session->userdata('role') != 'akademik') :
            error('Anda tidak diperkenankan menggunakan fitur ini');
            redirect('app');
        endif;

        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $nim = $this->input->get('nim', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['nim'] = $nim;

        $data['title'] = "Mahasiswa";
        $data['form'] = "Form edit informasi umum mahasiswa";
        $data['action'] = "mahasiswa/edit/" . $id . "?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&nim=" . $nim;
        $data['back'] = "mahasiswa/view/" . $id . "?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&nim=" . $nim;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['data'] = $this->M_Mahasiswa->getById($id, $nim);
        if (empty($data['data'])) :
            error('Data yang anda cari tidak ditemukan');
            redirect('mahasiswa');
        endif;

        $data['prodi'] = $this->M_Prodi->get_on();
        $data['agama'] = $this->db->query('select * from agama')->result_array();
        // $data['jalur_pendaftaran'] = $this->db->query('select * from jalur_pendaftaran where status = "on"')->result_array();
        // $data['jenis_pendaftaran'] = $this->db->query('select * from jenis_pendaftaran where status = "on"')->result_array();
        $data['jenis_tinggal'] = $this->db->query('select * from jenis_tinggal')->result_array();
        $data['alat_transportasi'] = $this->db->query('select * from alat_transportasi where status = "on"')->result_array();
        $data['pendidikan'] = $this->db->query('select * from pendidikan where status = "on"')->result_array();
        $data['pekerjaan'] = $this->db->query('select * from pekerjaan')->result_array();
        $data['penghasilan'] = $this->db->query('select * from penghasilan where status = "on"')->result_array();
        // $data['jenis_pembiayaan'] = $this->db->query('select * from jenis_pembiayaan')->result_array();
        $data['kecamatan'] = $this->db->query('select * from data_wilayah')->result_array();
        $data['kewarganegaraan'] = $this->db->query('select * from kewarganegaraan')->result_array();
        $data['jenis_sekolah'] = $this->db->query('select * from jenis_sekolah')->result_array();

        $this->form_validation->set_rules('nik', 'nik', 'required|exact_length[16]|trim|is_unique[mahasiswa.nik]', [
            'is_unique' => 'nik mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nisn', 'nisn', 'required|exact_length[10]|trim|is_unique[mahasiswa.nisn]', [
            'is_unique' => 'nisn mahasiswa sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('npwp', 'npwp', 'exact_length[15]|trim|is_unique[mahasiswa.npwp]', [
            'is_unique' => 'npwp mahasiswa sudah terdaftar!',
        ]);

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('tmpt_lahir', 'tmpt_lahir', 'required');
        $this->form_validation->set_rules('tgl_lahir', 'tgl_lahir', 'required');
        $this->form_validation->set_rules('jenis_kelamin', 'jenis_kelamin', 'required');
        $this->form_validation->set_rules('kps', 'kps', 'required');
        $this->form_validation->set_rules('ibu_nama', 'ibu_nama', 'required');
        $this->form_validation->set_rules('ayah_nik', 'ayah_NIK', 'exact_length[16]');
        $this->form_validation->set_rules('ibu_nik', 'ibu_NIK', 'exact_length[16]');
        $this->form_validation->set_rules('rt', 'rt', 'max_length[3]');
        $this->form_validation->set_rules('rw', 'rw', 'max_length[3]');
        $this->form_validation->set_rules('kode_pos', 'kode_pos', 'exact_length[5]');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mahasiswa/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
            $mulai_semester = $this->input->get('mulai_semester', TRUE);
            $nim = $this->input->get('nim', TRUE);
            $mahasiswa_id = $this->uri->segment(3);
            $data['mahasiswa'] = $this->M_Mahasiswa->getById($mahasiswa_id, $nim);
            $data['getprodi'] = $kode_prodi;
            $data['getsemester'] = $mulai_semester;
            $data['nim'] = $nim;

            $nama = htmlspecialchars($this->input->post('nama', true));
            $tmpt_lahir = htmlspecialchars($this->input->post('tmpt_lahir', true));
            $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir', true));
            $jenis_kelamin = htmlspecialchars($this->input->post('jenis_kelamin', true));
            $nik = htmlspecialchars($this->input->post('nik', true));
            $agama = htmlspecialchars($this->input->post('agama', true));
            $nisn = htmlspecialchars($this->input->post('nisn', true));
            $npwp = htmlspecialchars($this->input->post('npwp', true));
            $npwp = str_replace(["-", "."], "", $npwp);
            if (empty($npwp)) :
                $npwp = null;
            endif;
            $kewarganegaraan = htmlspecialchars($this->input->post('kewarganegaraan', true));
            $jalan = htmlspecialchars($this->input->post('jalan', true));
            $rt = htmlspecialchars($this->input->post('rt', true));
            $rw = htmlspecialchars($this->input->post('rw', true));
            $nama_dusun = htmlspecialchars($this->input->post('nama_dusun', true));
            $kelurahan = htmlspecialchars($this->input->post('kelurahan', true));
            $kecamatan = htmlspecialchars($this->input->post('kecamatan', true));
            $kode_pos = htmlspecialchars($this->input->post('kode_pos', true));
            $jenis_tinggal = htmlspecialchars($this->input->post('jenis_tinggal', true));
            $alat_transportasi = htmlspecialchars($this->input->post('alat_transportasi', true));
            $telp_rumah = htmlspecialchars($this->input->post('telp_rumah', true));
            $no_hp = htmlspecialchars($this->input->post('no_hp', true));
            $email = htmlspecialchars($this->input->post('email', true));
            $kps = htmlspecialchars($this->input->post('kps', true));
            $no_kps = htmlspecialchars($this->input->post('no_kps', true));
            $ayah_nik = htmlspecialchars($this->input->post('ayah_nik', true));
            $ayah_nama = htmlspecialchars($this->input->post('ayah_nama', true));
            $ayah_tgl_lahir = htmlspecialchars($this->input->post('ayah_tgl_lahir', true));
            $ayah_pendidikan = htmlspecialchars($this->input->post('ayah_pendidikan', true));
            $ayah_pekerjaan = htmlspecialchars($this->input->post('ayah_pekerjaan', true));
            $ayah_penghasilan = htmlspecialchars($this->input->post('ayah_penghasilan', true));
            $ibu_nik = htmlspecialchars($this->input->post('ibu_nik', true));
            $ibu_nama = htmlspecialchars($this->input->post('ibu_nama', true));
            $ibu_tgl_lahir = htmlspecialchars($this->input->post('ibu_tgl_lahir', true));
            $ibu_pendidikan = htmlspecialchars($this->input->post('ibu_pendidikan', true));
            $ibu_pekerjaan = htmlspecialchars($this->input->post('ibu_pekerjaan', true));
            $ibu_penghasilan = htmlspecialchars($this->input->post('ibu_penghasilan', true));
            $wali_nama = htmlspecialchars($this->input->post('wali_nama', true));
            $wali_tgl_lahir = htmlspecialchars($this->input->post('wali_tgl_lahir', true));
            $wali_pendidikan = htmlspecialchars($this->input->post('wali_pendidikan', true));
            $wali_pekerjaan = htmlspecialchars($this->input->post('wali_pekerjaan', true));
            $wali_penghasilan = htmlspecialchars($this->input->post('wali_penghasilan', true));
            $sekolah_jenis = htmlspecialchars($this->input->post('sekolah_jenis', true));
            $sekolah_nama = htmlspecialchars($this->input->post('sekolah_nama', true));
            $sekolah_alamat = htmlspecialchars($this->input->post('sekolah_alamat', true));
            $sekolah_kontak = htmlspecialchars($this->input->post('sekolah_kontak', true));
            $sekolah_kecamatan = htmlspecialchars($this->input->post('sekolah_kecamatan', true));

            if ($kps == 1 and empty($no_kps)) :
                error('No KPS wajib diisi apabila mahasiswa penerima KPS');
                redirect('mahasiswa/edit/' . $mahasiswa_id . '?kode_prodi=' . $data['getprodi'] . '&mulai_semester=' . $data['getsemester']);
            endif;

            $this->db->set('nama', $nama);
            $this->db->set('username', $nim);
            $this->db->set('email', $email);
            $this->db->where('account_id', $mahasiswa_id);
            $this->db->update('account');

            $this->db->set('nama', $nama);
            $this->db->set('tmpt_lahir', $tmpt_lahir);
            $this->db->set('tgl_lahir', $tgl_lahir);
            $this->db->set('jenis_kelamin', $jenis_kelamin);
            $this->db->set('nik', $nik);
            $this->db->set('agama', $agama);
            $this->db->set('nisn', $nisn);
            $this->db->set('npwp', $npwp);
            $this->db->set('kewarganegaraan', $kewarganegaraan);
            $this->db->set('jalan', $jalan);
            $this->db->set('rt', $rt);
            $this->db->set('rw', $rw);
            $this->db->set('nama_dusun', $nama_dusun);
            $this->db->set('kelurahan', $kelurahan);
            $this->db->set('kecamatan', $kecamatan);
            $this->db->set('kode_pos', $kode_pos);
            $this->db->set('jenis_tinggal', $jenis_tinggal);
            $this->db->set('alat_transportasi', $alat_transportasi);
            $this->db->set('telp_rumah', $telp_rumah);
            $this->db->set('no_hp', $no_hp);
            $this->db->set('email', $email);
            $this->db->set('kps', $kps);
            $this->db->set('no_kps', $no_kps);
            $this->db->set('ayah_nik', $ayah_nik);
            $this->db->set('ayah_nama', $ayah_nama);
            $this->db->set('ayah_tgl_lahir', $ayah_tgl_lahir);
            $this->db->set('ayah_pendidikan', $ayah_pendidikan);
            $this->db->set('ayah_pekerjaan', $ayah_pekerjaan);
            $this->db->set('ayah_penghasilan', $ayah_penghasilan);
            $this->db->set('ibu_nik', $ibu_nik);
            $this->db->set('ibu_nama', $ibu_nama);
            $this->db->set('ibu_tgl_lahir', $ibu_tgl_lahir);
            $this->db->set('ibu_pendidikan', $ibu_pendidikan);
            $this->db->set('ibu_pekerjaan', $ibu_pekerjaan);
            $this->db->set('ibu_penghasilan', $ibu_penghasilan);
            $this->db->set('wali_nama', $wali_nama);
            $this->db->set('wali_tgl_lahir', $wali_tgl_lahir);
            $this->db->set('wali_pendidikan', $wali_pendidikan);
            $this->db->set('wali_pekerjaan', $wali_pekerjaan);
            $this->db->set('wali_penghasilan', $wali_penghasilan);
            $this->db->where('mahasiswa_id', $mahasiswa_id);
            $this->db->update('mahasiswa');

            if (empty($data['mahasiswa']['mahasiswa_id_ms'])) {
                $ms = [
                    'mahasiswa_id' => $mahasiswa_id,
                    'sekolah_jenis' => $sekolah_jenis,
                    'sekolah_nama' => $sekolah_nama,
                    'sekolah_alamat' => $sekolah_alamat,
                    'sekolah_kontak' => $sekolah_kontak,
                    'sekolah_kecamatan' => $sekolah_kecamatan
                ];
                $this->db->insert('mahasiswa_sekolah', $ms);
            } else {
                $this->db->set('sekolah_jenis', $sekolah_jenis);
                $this->db->set('sekolah_nama', $sekolah_nama);
                $this->db->set('sekolah_alamat', $sekolah_alamat);
                $this->db->set('sekolah_kontak', $sekolah_kontak);
                $this->db->set('sekolah_kecamatan', $sekolah_kecamatan);
                $this->db->where('mahasiswa_id', $mahasiswa_id);
                $this->db->update('mahasiswa_sekolah');
            }

            success('Data anda berhasil diupdate');
            redirect('mahasiswa/edit/' . $mahasiswa_id . '?kode_prodi=' . $data['getprodi'] . '&mulai_semester=' . $data['getsemester'] . '&nim=' . $nim);
        }
    }

    public function hapus($id)
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $nim = $this->input->get('nim', TRUE);

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $mahasiswa = $this->M_Mahasiswa->getById($id, $nim);
        if ($mahasiswa == null) :
            error('tidak ada data mahasiswa yang anda maksud');
            redirect('mahasiswa');
        endif;

        $account = $this->M_Account->getById($id, $nim);
        $old_file = $account['foto'];
        if ($old_file) :
            unlink(FCPATH . 'assets/profile/' . $old_file);
        endif;

        activity_log("mahasiswa", "delete", $mahasiswa['nim'], 'dihapus pada periode ' . $data['user']['semester']);

        $this->db->where('mahasiswa_id', $mahasiswa['mahasiswa_id']);
        $this->db->delete('mahasiswa_sekolah');

        $this->db->where('account_id', $mahasiswa['mahasiswa_id']);
        $this->db->delete('account');

        $this->db->where('mahasiswa_id', $mahasiswa['mahasiswa_id']);
        $this->db->delete('mahasiswa_histori');

        $this->db->where('mahasiswa_id', $mahasiswa['mahasiswa_id']);
        $this->db->delete('mahasiswa');
        success('Data anda berhasil dihapus');
        redirect('mahasiswa/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '&status_mhs=' . $status_mhs);
    }

    public function import()
    {
        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;
            } else { // Jika proses upload gagal
                $data['upload_error'] = $upload['error'];
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path); // Load file yang tadi diupload ke folder tmp
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();
        $data_account = array();
        $data_sekolah = array();
        $data_histori = array();

        // $data1 = array();
        // $data_account1 = array();

        $numrow = 1;
        $uniqid = "";
        $password = "";
        $date_created = "";
        $role = "";
        foreach ($sheet as $row) {
            // Cek $numrow apakah lebih dari 1
            // Artinya karena baris pertama adalah nama-nama kolom
            // Jadi dilewat saja, tidak usah diimport
            if ($numrow > 1) {
                // $cek_nim = $this->db->query('select * from mahasiswa where nim = ' . $row['A'])->num_rows();
                // if ($cek_nim == '1') :
                //     $a = $data1;
                //     $b = $data_account1;
                // else :
                //     $a = $data;
                //     $b = $data_account;
                // endif;
                $kps = $row['AA'];

                if ($row['A'] != "") :
                    $uniqid = uniqid();
                    $password = '123456';
                    $password = password_hash($password, PASSWORD_DEFAULT);
                    $kps = '"' . $row['AA'] . '"';
                    $date_created = time();
                    $role = 'mahasiswa';
                endif;

                $nama = $row['B'];
                if ($nama !== null) {
                    $nama = ucwords(strtolower($nama));
                }

                // Kita push (add) array data ke variabel data
                array_push($data, array(
                    'mahasiswa_id' => $uniqid,
                    'nama' => $nama,
                    'tmpt_lahir' => $row['C'],
                    'tgl_lahir' => $row['D'],
                    'jenis_kelamin' => $row['E'],
                    'nik' => $row['F'],
                    'agama' => $row['G'],
                    'nisn' => $row['H'],
                    'npwp' => $row['J'],
                    'kewarganegaraan' => $row['K'],
                    'jalan' => $row['O'],
                    'rt' => $row['P'],
                    'rw' => $row['Q'],
                    'nama_dusun' => $row['R'],
                    'kelurahan' => $row['S'],
                    'kecamatan' => $row['T'],
                    'kode_pos' => $row['U'],
                    'jenis_tinggal' => $row['V'],
                    'alat_transportasi' => $row['W'],
                    'telp_rumah' => $row['X'],
                    'no_hp' => $row['Y'],
                    'email' => $row['Z'],
                    'kps' => $row['AA'],
                    'no_kps' => $row['AB'],
                    'ayah_nik' => $row['AC'],
                    'ayah_nama' => $row['AD'],
                    'ayah_tgl_lahir' => $row['AE'],
                    'ayah_pendidikan' => $row['AF'],
                    'ayah_pekerjaan' => $row['AG'],
                    'ayah_penghasilan' => $row['AH'],
                    'ibu_nik' => $row['AI'],
                    'ibu_nama' => $row['AJ'],
                    'ibu_tgl_lahir' => $row['AK'],
                    'ibu_pendidikan' => $row['AL'],
                    'ibu_pekerjaan' => $row['AM'],
                    'ibu_penghasilan' => $row['AN'],
                    'wali_nama' => $row['AO'],
                    'wali_tgl_lahir' => $row['AP'],
                    'wali_pendidikan' => $row['AQ'],
                    'wali_pekerjaan' => $row['AR'],
                    'wali_penghasilan' => $row['AS']
                ));

                array_push($data_histori, array(
                    'mahasiswa_id' => $uniqid,
                    'nim' => $row['A'],
                    'jalur_pendaftaran' => $row['I'],
                    'jenis_pendaftaran' => $row['L'],
                    'tgl_masuk_kuliah' => $row['M'],
                    'mulai_semester' => $row['N'],
                    'kode_prodi' => $row['AT'],
                    'jenis_pembiayaan' => $row['AU'],
                    'jenis_beasiswa' => $row['BE'],
                    'jumlah_biaya_masuk' => $row['AV'],
                    'sks_diakui' => $row['AW'],
                    'asal_pt' => $row['AX'],
                    'asal_prodi' => $row['AY']
                ));

                array_push($data_account, array(
                    'account_id' => $uniqid,
                    'nama' => $nama,
                    'username' => $row['A'],
                    'password' => $password,
                    'role' => $role,
                    'date_created' => $date_created
                ));

                array_push($data_sekolah, array(
                    'mahasiswa_id' => $uniqid,
                    'sekolah_nama' => $row['AZ'],
                    'sekolah_alamat' => $row['BA'],
                    'sekolah_kecamatan' => $row['BB'],
                    'sekolah_kontak' => $row['BC'],
                    'sekolah_jenis' => $row['BD']
                ));

                if ($row['A']) :
                    $cekAccount = $this->db->query('select * from account where username = "' . $row['A'] . '"')->num_rows();
                    if ($cekAccount > 0) :
                        error('NIM telah digunakan di data account');
                        redirect('mahasiswa/import');
                    endif;
                endif;
            }

            $uniqid = "";
            $password = "";
            $date_created = "";
            $role = "";
            $numrow++;
        }

        function myFilter($var)
        {
            return ($var['mahasiswa_id'] !== NULL && $var['mahasiswa_id'] !== FALSE && $var['mahasiswa_id'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Mahasiswa->insert_multiple($data);

        function myFilterhistori($var)
        {
            return ($var['nim'] !== NULL && $var['nim'] !== FALSE && $var['nim'] !== "");
        }

        $data_histori = array_filter($data_histori, 'myFilterhistori');
        $this->M_Mahasiswa->insert_multiple_histori($data_histori);

        function myFilteraccount($var)
        {
            return ($var['username'] !== NULL && $var['username'] !== FALSE && $var['username'] !== "");
        }

        $data_account = array_filter($data_account, 'myFilteraccount');
        $this->M_Account->insert_multiple($data_account);

        function myFilterSekolah($var)
        {
            return ($var['mahasiswa_id'] !== NULL && $var['mahasiswa_id'] !== FALSE && $var['mahasiswa_id'] !== "");
        }

        $data_sekolah = array_filter($data_sekolah, 'myFilterSekolah');
        $this->M_Mahasiswa->insert_multiple_sekolah($data_sekolah);

        // $data1 = array_filter($data1, 'array_filter');
        // $this->M_Mahasiswa->update_multiple($data1);

        // $data_account1 = array_filter($data_account1, 'array_filter');
        // $this->M_Account->update_multiple($data_account1);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("mahasiswa");
    }



    public function kip_import()
    {
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['status_mhs'] = $status_mhs;

        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Update Data KIP";
        $data['aksi'] = base_url("mahasiswa/kip_import_form?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs");
        $data['aksi_sukses'] = base_url("mahasiswa/kip_import_action?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs");
        $data['kembali'] = "mahasiswa/index?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/kip_import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function kip_import_form()
    {
        $data = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['getprodi'] = $kode_prodi;
        $data['getsemester'] = $mulai_semester;
        $data['status_mhs'] = $status_mhs;
        $data['user'] = akses();
        $data['aksi'] = base_url("mahasiswa/kip_import_form?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs");
        $data['aksi_sukses'] = base_url("mahasiswa/kip_import_action?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs");
        $data['kembali'] = "mahasiswa/index?kode_prodi=" . $kode_prodi . "&mulai_semester=" . $mulai_semester . "&status_mhs=$status_mhs";

        if ($data['user']['role'] == 'prodi' || $data['user']['role'] == 'keuangan') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['title'] = "Mahasiswa";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;
            } else { // Jika proses upload gagal
                $data['upload_error'] = $upload['error'];
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mahasiswa/kip_import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function kip_import_action()
    {
        $update = array();
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $status_mhs = $this->input->get('status_mhs', TRUE);
        $data['status_mhs'] = $status_mhs;
        $data['user'] = akses();

        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);


        $numrow = 1;
        foreach ($sheet as $row) {
            if ($numrow > 1) {
                if ($row['B'] == 'y') :
                    $jenis_pembiayaan = 3;
                    $jenis_beasiswa = 1;
                elseif ($row['B'] == 'n') :
                    $jenis_pembiayaan = 1;
                    $jenis_beasiswa = '';
                endif;

                array_push($update, array(
                    'nim' => $row['A'],
                    'jenis_pembiayaan' => $jenis_pembiayaan,
                    'jenis_beasiswa' => $jenis_beasiswa
                ));
            }
            $numrow++;
        }

        function filterKIP($var)
        {
            return ($var['nim'] !== NULL && $var['nim'] !== FALSE && $var['nim'] !== "");
        }

        $update = array_filter($update, 'filterKIP');
        $this->M_Mahasiswa->update_multiple_new($update);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("mahasiswa/index?kode_prodi=$kode_prodi&mulai_semester=$mulai_semester&status_mhs=$status_mhs");
    }



    public function getDataWilayah()
    {
        if (empty($_POST['searchTerm'])) {
            $fetchData = $this->db->query('select * from data_wilayah order by id_wil limit 10')->result_array();
        } else {
            $search = $_POST['searchTerm'];
            $fetchData = $this->db->query('select * from data_wilayah where nm_wil like "%' . $search . '%" order by id_wil limit 10')->result_array();
        }

        $data = array();

        foreach ($fetchData as $row) :
            $data[] = array("id" => $row['id_wil'], "text" => $row['nm_wil']);
        endforeach;

        echo json_encode($data);
    }
}
