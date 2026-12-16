<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dosen_profil extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Dosen');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Account');
    }

    public function index()
    {
        $id = $this->session->userdata('account_id');
        $data['title'] = "Profil Dosen";
        $data['form'] = "Form Edit Data Dosen";
        $data['action'] = "dosen_profil/edit/";

        $data['user'] = akses();
        $data['data'] = $this->M_Dosen->getById($id);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dosen_profil/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function edit()
    {
        $id = $this->session->userdata('account_id');
        $data['title'] = "Profil Dosen";
        $data['form'] = "Form Edit Data Dosen";
        $data['action'] = "dosen_profil/edit/";

        $data['user'] = akses();
        $data['data'] = $this->M_Dosen->getById($id);

        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'email', 'required');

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
            $this->load->view('admin/module/dosen_profil/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $upload_file = $_FILES['uploadImg2']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/profile/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('uploadImg2')) :
                    $data['data'] = $this->M_Dosen->getById($id);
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
                    redirect('dosen_profil/edit');
                endif;
            endif;

            $nama = htmlspecialchars($this->input->post('nama', true));
            $jk = htmlspecialchars($this->input->post('jk', true));
            $no_hp = htmlspecialchars($this->input->post('no_hp', true));
            $email = htmlspecialchars($this->input->post('email', true));

            $password3 = htmlspecialchars($this->input->post('password3', true));

            if ($password3 != null) :
                $password = password_hash($password3, PASSWORD_DEFAULT);
                $this->db->set('password', $password);
            endif;

            $dosen_id = $this->session->userdata('account_id');
            $data['dosen'] = $this->M_Dosen->getById($dosen_id);

            $this->db->set('nama', $nama);
            $this->db->set('email', $email);
            $this->db->where('account_id', $dosen_id);
            $this->db->update('account');

            $this->db->set('nama', $nama);
            $this->db->set('jk', $jk);
            $this->db->set('no_hp', $no_hp);
            $this->db->where('dosen_id', $dosen_id);
            $this->db->update('dosen');

            success('Data anda berhasil diupdate');
            redirect('dosen_profil');

            success('Data anda berhasil diupdate');
            redirect('dosen_profil');
        }
    }
}
