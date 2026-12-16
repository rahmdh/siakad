<?php
defined('BASEPATH') or exit('No direct script access allowed');

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Dosen extends CI_Controller
{
    private $filename = "import_data"; // Kita tentukan nama filenya

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Dosen');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
    }

    function get_produk_json()
    {
        header('Content-Type: application/json');
        echo $this->M_Dosen->get_all();
    }

    public function index()
    {
        $data['title'] = "Dosen";
        $data['table'] = "List Data Dosen";
        $data['form'] = "Form Tambah Data Dosen";
        $data['action'] = "dosen/form";
        $data['action_import'] = "dosen/import";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;

        $data['title'] = "Dosen";
        $data['form'] = "Form Tambah Data Dosen";
        $data['action'] = "dosen/form";
        $data['user'] = akses();

        $data['prodi'] = $this->M_Prodi->get_on();

        $this->form_validation->set_rules('nidn', 'nidn', 'required|trim|is_unique[dosen.nidn]', [
            'is_unique' => 'No registrasi dosen sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nama', 'Nama', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dosen/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data['user'] = akses();
            if ($data['user']['role'] != 'superadmin' and $data['user']['role'] != 'akademik') :
                error('Maaf anda tidak bisa mengakses fitur ini');
                redirect('app');
            endif;

            $status = give_status('status');
            $uniqid = uniqid();
            $password = '123456';

            $account = [
                'account_id' => $uniqid,
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('nidn', true)),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => 'dosen',
                'status' => $status,
                'date_created' => time()
            ];

            $cekAccount = $this->db->query('select * from account where username = "' . $account['username'] . '"')->num_rows();
            if ($cekAccount > 0) :
                error('NIDN telah digunakan di data account');
                redirect('dosen/form');
            endif;

            $this->db->insert('account', $account);

            $data = [
                'dosen_id' => $uniqid,
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'nidn' => htmlspecialchars($this->input->post('nidn', true)),
                'jk' => htmlspecialchars($this->input->post('jk', true)),
                'homebase' => htmlspecialchars($this->input->post('homebase', true)),
                'status' => $status
            ];
            $this->db->insert('dosen', $data);

            success('Data anda sukses disimpan');
            redirect('dosen');
        endif;
    }

    public function edit($id = null)
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;
        $data['title'] = "Dosen";
        $data['form'] = "Form Edit Data Dosen";
        $data['action'] = "dosen/edit/" . $id;

        $data['user'] = akses();
        $data['dosen'] = $this->M_Dosen->getById($id);
        $data['prodi'] = $this->M_Prodi->get_on();

        $this->form_validation->set_rules('nidn', 'nidn', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dosen/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama = htmlspecialchars($this->input->post('nama', true));
            $nidn = htmlspecialchars($this->input->post('nidn', true));
            $jk = htmlspecialchars($this->input->post('jk', true));
            $homebase = htmlspecialchars($this->input->post('homebase', true));
            $status = give_status('status');
            $dosen_id = $this->uri->segment(3);

            $data['dosen'] = $this->M_Dosen->getById($dosen_id);
            $nidn_lama = $data['dosen']['nidn'];
            if ($nidn_lama != $nidn) :
                $cek = $this->db->query('select * from dosen where nidn = "' . $nidn . '"')->num_rows();
                if ($cek > 0) :
                    error('No registrasi yang anda masukkan telah ada, mohon cek dan perbaiki kembali');
                    redirect('dosen/edit/' . $dosen_id);
                endif;

                $cekAccount = $this->db->query('select * from account where username = "' . $nidn . '"')->num_rows();
                if ($cekAccount > 0) :
                    error('NIDN telah digunakan di data account');
                    redirect('dosen/form');
                endif;
            endif;

            $this->db->set('nama', $nama);
            $this->db->set('username', $nidn);
            $this->db->set('status', $status);
            $this->db->where('account_id', $dosen_id);
            $this->db->update('account');

            $this->db->set('nama', $nama);
            $this->db->set('nidn', $nidn);
            $this->db->set('jk', $jk);
            $this->db->set('homebase', $homebase);
            $this->db->set('status', $status);
            $this->db->where('dosen_id', $dosen_id);
            $this->db->update('dosen');

            if ($nidn_lama != $nidn) :
                $this->db->set('nidn', $nidn);
                $this->db->where('nidn', $nidn_lama);
                $this->db->update('jadwal');

                $this->db->set('nidn', $nidn);
                $this->db->where('nidn', $nidn_lama);
                $this->db->update('krs');

                $this->db->set('nidn', $nidn);
                $this->db->where('nidn', $nidn_lama);
                $this->db->update('pa');
            endif;

            success('Data anda berhasil diupdate');
            redirect('dosen');
        }
    }

    public function hapus($id)
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;
        $data['dosen'] = $this->M_Dosen->getById($id);
        $old_file = $data['dosen']['foto'];
        if (!empty($old_file)) :
            unlink(FCPATH . 'assets/profile/' . $old_file);
        endif;

        $this->db->where('account_id', $id);
        $this->db->delete('account');

        $this->db->where('dosen_id', $id);
        $this->db->delete('dosen');

        $this->db->where('nidn', $data['dosen']['nidn']);
        $this->db->delete('pa');
        success('Data anda berhasil dihapus');
        redirect('dosen');
    }

    public function import()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;
        $data['title'] = "Dosen";
        $data['table'] = "Form Import Data";

        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_form()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;
        $data = array(); // Buat variabel $data sebagai array
        $data['user'] = akses();
        $data['title'] = "Dosen";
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
        $this->load->view('admin/module/dosen/import', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function import_action()
    {
        if ($this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas') :
            error('anda tidak berhak akses halaman ini');
            redirect('dosen');
        endif;
        $path = 'assets/admin/tmp/' . $this->filename . '.xlsx';
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($path); // Load file yang tadi diupload ke folder tmp
        $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        $data = array();
        $data_account = array();

        $numrow = 1;
        foreach ($sheet as $row) {
            if ($numrow > 1) {

                $uniqid = uniqid();
                array_push($data, array(
                    'dosen_id' => $uniqid,
                    'nama' => ucwords(strtolower($row['A'])),
                    'nidn' => $row['B'],
                    'jk' => $row['C'],
                    'homebase' => $row['D']
                ));

                if ($row['B']) :
                    $cekAccount = $this->db->query('select * from account where username = "' . $row['B'] . '"')->num_rows();
                    if ($cekAccount > 0) :
                        error('NIDN telah digunakan di data account');
                        redirect('dosen/import');
                    endif;
                endif;

                $password = '123456';
                array_push($data_account, array(
                    'account_id' => $uniqid,
                    'nama' => ucwords(strtolower($row['A'])),
                    'username' => $row['B'],
                    'password' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'dosen',
                    'date_created' => time()
                ));
            }

            $numrow++;
        }

        function myFilterAccount($var)
        {
            return ($var['username'] !== NULL && $var['username'] !== FALSE && $var['username'] !== "");
        }

        $data_account = array_filter($data_account, 'myFilterAccount');
        $this->M_Account->insert_multiple($data_account);

        function myFilter($var)
        {
            return ($var['nidn'] !== NULL && $var['nidn'] !== FALSE && $var['nidn'] !== "");
        }

        $data = array_filter($data, 'myFilter');
        $this->M_Import->insert_multiple($data);

        unlink($path);

        success('Data anda berhasil disimpan');
        redirect("dosen");
    }
}
