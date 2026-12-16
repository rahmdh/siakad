<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokumen extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Dokumen');
    }

    public function index()
    {
        $data['title'] = "Dokumen";
        $data['table'] = "Daftar data dokumen";
        $data['action'] = "dokumen/form";
        $data['user'] = akses();
        if ($data['user']['role'] == 'superadmin') :
            $account = null;
        else :
            $account =  $data['user']['account_id'];
        endif;
        $data['data'] = $this->M_Dokumen->get(null, null, $account);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/dokumen/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Dokumen";
        $data['table'] = "Daftar data dokumen";
        $data['form'] = "Formurlir tambah data dokumen";
        $data['action'] = "dokumen/form";

        $data['user'] = akses();

        $this->form_validation->set_rules('judul', 'judul', 'required',);
        $this->form_validation->set_rules('keterangan', 'keterangan dokumen', 'required');
        $this->form_validation->set_rules('tgl', 'tgl dokumen', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dokumen/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $upload_file = $_FILES['dokumen']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/doc/';
                $config['allowed_types'] = 'word|pdf|xls|xlsx|jpg|jpeg|png';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('dokumen')) :
                    $nama_file = $this->upload->data('file_name');
                else :
                    $this->session->set_flashdata('message', 'Swal.fire("' . $this->upload->display_errors() . '")');
                    redirect('dokumen/form');
                endif;
            endif;

            $status = give_status('status');
            $data = [
                'uniqid' => uniqid(),
                'judul' => htmlspecialchars($this->input->post('judul', true)),
                'keterangan' => $this->input->post('keterangan', true),
                'tgl' => htmlspecialchars($this->input->post('tgl', true)),
                'nama_file' => $nama_file,
                'account_created' => $this->session->userdata('account_id'),
                'status' => $status
            ];
            $this->db->insert('dokumen', $data);
            success('Data anda berhasil ditambahkan');
            redirect('dokumen/form');
        endif;
    }

    public function edit()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;

        $data['title'] = "Dokumen";
        $data['table'] = "Formulir edit data dokumen";
        $data['action'] = "dokumen/edit?id=$id";
        $data['user'] = akses();
        $data['data'] = $this->M_Dokumen->getById($id);
        if ($data['user']['role'] != 'superadmin') {
            if ($data['data']['account_created'] != $data['user']['account_id'] and $data['data']['account_modified'] != $data['user']['account_id']) {
                error('Anda tidak berhak akses halaman ini');
                redirect('auth/logout');
            }
        }

        $this->form_validation->set_rules('judul', 'judul', 'required');
        $this->form_validation->set_rules('keterangan', 'keterangan', 'required');
        $this->form_validation->set_rules('tgl', 'tgl', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/dokumen/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $id = $this->input->get('id', TRUE);
            $data['uniqid'] = $id;
            $data['data'] = $this->M_Dokumen->getById($id);

            $upload_file = $_FILES['dokumen']['name'];
            if (!empty($upload_file)) :
                $config['upload_path'] = './assets/doc/';
                $config['allowed_types'] = 'word|pdf|xls|xlsx|jpg|jpeg|png';
                $config['max_size']     = '5120';
                $config['encrypt_name'] = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('dokumen')) :
                    $old_file = $data['data']['nama_file'];
                    if (!empty($old_file)) :
                        unlink(FCPATH . 'assets/doc/' . $old_file);
                    endif;

                    $nama_file = $this->upload->data('file_name');
                    $this->db->set('nama_file', $nama_file);
                else :
                    $this->session->set_flashdata('message', 'Swal.fire("' . $this->upload->display_errors() . '")');
                    redirect("dokumen/edit?id=$id");
                endif;
            endif;

            $judul = htmlspecialchars($this->input->post('judul', true));
            $keterangan = $this->input->post('keterangan', true);
            $tgl = htmlspecialchars($this->input->post('tgl', true));
            $status = give_status('status');

            $this->db->set('judul', $judul);
            $this->db->set('keterangan', $keterangan);
            $this->db->set('tgl', $tgl);
            $this->db->set('status', $status);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $id);
            $this->db->update('dokumen');
            success('Data anda berhasil diperbaharui');
            redirect("dokumen/edit?id=$id");
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', TRUE);
        $data['data'] = $this->M_Dokumen->getById($id);
        $old_file = $data['data']['nama_file'];
        if (!empty($old_file)) :
            unlink(FCPATH . 'assets/doc/' . $old_file);
        endif;

        $this->db->where('uniqid', $id);
        $this->db->delete('dokumen');
        success('Data anda berhasil dihapus');
        redirect('dokumen');
    }
}
