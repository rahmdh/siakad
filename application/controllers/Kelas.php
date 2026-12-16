<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Kelas');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Kelas";
        $data['table'] = "List data kelas";
        $data['action'] = "kelas/form";

        $data['data'] = $this->M_Kelas->get();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/kelas/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Kelas";
        $data['form'] = "Form tambah data kelas";
        $data['action'] = "kelas/form";
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->form_validation->set_rules('nama_kelas', 'nama_kelas', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/kelas/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data = [
                'nama_kelas' => htmlspecialchars($this->input->post('nama_kelas', true)),
                'mode_kelas' => htmlspecialchars($this->input->post('mode_kelas', true))
            ];

            $cek = $this->db->query('select * from kelas where nama_kelas = "' . $data['nama_kelas'] . '"')->num_rows();
            if ($cek > 0) :
                error('Kelas yang anda input sudah tersedia');
                redirect('kelas/form');
            endif;

            $this->db->insert('kelas', $data);
            success('Data anda sukses disimpan');
            redirect('kelas');
        endif;
    }

    public function edit($id = null)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kelas";
        $data['form'] = "Form edit data kelas";
        $data['action'] = "kelas/edit/" . $id;

        $data['kelas'] = $this->M_Kelas->getById($id);

        $this->form_validation->set_rules('nama_kelas', 'nama_kelas', 'required');;
        $this->form_validation->set_rules('mode_kelas', 'mode_kelas', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/kelas/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama_kelas = htmlspecialchars($this->input->post('nama_kelas', true));
            $mode_kelas = htmlspecialchars($this->input->post('mode_kelas', true));
            $kelas_id = $this->uri->segment(3);
            $data['kelas'] = $this->M_Kelas->getById($kelas_id);

            if ($data['kelas']['nama_kelas'] != $nama_kelas) :
                $cek = $this->db->query('select * from kelas where nama_kelas = "' . $nama_kelas . '"')->num_rows();
                if ($cek > 0) :
                    error('Kelas yang anda input sudah tersedia');
                    redirect('kelas/edit/' . $kelas_id);
                endif;
            endif;

            $this->db->set('nama_kelas', $nama_kelas);
            $this->db->set('mode_kelas', $mode_kelas);
            $this->db->where('kelas_id', $kelas_id);
            $this->db->update('kelas');

            $this->db->set('nama_kelas', $nama_kelas);
            $this->db->where('nama_kelas', $data['kelas']['nama_kelas']);
            $this->db->update('jadwal');

            $this->db->set('nama_kelas', $nama_kelas);
            $this->db->where('nama_kelas', $data['kelas']['nama_kelas']);
            $this->db->update('krs');

            success('Data anda berhasil diupdate');
            redirect('kelas');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('kelas_id', $id);
        $this->db->delete('kelas');
        success('Data anda berhasil dihapus');
        redirect('kelas');
    }
}
