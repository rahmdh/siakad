<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_profil extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Prodi');
        $this->load->model('M_Akm');
        $this->load->model('M_Edom');
    }

    public function index()
    {
        $id = $this->session->userdata('account_id');
        $data['title'] = "Profil Mahasiswa";
        $data['form'] = "Form Edit Data Mahasiswa";
        $data['action'] = "mhs_profil/edit/";

        $data['user'] = akses();
        // 2023 UPDATE EDOM
        $cek_edom = $this->M_Edom->cekSisaPertanyaan($data['user']['username'])->num_rows();
        if ($cek_edom > 0) :
            error('Maaf, sebelum anda mengakses fitur pada SIAKAD.<br>Saat ini anda <b>diwajibkan</b> untuk terlebih dahulu melengkapi keseluruhan survey Evaluasi Dosen Mengajar Oleh Mahasiswa (EDOM) pada setiap jadwal matakuliah yang telah diambil pada KRS periode perkuliahan sebelumnya.<br>Terimakasih');
            redirect('mhs_khs');
        endif;

        $data['data'] = $this->M_Mahasiswa->getLengkap($id, $data['user']['semester'], $data['user']['username']);
        $data['akm'] = $this->M_Akm->get($data['data']['nim']);

        // if (
        //     ($data['data']['nim'] === null) or
        //     ($data['data']['nama'] === null) or
        //     ($data['data']['tmpt_lahir'] === null) or
        //     ($data['data']['tgl_lahir'] === null) or
        //     ($data['data']['jenis_kelamin'] === null) or
        //     ($data['data']['nik'] === null) or
        //     ($data['data']['agama'] === null) or
        //     ($data['data']['nisn'] === null) or
        //     ($data['data']['jalur_pendaftaran'] === null) or
        //     ($data['data']['kewarganegaraan'] === null) or
        //     ($data['data']['jenis_pendaftaran'] === null) or
        //     ($data['data']['tgl_masuk_kuliah'] === null) or
        //     ($data['data']['mulai_semester'] === null) or
        //     ($data['data']['kelurahan'] === null) or
        //     ($data['data']['kecamatan'] === null) or
        //     ($data['data']['kps'] === null) or
        //     ($data['data']['ibu_nama'] === null) or
        //     ($data['data']['kode_prodi'] === null) or
        //     ($data['data']['jenis_pembiayaan'] === null) or
        //     ($data['data']['jumlah_biaya_masuk'] === null) or
        //     ($data['data']['sekolah_nama'] === null) or
        //     ($data['data']['sekolah_alamat'] === null) or
        //     ($data['data']['sekolah_kecamatan'] === null)
        // ) {
        //     error('Silahkan lengkapi data diri anda terlebih dahulu');
        //     redirect('mhs_profil/edit');
        // }

        if (!check_empty_data($id, $data['user']['semester'], $data['user']['username'])) {
            error('Silahkan lengkapi data diri anda terlebih dahulu');
            redirect('mhs_profil/edit');
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_profil/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function edit()
    {
        $id = $this->session->userdata('account_id');
        $data['title'] = "Profil Mahasiswa";
        $data['form'] = "Form Edit Data Mahasiswa";
        $data['action'] = "mhs_profil/edit/";

        $data['user'] = akses();
        $data['data'] = $this->M_Mahasiswa->getLengkap($id, $data['user']['semester'], $data['user']['username']);
        $data['prodi'] = $this->M_Prodi->get_on();
        $data['agama'] = $this->db->query('select * from agama')->result_array();
        $data['jalur_pendaftaran'] = $this->db->query('select * from jalur_pendaftaran where status = "on"')->result_array();
        $data['jenis_pendaftaran'] = $this->db->query('select * from jenis_pendaftaran where status = "on"')->result_array();
        $data['jenis_tinggal'] = $this->db->query('select * from jenis_tinggal')->result_array();
        $data['alat_transportasi'] = $this->db->query('select * from alat_transportasi where status = "on"')->result_array();
        $data['pendidikan'] = $this->db->query('select * from pendidikan where status = "on"')->result_array();
        $data['pekerjaan'] = $this->db->query('select * from pekerjaan')->result_array();
        $data['penghasilan'] = $this->db->query('select * from penghasilan where status = "on"')->result_array();
        // $data['jenis_pembiayaan'] = $this->db->query('select * from jenis_pembiayaan')->result_array();
        $data['kecamatan'] = $this->db->query('select * from data_wilayah')->result_array();
        $data['kewarganegaraan'] = $this->db->query('select * from kewarganegaraan')->result_array();
        $data['jenis_sekolah'] = $this->db->query('select * from jenis_sekolah')->result_array();

        $this->form_validation->set_rules('nik', 'NIK', 'required|exact_length[16]|numeric');
        $this->form_validation->set_rules('ayah_nik', 'ayah_NIK', 'exact_length[16]|numeric');
        $this->form_validation->set_rules('ibu_nik', 'ibu_NIK', 'exact_length[16]|numeric');
        $this->form_validation->set_rules('nisn', 'nisn', 'exact_length[10]|numeric|required');
        $this->form_validation->set_rules('npwp', 'npwp', 'exact_length[15]|numeric');
        $this->form_validation->set_rules('rt', 'rt', 'max_length[3]|numeric');
        $this->form_validation->set_rules('rw', 'rw', 'max_length[3]|numeric');
        $this->form_validation->set_rules('kode_pos', 'kode_pos', 'exact_length[5]|numeric');
        // $this->form_validation->set_rules('jenis_pembiayaan', 'jenis_pembiayaan', 'required|numeric');
        $this->form_validation->set_rules('sekolah_jenis', 'sekolah_jenis', 'required');
        $this->form_validation->set_rules('sekolah_nama', 'sekolah_nama', 'required');
        $this->form_validation->set_rules('sekolah_alamat', 'sekolah_alamat', 'required');
        $this->form_validation->set_rules('sekolah_kecamatan', 'sekolah_kecamatan', 'required');

        $password2 = $this->input->post('password2', true);

        if (!empty($password2)) :
            $this->form_validation->set_rules('password2', 'Password Baru', 'required|trim|min_length[3]|matches[password3]', [
                'matches' => "password dont match!",
                'min_length' => "password too short!"
            ]);
            $this->form_validation->set_rules('password3', 'Konfirmasi Password Baru', 'required|trim|matches[password2]');
        endif;

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_profil/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $data['data'] = $this->M_Mahasiswa->getLengkap($id, $data['user']['semester'], $data['user']['username']);
            $upload_file = $_FILES['uploadImg2']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/profile/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('uploadImg2')) :
                    $old_file = $data['data']['foto'];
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

            $nik = htmlspecialchars($this->input->post('nik', true));
            $agama = htmlspecialchars($this->input->post('agama', true));
            $nisn = htmlspecialchars($this->input->post('nisn', true));
            $npwp = htmlspecialchars($this->input->post('npwp', true));
            // Supaya tidak duplikat
            if (empty($npwp)) :
                $npwp = null;
            endif;
            // $kewarganegaraan = htmlspecialchars($this->input->post('kewarganegaraan', true));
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
            if ($kps == 1 and empty($no_kps)) :
                error('Silahkan isi no kps apabila anda penerima KPS');
                redirect('mhs_profil/edit');
            endif;
            $ayah_nik = htmlspecialchars($this->input->post('ayah_nik', true));
            $ayah_nama = htmlspecialchars($this->input->post('ayah_nama', true));
            $ayah_tgl_lahir = htmlspecialchars($this->input->post('ayah_tgl_lahir', true));
            $ayah_pendidikan = htmlspecialchars($this->input->post('ayah_pendidikan', true));
            $ayah_pekerjaan = htmlspecialchars($this->input->post('ayah_pekerjaan', true));
            $ayah_penghasilan = htmlspecialchars($this->input->post('ayah_penghasilan', true));
            $ibu_nik = htmlspecialchars($this->input->post('ibu_nik', true));
            $ibu_tgl_lahir = htmlspecialchars($this->input->post('ibu_tgl_lahir', true));
            $ibu_pendidikan = htmlspecialchars($this->input->post('ibu_pendidikan', true));
            $ibu_pekerjaan = htmlspecialchars($this->input->post('ibu_pekerjaan', true));
            $ibu_penghasilan = htmlspecialchars($this->input->post('ibu_penghasilan', true));
            $wali_nama = htmlspecialchars($this->input->post('wali_nama', true));
            $wali_tgl_lahir = htmlspecialchars($this->input->post('wali_tgl_lahir', true));
            $wali_pendidikan = htmlspecialchars($this->input->post('wali_pendidikan', true));
            $wali_pekerjaan = htmlspecialchars($this->input->post('wali_pekerjaan', true));
            $wali_penghasilan = htmlspecialchars($this->input->post('wali_penghasilan', true));
            // $jenis_pembiayaan = htmlspecialchars($this->input->post('jenis_pembiayaan', true));
            // MAHASISWA SEKOLAH
            $sekolah_jenis = htmlspecialchars($this->input->post('sekolah_jenis', true));
            $sekolah_nama = htmlspecialchars($this->input->post('sekolah_nama', true));
            $sekolah_alamat = htmlspecialchars($this->input->post('sekolah_alamat', true));
            $sekolah_kecamatan = htmlspecialchars($this->input->post('sekolah_kecamatan', true));
            $sekolah_kontak = htmlspecialchars($this->input->post('sekolah_kontak', true));
            // 
            $password3 = htmlspecialchars($this->input->post('password3', true));
            $mahasiswa_id = $this->session->userdata('account_id');

            if ($password3 != null) :
                $password = password_hash($password3, PASSWORD_DEFAULT);
                $this->db->set('password', $password);
            endif;
            $this->db->set('email', $email);
            $this->db->where('account_id', $mahasiswa_id);
            $this->db->update('account');

            $this->db->set('nik', $nik);
            $this->db->set('agama', $agama);
            $this->db->set('nisn', $nisn);
            $this->db->set('npwp', $npwp);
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

            // HISTORI PENDIDIKAN
            // $this->db->set('jenis_pembiayaan', $jenis_pembiayaan);
            // $this->db->where('nim', $data['user']['username']);
            // $this->db->update('mahasiswa_histori');

            if (empty($data['data']['mahasiswa_id_ms'])) {
                $ms = [
                    'mahasiswa_id' => $data['data']['mahasiswa_id'],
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
                $this->db->where('mahasiswa_id', $data['data']['mahasiswa_id']);
                $this->db->update('mahasiswa_sekolah');
            }

            success('Data anda berhasil diupdate');
            redirect('mhs_profil');
        }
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
