<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengumuman extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Pengumuman');
    }

    public function index()
    {
        $data['title'] = "Pengumuman";
        $data['table'] = "Daftar data pengumuman";
        $data['action'] = "pengumuman/form";
        $data['user'] = akses();
        if ($data['user']['role'] == 'superadmin') :
            $account = null;
        else :
            $account =  $data['user']['account_id'];
        endif;
        $data['data'] = $this->M_Pengumuman->get(null, null, $account);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/pengumuman/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Pengumuman";
        $data['table'] = "Daftar data pengumuman";
        $data['form'] = "Formurlir tambah data pengumuman";
        $data['action'] = "pengumuman/form";

        $data['user'] = akses();

        $this->form_validation->set_rules('judul', 'judul', 'required',);
        $this->form_validation->set_rules('isi', 'isi pengumuman', 'required');
        $this->form_validation->set_rules('tgl', 'tgl pengumuman', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/pengumuman/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');
            $data = [
                'uniqid' => uniqid(),
                'judul' => htmlspecialchars($this->input->post('judul', true)),
                'isi' => $this->input->post('isi', true),
                'tgl' => htmlspecialchars($this->input->post('tgl', true)),
                'account_created' => $this->session->userdata('account_id'),
                'status' => $status
            ];
            $this->db->insert('pengumuman', $data);

            success('Data anda berhasil disimpan');
            redirect('pengumuman/form');
        endif;
    }

    public function edit()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;

        $data['title'] = "Pengumuman";
        $data['table'] = "Formulir edit data pengumuman";
        $data['action'] = "pengumuman/edit?id=$id";
        $data['user'] = akses();
        $data['data'] = $this->M_Pengumuman->getById($id);
        if ($data['user']['role'] != 'superadmin') {
            if ($data['data']['account_created'] != $data['user']['account_id'] and $data['data']['account_modified'] != $data['user']['account_id']) {
                error('Anda tidak berhak akses halaman ini');
                redirect('auth/logout');
            }
        }

        $this->form_validation->set_rules('judul', 'judul', 'required');
        $this->form_validation->set_rules('isi', 'isi', 'required');
        $this->form_validation->set_rules('tgl', 'tgl', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/pengumuman/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $judul = htmlspecialchars($this->input->post('judul', true));
            $isi = $this->input->post('isi', true);
            $tgl = htmlspecialchars($this->input->post('tgl', true));
            $status = give_status('status');

            $pengumuman = $this->M_Pengumuman->getById($id);

            $this->db->set('judul', $judul);
            $this->db->set('isi', $isi);
            $this->db->set('tgl', $tgl);
            $this->db->set('status', $status);
            $this->db->set('account_modified', $this->session->userdata('account_id'));
            $this->db->where('uniqid', $id);
            $this->db->update('pengumuman');
            success('Data anda berhasil diperbaharui');
            redirect("pengumuman/edit?id=$id");
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', TRUE);
        $this->db->where('uniqid', $id);
        $this->db->delete('pengumuman');
        success('Data anda berhasil dihapus');
        redirect('pengumuman');
    }
}
