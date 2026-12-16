<?php
defined('BASEPATH') or exit('No direct script access allowed');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Survei extends CI_Controller
{
    private $filename = "import_data";
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Survei');
        $this->load->model('M_Import');
        $this->load->model('M_Prodi');
    }

    public function index()
    {
        $data['title'] = "Survei";
        $data['subtitle'] = "Kelola Survei";
        $data['table'] = "Daftar survei";
        $data['form'] = "Form survei";
        $data['action'] = "survei";
        // $data['data'] = $this->db->query('select * from survei')->result_array();
        $data['user'] = akses();;
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $account = $data['user']['account_id'];
        else :
            $account = null;
        endif;
        $data['data'] = $this->M_Survei->get_new(null, $account)->result_array();

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $this->form_validation->set_rules('nama', 'nama', 'required');
        $this->form_validation->set_rules('periode', 'periode', 'required');
        $this->form_validation->set_rules('start', 'start', 'required');
        $this->form_validation->set_rules('end', 'end', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/survei/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');
            $survei_data = [
                'uniqid' => uniqid(),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
                'periode' => htmlspecialchars($this->input->post('periode', true)),
                'start' => htmlspecialchars($this->input->post('start', true)),
                'end' => htmlspecialchars($this->input->post('end', true)),
                'account_created' => $this->session->userdata('account_id'),
                'status' => $status
            ];

            $kode_prodi = $this->input->post('kode_prodi');

            if ($data['user']['role'] == 'prodi') :
                $kode_prodi = array();
                $kode_prodi = [0 => $data['user']['prodi']];
            else :
                if (in_array('all', $kode_prodi)) {
                    $kode_prodi = $this->M_Prodi->get_all_kode_prodi();
                }
            endif;

            $this->M_Survei->create_survei($survei_data, $kode_prodi);

            success('Data anda sukses disimpan');
            redirect('survei');
        endif;
    }

    public function edit()
    {
        $surveiId = $this->input->get('surveiId', TRUE);

        $data['title'] = "Survei";
        $data['subtitle'] = "Kelola Survei";
        $data['form'] = "Form edit data survei";
        $data['action'] = "survei/edit?surveiId=$surveiId";
        $data['user'] = akses();
        $data['data'] = $this->M_Survei->getBySurveiId($surveiId);

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);
        $data['selected_prodi'] = $this->M_Survei->get_prodi_by_survei($surveiId);

        $this->form_validation->set_rules('nama', 'nama', 'required');
        $this->form_validation->set_rules('periode', 'periode', 'required');
        $this->form_validation->set_rules('start', 'start', 'required');
        $this->form_validation->set_rules('end', 'end', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/survei/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $status = give_status('status');
            $surveiId = $this->input->get('surveiId', TRUE);

            $status = give_status('status');
            $survei_data = [
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
                'periode' => htmlspecialchars($this->input->post('periode', true)),
                'start' => htmlspecialchars($this->input->post('start', true)),
                'end' => htmlspecialchars($this->input->post('end', true)),
                'status' => $status,
                'account_modified' => $this->session->userdata('account_id'),
            ];

            $kode_prodi = $this->input->post('kode_prodi');
            if ($data['user']['role'] == 'prodi') :
                $kode_prodi = array();
                $kode_prodi = [0 => $data['user']['prodi']];
            else :
                if (in_array('all', $kode_prodi)) {
                    $kode_prodi = $this->M_Prodi->get_all_kode_prodi();
                }
            endif;

            $this->M_Survei->update_survei($surveiId, $survei_data, $kode_prodi);

            success('Data anda berhasil diupdate');
            redirect('survei');
        }
    }

    public function hapus()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $this->M_Survei->delete_survei($surveiId);
        success('Data anda berhasil dihapus');
        redirect('survei');
    }

    public function pertanyaan()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;

        $data['title'] = "Survei";
        $data['subtitle'] = "Kelola Survei";
        $data['table'] = "Daftar pertanyaan survei";
        $data['action'] = "survei/formPertanyaan?surveiId=" . $surveiId;
        $data['action_import'] = "survei/import?surveiId=" . $surveiId;
        $data['user'] = akses();
        $data['data'] = $this->M_Survei->getPertanyaan($surveiId);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/pertanyaan', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;

        $data['title'] = "Survei";
        $data['table'] = "Form Import Data";
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;

        $data = array();
        $data['user'] = akses();
        $data['title'] = "Survei";
        $data['table'] = "Form Import Data";

        if (isset($_POST['preview'])) {
            $upload = $this->M_Import->upload_file($this->filename);

            if ($upload['result'] == "success") {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load("assets/admin/tmp/" . $this->filename . '.xlsx');
                $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

                $data['sheet'] = $sheet;

                $surveiId = $this->input->get('surveiId', TRUE);
                $data['surveiId'] = $surveiId;
            } else {
                $data['upload_error'] = $upload['error'];
                $surveiId = $this->input->get('surveiId', TRUE);
                $data['surveiId'] = $surveiId;
            }
        }

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;
        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path);
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();

        $numrow = 1;
        foreach ($sheet as $row) {

            if ($numrow > 1) {
                $no = $row['B'];
                $cek_no = $this->db->query("select st.no from survei_tanya st where surveiId='$surveiId' and no='$no'")->num_rows();

                if ($cek_no > 0) :
                    $no = $no - 1;
                endif;

                array_push($data, array(
                    'uniqid' => uniqid(),
                    'surveiId' => $surveiId,
                    'kategori' => $row['A'],
                    'no' => $no,
                    'pertanyaan' => $row['C'],
                    'account_created' => $this->session->userdata('account_id')
                ));
            }

            $numrow++;
        }
        function myFilter($var)
        {
            return ($var['pertanyaan'] !== NULL && $var['pertanyaan'] !== FALSE && $var['pertanyaan'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Survei->insert_multiple($data);
        unlink($path);
        $this->reorder_questions($surveiId);
        success('Data anda berhasil disimpan');
        redirect("survei/import?surveiId=$surveiId");
    }

    public function formPertanyaan()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;

        $data['title'] = "Survei";
        $data['subtitle'] = "Kelola Survei";
        $data['form'] = "Form input pertanyaan";
        $data['action'] = "survei/formPertanyaan?surveiId=$surveiId";
        $data['back'] = "survei/pertanyaan?surveiId=$surveiId";
        $data['user'] = akses();

        $data['last_no'] = $this->db->query("select st.no from survei_tanya st where surveiId='$surveiId' order by no desc limit 1")->row_array();
        if ($data['last_no']) :
            $data['last_no'] = $data['last_no']['no'] + 1;
        else :
            $data['last_no'] = 1;
        endif;

        $this->form_validation->set_rules('kategori', 'kategori', 'required');
        $this->form_validation->set_rules('no', 'no', 'required');
        $this->form_validation->set_rules('pertanyaan', 'pertanyaan', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/survei/form_pertanyaan', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kategori = htmlspecialchars($this->input->post('kategori', true));
            $no = htmlspecialchars($this->input->post('no', true));
            $pertanyaan = htmlspecialchars($this->input->post('pertanyaan', true));
            $status = give_status('status');
            if ($no == 1) :
                $no = 0;
            elseif ($no > 1) :
                $no = $no - 1;
            endif;

            // echo $no;
            // die();

            $data = [
                'uniqid' => uniqid(),
                'surveiId' => $surveiId,
                'kategori' => htmlspecialchars($this->input->post('kategori', true)),
                'no' => $no,
                'pertanyaan' => htmlspecialchars($this->input->post('pertanyaan', true)),
                'account_created' => $this->session->userdata('account_id'),
                'status' => $status
            ];
            $this->db->insert('survei_tanya', $data);
            $this->reorder_questions($surveiId);

            success('Data anda berhasil disimpan');
            redirect("survei/pertanyaan?surveiId=$surveiId");
        }
    }

    public function editPertanyaan()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $pertanyaanId = $this->input->get('pertanyaanId', TRUE);
        $data['surveiId'] = $surveiId;
        $data['pertanyaanId'] = $pertanyaanId;

        $data['title'] = "Survei";
        $data['subtitle'] = "Kelola Survei";
        $data['form'] = "Form edit data pertanyaan";
        $data['action'] = "survei/editPertanyaan?surveiId=$surveiId&pertanyaanId=$pertanyaanId";
        $data['back'] = "survei/pertanyaan?surveiId=$surveiId";
        $data['user'] = akses();
        $data['data'] = $this->M_Survei->getByPertanyaanId($pertanyaanId);

        $this->form_validation->set_rules('kategori', 'kategori', 'required');
        $this->form_validation->set_rules('no', 'no', 'required');
        $this->form_validation->set_rules('pertanyaan', 'pertanyaan', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/survei/edit_pertanyaan', $data);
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
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $pertanyaanId);
            $this->db->update('survei_tanya');

            $this->reorder_questions($surveiId);

            success('Data anda berhasil diupdate');
            redirect("survei/pertanyaan?surveiId=$surveiId");
        }
    }

    public function hapusPertanyaan()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $pertanyaanId = $this->input->get('pertanyaanId', TRUE);

        $this->db->where('uniqid', $pertanyaanId);
        $this->db->delete('survei_tanya');

        $this->reorder_questions($surveiId);

        success('Data anda berhasil dihapus');
        redirect("survei/pertanyaan?surveiId=$surveiId");
    }

    private function reorder_questions($surveiId)
    {
        $questions = $this->M_Survei->get_all_questions($surveiId);
        $order = 1;

        foreach ($questions as $question) {
            $this->M_Survei->update_order($question['uniqid'], $order);
            $order++;
        }
    }

    // HASIL EVALUASI
    public function index_evaluasi()
    {
        $data['title'] = "Survei";
        $data['subtitle'] = "Hasil Survei";
        $data['table'] = "Daftar survei";
        // $data['data'] = $this->db->query('select * from survei')->result_array();
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            $account = $data['user']['account_id'];
        else :
            $account = null;
        endif;
        $data['data'] = $this->M_Survei->get_new(null, $account)->result_array();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/index_evaluasi', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function evaluasi()
    {
        $survei_id = $this->input->get('survei_id', TRUE);
        $data['title'] = "Survei";
        $data['subtitle'] = "Hasil Survei";
        $data['table'] = "Daftar survei";
        $data['kembali'] = base_url("survei/index_evaluasi");
        $data['user'] = akses();
        $data['survei'] = $this->M_Survei->getBySurveiId($survei_id);
        $data['result_all'] = $this->M_Survei->get_count_surveiid($survei_id)->row_array();
        $data['result_all_detail'] = $this->M_Survei->get_count_surveiid_no($survei_id)->result_array();
        $data['result_all_prodi'] = $this->M_Survei->get_count_surveiid_prodi($survei_id)->result_array();

        if (($data['result_all']['sangat_baik'] == 0)
            and ($data['result_all']['baik'] == 0)
            and ($data['result_all']['kurang'] == 0)
            and ($data['result_all']['sangat_kurang'] == 0)
        ) :
            error('Belum ada mahasiswa yang mengisi survei pada prodi ini');
            redirect("survei/index_evaluasi");
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/evaluasi', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function evaluasi_prodi()
    {
        $survei_id = $this->input->get('survei_id', TRUE);
        $prodi = $this->input->get('prodi', TRUE);
        $data['title'] = "Survei";
        $data['subtitle'] = "Hasil Survei";
        $data['table'] = "Daftar survei";
        $data['kembali'] = base_url("survei/evaluasi?survei_id=$survei_id");
        $data['user'] = akses();
        $data['survei'] = $this->M_Survei->getBySurveiId($survei_id);
        $data['result_all'] = $this->M_Survei->get_count_surveiid($survei_id, $prodi)->row_array();
        $data['result_all_detail'] = $this->M_Survei->get_count_surveiid_no($survei_id, $prodi)->result_array();
        if (($data['result_all']['sangat_baik'] == 0)
            and ($data['result_all']['baik'] == 0)
            and ($data['result_all']['kurang'] == 0)
            and ($data['result_all']['sangat_kurang'] == 0)
        ) :
            error('Belum ada mahasiswa yang mengisi survei pada prodi ini');
            redirect("survei/evaluasi?survei_id=$survei_id");
        endif;

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/survei/evaluasi_prodi', $data);
        $this->load->view('admin/templates/footer', $data);
    }
}
