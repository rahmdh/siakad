<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Edom extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Edom');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
        $this->load->model('M_Dosen');
        $this->load->model('M_Mahasiswa');
        $this->load->model('M_Periode');
        $this->load->model('M_Nilai');
    }

    public function index()
    {
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Kelola Edom";
        $data['table'] = "List Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['form'] = "Form Dasar Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['action'] = "edom";

        $data['data'] = $this->db->query('select * from edom')->result_array();
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->form_validation->set_rules('periode', 'periode', 'required|trim|is_unique[edom.periode]', [
            'is_unique' => 'periode anda sudah terdaftar!',
        ]);
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/edom/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');

            $data = [
                'uniqid' => uniqid(),
                'periode' => htmlspecialchars($this->input->post('periode', true)),
                'status' => $status
            ];
            $this->db->insert('edom', $data);

            success('Data anda sukses disimpan');
            redirect('edom');
        endif;
    }

    public function edit()
    {
        $uniqid = $this->input->get('id', TRUE);
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Kelola Edom";
        $data['table'] = "Form edit data edom";
        $data['action'] = "edom/edit?id=$uniqid";
        $data['kembali'] = base_url("edom");
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['data'] = $this->M_Edom->getByIdEdom($uniqid, null)->row_array();
        $this->form_validation->set_rules('periode', 'Periode', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/edom/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $periode = htmlspecialchars($this->input->post('periode', true));
            $status = give_status('status');
            if ($data['data']['periode'] != $periode) :
                $cek = $this->M_Edom->getByIdEdom(null, $periode)->row_array();
                if ($cek) :
                    error('Perode yang anda input sudah ada');
                    redirect('edom');
                endif;
            endif;

            $this->db->set('periode', $periode);
            $this->db->set('status', $status);
            $this->db->where('uniqid', $uniqid);
            $this->db->update('edom');

            success('Data anda berhasil diupdate');
            redirect('edom');
        }
    }

    public function view()
    {
        $uniqid = $this->input->get('id', TRUE);
        $data['edom_id'] = $uniqid;

        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Kelola Edom";
        $data['table'] = "List Pertanyaan";
        $data['action'] = "edom/import?edom_id=" . $uniqid;

        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;
        $data['data'] = $this->M_Edom->getOnlyPertanyaan($uniqid);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/edom/view', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus()
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $uniqid = $this->input->get('id', TRUE);
        $data['edom_id'] = $uniqid;

        $this->db->where('edom_id', $uniqid);
        $this->db->delete('edom_jawab');

        $this->db->where('edom_id', $uniqid);
        $this->db->delete('edom_tanya');

        $this->db->where('uniqid', $uniqid);
        $this->db->delete('edom');
        success('Data anda berhasil dihapus');
        redirect('edom');
    }

    public function edit_tanya()
    {
        $edomId = $this->input->get('edomId', TRUE);
        $uniqid = $this->input->get('id', TRUE);
        $data['edom_id'] = $edomId;
        $data['uniqid'] = $uniqid;
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Kelola Edom";
        $data['table'] = "Form edit data pertanyaan edom";
        $data['action'] = "edom/edit_tanya?edomId=$edomId&id=$uniqid";
        $data['kembali'] = base_url("edom/view?id=$edomId");
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['data'] = $this->M_Edom->getByIdEdomTanya($edomId, $uniqid)->row_array();
        $this->form_validation->set_rules('kategori', 'kategori', 'required');
        $this->form_validation->set_rules('no', 'no', 'required');
        $this->form_validation->set_rules('pertanyaan', 'pertanyaan', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/edom/edit_tanya', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kategori = htmlspecialchars($this->input->post('kategori', true));
            $no = htmlspecialchars($this->input->post('no', true));
            $pertanyaan = htmlspecialchars($this->input->post('pertanyaan', true));
            $status = give_status('status');

            if ($data['data']['no'] < $no) {
                $no = $no + 0.5;
            }

            $this->db->set('kategori', $kategori);
            $this->db->set('no', $no);
            $this->db->set('pertanyaan', $pertanyaan);
            $this->db->set('status', $status);
            $this->db->where('uniqid', $uniqid);
            $this->db->update('edom_tanya');

            $this->reorder_questions($edomId);

            success('Data anda berhasil diupdate');
            redirect('edom/view?id=' . $edomId);
        }
    }

    public function hapus_tanya()
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;
        $uniqid = $this->input->get('id', TRUE);
        $edomId = $this->input->get('edomId', TRUE);

        $this->db->where('edom_tanya_id', $uniqid);
        $this->db->delete('edom_jawab');

        $this->db->where('uniqid', $uniqid);
        $this->db->delete('edom_tanya');

        $this->reorder_questions($edomId);

        success('Data anda berhasil dihapus');
        redirect("edom/view?id=$edomId");
    }

    private function reorder_questions($edomId)
    {
        $questions = $this->M_Edom->get_all_questions($edomId);
        $order = 1;

        foreach ($questions as $question) {
            $this->M_Edom->update_order($question['uniqid'], $order);
            $order++;
        }
    }

    public function import()
    {
        $edom_id = $this->input->get('edom_id', TRUE);
        $data['edom_id'] = $edom_id;

        $data['title'] = "Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['table'] = "Form Import Data";
        $data['kembali'] = base_url("edom/view?id=$edom_id");

        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/edom/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $edom_id = $this->input->get('edom_id', TRUE);
        $data['edom_id'] = $edom_id;
        $data = array();
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;
        $data['title'] = "Survey Evaluasi Dosen Mengajar Oleh Mahasiswa";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {

            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;

                $edom_id = $this->input->get('edom_id', TRUE);
                $data['edom_id'] = $edom_id;
            } else {
                $data['upload_error'] = $upload['error'];

                $edom_id = $this->input->get('edom_id', TRUE);
                $data['edom_id'] = $edom_id;
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/edom/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        $edom_id = $this->input->get('edom_id', TRUE);
        $data['edom_id'] = $edom_id;
        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();

        $numrow = 1;
        foreach ($sheet as $row) {

            if ($numrow > 1) {
                array_push($data, array(
                    'uniqid' => uniqid(),
                    'edom_id' => $edom_id,
                    // 'periode' => $row['A'],
                    'kategori' => $row['B'],
                    'no' => $row['C'],
                    'pertanyaan' => $row['D']
                ));
            }

            $numrow++;
        }
        function myFilter($var)
        {
            return ($var['pertanyaan'] !== NULL && $var['pertanyaan'] !== FALSE && $var['pertanyaan'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Edom->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("edom/view?id=$edom_id");
    }

    // HASIL EVALUASI
    public function index_evaluasi()
    {
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Hasil Evaluasi";
        $data['table'] = "Daftar Pengajar";
        $data['aksi'] = "edom/index_evaluasi?mulai_semester$mulai_semester&kode_prodi=$kode_prodi";
        $data['user'] = akses();
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['periode'] = $this->M_Edom->getByGroupPeriode()->result_array();

        if ($mulai_semester == 'menu') {
            $mulai_semester = $data['periode'][0]['periode'];
        }

        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;

        if (isset($kode_prodi) and isset($mulai_semester)) :
            if ($kode_prodi != 'all') :
                $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
                if ($this->session->userdata('role') == 'fakultas') :
                    if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                        error('anda tidak berhas mengakses modul ini');
                        redirect('edom');
                    endif;
                endif;
            endif;
            $data['kode_prodi'] = $kode_prodi;
            $data['mulai_semester'] = $mulai_semester;

            $data['data'] = $this->M_Nilai->get_count_jadwal($mulai_semester, $kode_prodi);
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/edom/index_evaluasi', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function evaluasi()
    {
        $nidn = $this->input->get('nidn', TRUE);
        $mulai_semester = $this->input->get('mulai_semester', TRUE);
        $kode_prodi = $this->input->get('kode_prodi', TRUE);
        $data['nidn'] = $nidn;
        $data['mulai_semester'] = $mulai_semester;
        $data['kode_prodi'] = $kode_prodi;
        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['subtitle'] = "Hasil Evaluasi";
        $data['table'] = "Daftar jadwal yang diampu";
        $data['action'] = "edom/evaluasi";

        $data['user'] = akses();
        $data['data_prodi'] = $this->M_Prodi->getByKode($kode_prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('edom');
            endif;
        endif;

        $data['kembali'] = base_url("edom/index_evaluasi?mulai_semester=$mulai_semester&kode_prodi=$kode_prodi");
        if ($data['user']['role'] == 'prodi') :
            $kode_prodi = $data['user']['prodi'];
        endif;
        $data['data'] = $this->M_Nilai->getjadwal($nidn, $mulai_semester, $kode_prodi);
        $data['dosen'] = $this->M_Dosen->getByNidn($nidn);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen_edom/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function evaluasi_detail()
    {
        $jadwal_id = $this->input->get('jadwal_id', TRUE);
        $semester = $this->input->get('semester', TRUE);
        $prodi = $this->input->get('prodi', TRUE);
        $nidn = $this->input->get('nidn', TRUE);
        $data['getjadwal_id'] = $jadwal_id;
        $data['getsemester'] = $semester;
        $data['getprodi'] = $prodi;
        $data['getnidn'] = $nidn;

        $data['title'] = "Evaluasi Dosen oleh Mahasiswa";
        $data['table'] = "Resume Data Evaluasi Dosen oleh Mahasiswa";

        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            $prodi = $data['user']['prodi'];
        endif;

        $data['user'] = akses();
        $data['data_prodi'] = $this->M_Prodi->getByKode($prodi);
        if ($this->session->userdata('role') == 'fakultas') :
            if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
                error('anda tidak berhas mengakses modul ini');
                redirect('edom');
            endif;
        endif;

        $data['resume'] = $this->M_Edom->getSumDosen($semester, $nidn, $jadwal_id)->row_array();
        $data['resume_detail'] = $this->M_Edom->getSumDosenByPertanyaan($semester, $nidn, $jadwal_id)->result_array();

        if (empty($data['resume']) or empty($data['resume_detail'])) :
            error('maaf tidak ada mahasiswa yang menjawab pertanyaan edom');
            redirect("edom/evaluasi?nidn=$nidn&mulai_semester=$semester&kode_prodi=$prodi");
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/module/dosen_edom/edom', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
