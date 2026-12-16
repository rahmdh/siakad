<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Jadwal extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Jadwal');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Mk');
        $this->load->model('M_Dosen');
        $this->load->model('M_Kelas');
        $this->load->model('M_Ruang');
        $this->load->model('M_Kurikulum');
    }

    public function index()
    {
        $data['user'] = akses();
        if ($this->session->userdata('role') == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        else :
            $kode_prodi = $this->input->get('kode_prodi', TRUE);
        endif;

        $data['title'] = "Jadwal Kuliah";
        $data['table'] = "List data jadwal kuliah";
        $data['action'] = "jadwal/index";
        $data['action_form'] = "jadwal/form/$kode_prodi";

        if (isset($kode_prodi)) :
            $data['data'] = $this->M_Jadwal->get_disetujui($kode_prodi, $data['user']['semester']);
            $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('jadwal');
                endif;
            endif;
            $data['kode_prodi'] = $kode_prodi;
        endif;
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/jadwal/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form($kode_prodi = null)
    {
        $data['title'] = "Jadwal Kuliah";
        $data['form'] = "Form tambah data jadwal kuliah";
        $data['action'] = "jadwal/form/$kode_prodi";
        $data['user'] = akses();

        $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('jadwal');
            endif;
        endif;

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['kurikulum'] = $this->db->query('select * from kurikulum where kode_prodi = "' . $kode_prodi . '" and mulai_berlaku <= "' . $data['user']['semester'] . '" order by mulai_berlaku DESC limit 1')->row_array();
        if (empty($data['kurikulum']['kurikulum_id'])) :
            error('Silahkan input kurikulum terlebih dahulu sebelum membuat jadwal');
            redirect('jadwal');
        endif;

        $data['mk'] = $this->M_Mk->getByKurikulum($data['kurikulum']['kurikulum_id']);
        $data['dosen'] = $this->M_Dosen->get();
        $data['kelas'] = $this->M_Kelas->get();
        $data['ruang'] = $this->M_Ruang->get();

        $this->form_validation->set_rules('mk_id', 'mk_id', 'required');
        $this->form_validation->set_rules('nidn', 'nidn', 'required');
        $this->form_validation->set_rules('nama_kelas', 'nama_kelas', 'required');
        $this->form_validation->set_rules('ruang_id', 'ruang_id', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/jadwal/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $mbkm = give_mbkm('mbkm');

            $data = [
                'mk_id' => htmlspecialchars($this->input->post('mk_id', true)),
                'nidn' => htmlspecialchars($this->input->post('nidn', true)),
                'nama_kelas' => htmlspecialchars($this->input->post('nama_kelas', true)),
                'ruang_id' => htmlspecialchars($this->input->post('ruang_id', true)),
                'hari' => htmlspecialchars($this->input->post('hari', true)),
                'start' => htmlspecialchars($this->input->post('start', true)),
                'end' => htmlspecialchars($this->input->post('end', true)),
                'kode_prodi' => $this->uri->segment(3),
                'semester' => htmlspecialchars($this->input->post('semester', true)),
                'kapasitas' => htmlspecialchars($this->input->post('kapasitas', true)),
                'periode' => $data['user']['semester'],
                'mbkm' => $mbkm
            ];

            // $cek_dosen = $this->db->query("select * from jadwal where (start BETWEEN '" . $data['start'] . "' AND '" . $data['end'] . "') and hari = '" . $data['hari'] . "' and nidn = '" . $data['nidn'] . "'")->num_rows();
            $cek_dosen = $this->db->query("select * from jadwal where (ADDTIME(start, '1') BETWEEN '" . $data['start'] . "' AND '" . $data['end'] . "') and hari = '" . $data['hari'] . "' and nidn = '" . $data['nidn'] . "' and periode = '" . $data['periode'] . "'")->num_rows();

            if ($cek_dosen > 0) :
                error('Dosen ybs telah memiliki jadwal yang bertabrakan dengan data yang anda input.<br>Mohon koreksi dan ajukan kembali data jadwal yang benar');
                redirect('jadwal/form/' . $this->uri->segment(3));
            endif;

            // $cek_kelas = $this->db->query("select jadwal.*, kelas.mode_kelas from jadwal join kelas on kelas.nama_kelas=jadwal.nama_kelas where (jadwal.start BETWEEN '" . $data['start'] . "' AND '" . $data['end'] . "') AND jadwal.hari = '" . $data['hari'] . "' AND kelas.mode_kelas = 'F' AND kelas.nama_kelas = '" . $data['nama_kelas'] . "'")->num_rows();

            // if ($cek_kelas > 0) :
            //     error('Kelas telah digunakan oleh jadwal yang lain.<br>Mohon koreksi dan ajukan kembali data jadwal yang benar');
            //     redirect('jadwal/form/' . $this->uri->segment(3));
            // endif;

            $this->db->insert('jadwal', $data);
            success('Data anda sukses disimpan');
            redirect('jadwal/index?kode_prodi=' . $this->uri->segment(3));
        endif;
    }

    public function edit($id = null)
    {
        $data['title'] = "Jadwal Kuliah";
        $data['form'] = "Form edit data jadwal kuliah";
        $data['action'] = "jadwal/edit/" . $id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['jadwal'] = $this->M_Jadwal->getById($id);

        $data['data_prodi'] = $this->M_Prodi->getByKode($data['jadwal']['kode_prodi']);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('jadwal');
            endif;
        endif;

        $data['kurikulum'] = $this->db->query('select * from kurikulum where kode_prodi = "' . $data['jadwal']['kode_prodi'] . '" and mulai_berlaku <= "' . $data['user']['semester'] . '" order by mulai_berlaku DESC limit 1')->row_array();
        $data['mk'] = $this->M_Mk->getByKurikulum($data['kurikulum']['kurikulum_id']);
        $data['dosen'] = $this->M_Dosen->get();
        $data['kelas'] = $this->M_Kelas->get();
        $data['ruang'] = $this->M_Ruang->get();

        $this->form_validation->set_rules('mk_id', 'mk_id', 'required');
        $this->form_validation->set_rules('nidn', 'nidn', 'required');
        $this->form_validation->set_rules('nama_kelas', 'nama_kelas', 'required');
        $this->form_validation->set_rules('ruang_id', 'ruang_id', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/jadwal/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $mk_id = htmlspecialchars($this->input->post('mk_id', true));
            $nidn = htmlspecialchars($this->input->post('nidn', true));
            $nama_kelas = htmlspecialchars($this->input->post('nama_kelas', true));
            $ruang_id = htmlspecialchars($this->input->post('ruang_id', true));
            $hari = htmlspecialchars($this->input->post('hari', true));
            $start = htmlspecialchars($this->input->post('start', true));
            $end = htmlspecialchars($this->input->post('end', true));
            $semester = htmlspecialchars($this->input->post('semester', true));
            $kapasitas = htmlspecialchars($this->input->post('kapasitas', true));
            $mbkm = give_mbkm('mbkm');
            $jadwal_id = $this->uri->segment(3);

            $data['user'] = akses();

            // $data['jadwal'] = $this->M_Jadwal->getById($id);
            if ($data['jadwal']['start'] != $start or $data['jadwal']['end'] != $end or $data['jadwal']['hari'] != $hari or $data['jadwal']['nidn'] != $nidn) :

                // $cek_dosen = $this->db->query("select * from jadwal where (start BETWEEN '" . $data['start'] . "' AND '" . $data['end'] . "') and hari = '" . $data['hari'] . "' and nidn = '" . $data['nidn'] . "' and jadwal_id != '" . $jadwal_id . "'")->num_rows();
                $cek_dosen = $this->db->query("select * from jadwal where (start BETWEEN '" . $start . "' AND '" . $end . "') and hari = '" . $hari . "' and nidn = '" . $nidn . "'  and periode = '" . $data['user']['semester'] . "' and jadwal_id != '" . $jadwal_id . "'")->num_rows();

                if ($cek_dosen > 0) :
                    error('Dosen ybs telah memiliki jadwal yang bertabrakan dengan data yang anda input.<br>Mohon koreksi dan ajukan kembali data jadwal yang benar');
                    redirect('jadwal/index?kode_prodi=' . $data['jadwal']['kode_prodi']);
                endif;

            endif;

            // print_r($mbkm);
            // die();


            $this->db->set('mk_id', $mk_id);
            $this->db->set('nidn', $nidn);
            $this->db->set('nama_kelas', $nama_kelas);
            $this->db->set('ruang_id', $ruang_id);
            $this->db->set('hari', $hari);
            $this->db->set('start', $start);
            $this->db->set('end', $end);
            $this->db->set('semester', $semester);
            $this->db->set('kapasitas', $kapasitas);
            $this->db->set('mbkm', $mbkm);
            $this->db->where('jadwal_id', $jadwal_id);
            $this->db->update('jadwal');
            success('Data anda berhasil diupdate');
            redirect('jadwal/index?kode_prodi=' . $data['jadwal']['kode_prodi']);
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['jadwal'] = $this->M_Jadwal->getById($id);
        $data['data_prodi'] = $this->M_Prodi->getByKode($data['jadwal']['kode_prodi']);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('jadwal');
            endif;
        endif;

        $this->db->where('jadwal_id', $id);
        $this->db->delete('jadwal');
        success('Data anda berhasil dihapus');
        redirect('jadwal/index?kode_prodi=' . $data['jadwal']['kode_prodi']);
    }

    public function import()
    {
        $data['title'] = "Jadwal Kuliah";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/jadwal/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $data = array();
        $data['user'] = akses();
        $data['title'] = "Jadwal Kuliah";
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
        $this->load->view('admin/module/jadwal/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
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
                if ($kode_prodi != $row['H']) {
                    $kurikulum = $this->M_Kurikulum->get_kurikulum($row['H']);
                    $kurikulum_id =  $kurikulum['kurikulum_id'];
                }
                $mk = $this->M_Mk->getByKodeMK($row['A'], $kurikulum_id);
                $ruang = $this->M_Ruang->getByNama($row['D']);

                array_push($data, array(
                    'mk_id' => $mk['mk_id'],
                    'nidn' => $row['B'],
                    'nama_kelas' => $row['C'],
                    'ruang_id' => $ruang['ruang_id'],
                    'hari' => $row['E'],
                    'start' => $row['F'],
                    'end' => $row['G'],
                    'kode_prodi' => $row['H'],
                    'semester' => $row['I'],
                    'kapasitas' => $row['J'],
                    'periode' => $this->session->userdata('periode'),
                ));
            }
            $numrow++;
            $kode_prodi = $row['H'];
        }

        function myFilter($var)
        {
            return ($var['mk_id'] !== NULL && $var['mk_id'] !== FALSE && $var['mk_id'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Jadwal->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("jadwal");
    }
}
