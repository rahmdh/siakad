<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Batas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Batas');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Batas SKS";
        $data['table'] = "List Data Batas SKS";
        $data['form'] = "Form Tambah Data  Batas SKS";
        $data['action'] = "batas";

        $data['data'] = $this->M_Batas->get();
        $data['user'] = akses();

        $this->form_validation->set_rules('ipk_min', 'ipk_min', 'required');
        $this->form_validation->set_rules('batas_sks', 'Batas SKS', 'required|numeric');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/batas/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if ($data['user']['role'] == 'prodi') :
                error('anda tidak berhak mengakses module ini');
                redirect('app');
            endif;

            $data = [
                'batas_sks' => htmlspecialchars($this->input->post('batas_sks', true)),
                'ipk_min' => htmlspecialchars($this->input->post('ipk_min', true))
            ];
            $this->db->insert('batas', $data);

            success('Data anda sukses disimpan');
            redirect('batas');
        endif;
    }

    public function edit($id = null)
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Batas SKS";
        $data['table'] = "Form Edit Data batas";
        $data['action'] = "batas/edit/" . $id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['batas'] = $this->M_Batas->getById($id);

        $this->form_validation->set_rules('ipk_min', 'ipk_min', 'required');
        $this->form_validation->set_rules('batas_sks', 'batas_sks', 'required|numeric');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/batas/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $batas_sks = htmlspecialchars($this->input->post('batas_sks', true));
            $ipk_min = htmlspecialchars($this->input->post('ipk_min', true));
            $batas_id = $this->uri->segment(3);

            $this->db->set('batas_sks', $batas_sks);
            $this->db->set('ipk_min', $ipk_min);
            $this->db->where('batas_id', $batas_id);
            $this->db->update('batas');

            success('Data anda berhasil diupdate');
            redirect('batas');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('batas_id', $id);
        $this->db->delete('batas');
        success('Data anda berhasil dihapus');
        redirect('batas');
    }
}
