<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mitra extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Mitra');
    }

    public function index()
    {
        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Daftar Mitra";
        $data['table'] = "Daftar mitra kampus merdeka";
        $data['form'] = "Form tambah data  mitra kampus merdeka";
        $data['action'] = "mitra";

        $data['data'] = $this->M_Mitra->get(null)->result_array();
        $data['user'] = akses();

        $this->form_validation->set_rules('nama', 'nama', 'required');
        $this->form_validation->set_rules('alamat', 'alamat mitra', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mitra/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
                error('anda tidak berhak mengakses module ini');
                redirect('app');
            endif;
            $status = give_status('status');

            $data = [
                'kode_pt' => htmlspecialchars($this->input->post('kode_pt', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'alamat' => htmlspecialchars($this->input->post('alamat', true)),
                'status' =>  $status
            ];
            $this->db->insert('mitra', $data);

            success('Data anda sukses disimpan');
            redirect('mitra');
        endif;
    }

    public function edit()
    {
        $uniqid = $this->input->get('id', TRUE);
        $data['title'] = "Merdeka Belajar Kampus Merdeka";
        $data['subtitle'] = "Daftar Mitra";
        $data['table'] = "Form edit data mitra";
        $data['action'] = "mitra/edit?id=" . $uniqid;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['data'] = $this->M_Mitra->getById($uniqid);

        $this->form_validation->set_rules('nama', 'nama', 'required');
        $this->form_validation->set_rules('alamat', 'alamat', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mitra/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kode_pt = htmlspecialchars($this->input->post('kode_pt', true));
            $nama = htmlspecialchars($this->input->post('nama', true));
            $alamat = htmlspecialchars($this->input->post('alamat', true));
            $status = give_status('status');

            $this->db->set('kode_pt', $kode_pt);
            $this->db->set('nama', $nama);
            $this->db->set('alamat', $alamat);
            $this->db->set('status', $status);
            $this->db->where('uniqid', $uniqid);
            $this->db->update('mitra');

            success('Data anda berhasil diupdate');
            redirect('mitra');
        }
    }

    public function hapus()
    {
        $uniqid = $this->input->get('id', TRUE);
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi' or $data['user']['role'] == 'fakultas') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('uniqid', $uniqid);
        $this->db->delete('mitra');
        success('Data anda berhasil dihapus');
        redirect('mitra');
    }
}
