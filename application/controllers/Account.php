<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Account extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('datatables');
        $this->load->model('M_Account');
        $this->load->model('M_Prodi');
        $this->load->model('M_Fakultas');
    }

    public function index()
    {
        $data['title'] = "Manajemen User";
        $data['subtitle'] = "Admin";
        $data['table'] = "List data akun admin SIAKAD";
        $data['form'] = "Form Tambah Data Admin";
        $data['action'] = "account/index";

        $data['data'] = $this->M_Account->get_admin();
        $data['user'] = akses();

        if ($data['user']['role'] != 'superadmin') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['prodi'] = $this->M_Prodi->get_on();
        $data['fakultas'] = $this->M_Fakultas->get_on();
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[account.username]', [
            'is_unique' => 'username anda sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/account/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');
            $uniqid = uniqid();
            $password = '123456';

            $data = [
                'account_id' => $uniqid,
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'username' => htmlspecialchars($this->input->post('username', true)),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'role' => htmlspecialchars($this->input->post('role', true)),
                'prodi' => htmlspecialchars($this->input->post('prodi', true)),
                'fakultas' => htmlspecialchars($this->input->post('fakultas', true)),
                'status' => $status,
                'date_created' => time()
            ];

            if ($data['role'] == 'prodi' and empty($data['prodi'])) :
                error('Role prodi wajib pilih prodi terlebih dahulu');
                redirect('account');
            endif;

            if ($data['role'] == 'fakultas' and empty($data['fakultas'])) :
                error('Role fakultas wajib pilih fakultas terlebih dahulu');
                redirect('account');
            endif;


            $this->db->insert('account', $data);
            success('Data anda sukses disimpan');
            redirect('account');
        endif;
    }

    public function index_dosen()
    {
        $data['title'] = "Manajemen User";
        $data['subtitle'] = "Dosen";
        $data['table'] = "List data akun dosen SIAKAD";

        $data['data'] = $this->M_Account->get_dosen();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/account/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function index_mahasiswa()
    {
        $data['title'] = "Manajemen User";
        $data['subtitle'] = "Mahasiswa";
        $data['table'] = "List data akun mahasiswa SIAKAD";

        // $data['data'] = $this->M_Account->get_mahasiswa();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/account/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    function get_produk_json($id)
    {
        header('Content-Type: application/json');
        echo $this->M_Account->get_all_m($id);
    }

    public function edit($id = null)
    {
        $data['user'] = akses();
        $data['account'] = $this->M_Account->getById($id);
        $data['title'] = "Manajemen User";

        if ($data['account']['role'] == 'dosen') :
            $data['subtitle'] = "Dosen";
        elseif ($data['account']['role'] == 'mahasiswa') :
            $data['subtitle'] = "Mahasiswa";
        else :
            if ($data['user']['role'] != 'superadmin') :
                error('anda tidak berhak mengakses module ini');
                redirect('app');
            endif;
            $data['subtitle'] = "Admin";
        endif;

        $data['table'] = "Form Edit Data Account";
        $data['action'] = "account/edit/" . $id;
        $data['prodi'] = $this->M_Prodi->get_on();

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('role', 'Role', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/account/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama = htmlspecialchars($this->input->post('nama', true));
            $username = htmlspecialchars($this->input->post('username', true));
            $email = htmlspecialchars($this->input->post('email', true));
            $role = htmlspecialchars($this->input->post('role', true));
            if ($role == 'prodi') :
                $prodi = htmlspecialchars($this->input->post('prodi', true));
                if (empty($prodi)) :
                    error('Role prodi wajib pilih prodi terlebih dahulu');
                    redirect('account/edit/' . $id);
                endif;
                $this->db->set('prodi', $prodi);
            endif;
            $status = give_status('status');
            $account_id = $this->uri->segment(3);

            $password = $this->input->post('password');
            if (!empty($password)) :
                $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
                $this->db->set('password', $password);
            endif;

            $this->db->set('nama', $nama);
            $this->db->set('username', $username);
            if ($data['account']['role'] != 'dosen' or $data['account']['role'] != 'mahasiswa') :
                $this->db->set('email', $email);
                $this->db->set('role', $role);
            endif;
            $this->db->set('status', $status);
            $this->db->where('account_id', $account_id);
            $this->db->update('account');
            success('Data anda berhasil diupdate');
            if ($data['account']['role'] == 'dosen') :
                redirect('account/index_dosen');
            elseif ($data['account']['role'] == 'mahasiswa') :
                redirect('account/index_mahasiswa');
            else :
                redirect('account');
            endif;
        }
    }

    public function reset($id = null)
    {
        $password = '123456';
        $password = password_hash($password, PASSWORD_DEFAULT);

        $this->db->set('password', $password);
        $this->db->where('account_id', $id);
        $this->db->update('account');
        success('Reset password berhasil');
        redirect('account');
    }

    public function hapus($id)
    {
        $data['account'] = $this->M_Account->getById($id);
        if ($data['account']['role'] != 'dosen' or $data['account']['role'] != 'mahasiswa') :
            $old_file = $data['account']['foto'];
            if ($old_file) :
                unlink(FCPATH . 'assets/profile/' . $old_file);
            endif;

            $this->db->where('account_id', $id);
            $this->db->delete('account');
            success('Data anda berhasil dihapus');
        endif;
        redirect('account');
    }
}
