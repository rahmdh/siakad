<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ruang extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Ruang');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Ruang Kelas";
        $data['table'] = "List data ruang kelas";
        $data['action'] = "ruang/form";

        $data['data'] = $this->M_Ruang->get();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/ruang/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Ruang Kelas";
        $data['form'] = "Form tambah data ruang kelas";
        $data['action'] = "ruang/form";
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->form_validation->set_rules('nama_ruang', 'nama_ruang', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/ruang/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $data = [
                'nama_ruang' => htmlspecialchars($this->input->post('nama_ruang', true)),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true))
            ];

            $cek = $this->db->query('select * from ruang where nama_ruang = "' . $data['nama_ruang'] . '"')->num_rows();
            if ($cek > 0) :
                error('ruang yang anda input sudah tersedia');
                redirect('ruang/form');
            endif;

            $this->db->insert('ruang', $data);
            success('Data anda sukses disimpan');
            redirect('ruang');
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
        $data['subtitle'] = "Ruang Kelas";
        $data['form'] = "Form edit data ruang kelas";
        $data['action'] = "ruang/edit/" . $id;

        $data['ruang'] = $this->M_Ruang->getById($id);

        $this->form_validation->set_rules('nama_ruang', 'nama_ruang', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/ruang/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama_ruang = htmlspecialchars($this->input->post('nama_ruang', true));
            $keterangan = htmlspecialchars($this->input->post('keterangan', true));
            $ruang_id = $this->uri->segment(3);
            $data['ruang'] = $this->M_Ruang->getById($ruang_id);

            if ($data['ruang']['nama_ruang'] != $nama_ruang) :
                $cek = $this->db->query('select * from ruang where nama_ruang = "' . $nama_ruang . '"')->num_rows();
                if ($cek > 0) :
                    error('ruang yang anda input sudah tersedia');
                    redirect('ruang/edit/' . $ruang_id);
                endif;
            endif;

            $this->db->set('nama_ruang', $nama_ruang);
            $this->db->set('keterangan', $keterangan);
            $this->db->where('ruang_id', $ruang_id);
            $this->db->update('ruang');
            success('Data anda berhasil diupdate');
            redirect('ruang');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('ruang_id', $id);
        $this->db->delete('ruang');
        success('Data anda berhasil dihapus');
        redirect('ruang');
    }
}
