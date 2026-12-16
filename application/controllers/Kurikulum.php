<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kurikulum extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Kurikulum');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['table'] = "List data kurikulum";
        $data['action'] = "kurikulum/form";
        $data['action_import'] = "kurikulum/import";

        $data['user'] = akses();
        $a = "";
        if ($this->session->userdata('role') == 'prodi') :
            $a = $data['user']['prodi'];
        endif;

        $data['data'] = $this->M_Kurikulum->get($a);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/kurikulum/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('anda tidak berhak akses halaman ini');
            redirect('kurikulum');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['form'] = "Form tambah data kurikulum";
        $data['action'] = "kurikulum/form";
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $this->form_validation->set_rules('nama', 'nama', 'required|is_unique[kurikulum.nama]', [
            'is_unique' => 'Nama kurikulum sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('mulai_berlaku', 'mulai_berlaku', 'required');
        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/kurikulum/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
            $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('kurikulum');
                endif;
            endif;

            $data = [
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'mulai_berlaku' => htmlspecialchars($this->input->post('mulai_berlaku', true)),
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true))
            ];

            $cek = $this->db->query('select * from kurikulum where mulai_berlaku = "' . $data['mulai_berlaku'] . '" and kode_prodi = ' . $data['kode_prodi'])->num_rows();
            if ($cek > 0) :
                error('Sudah tersedia kurikulum di periode dan prodi yang anda masukkan');
                redirect('kurikulum');
            endif;

            $this->db->insert('kurikulum', $data);
            success('Data anda sukses disimpan');
            redirect('kurikulum');
        endif;
    }

    public function edit($id = null)
    {
        if ($this->session->userdata('role') == 'prodi') :
            error('anda tidak berhak akses halaman ini');
            redirect('kurikulum');
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Kurikulum & MK";
        $data['form'] = "Form edit data kurikulum";
        $data['action'] = "kurikulum/edit/" . $id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['kurikulum'] = $this->M_Kurikulum->getById($id);
        if ($data['user']['role'] == 'fakultas') :
            $fakultas = $data['user']['fakultas'];
        else :
            $fakultas = null;
        endif;
        $data['prodi'] = $this->M_Prodi->get_on($fakultas);

        $this->form_validation->set_rules('nama', 'nama', 'required');
        $this->form_validation->set_rules('mulai_berlaku', 'mulai_berlaku', 'required');
        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/kurikulum/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama = htmlspecialchars($this->input->post('nama', true));
            $mulai_berlaku = htmlspecialchars($this->input->post('mulai_berlaku', true));
            $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
            $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('kurikulum');
                endif;
            endif;
            $kurikulum_id = $this->uri->segment(3);
            $kurikulum = $this->M_Kurikulum->getById($kurikulum_id);

            if ($mulai_berlaku != $kurikulum['mulai_berlaku'] or $kode_prodi != $kurikulum['kode_prodi']) :
                $cek = $this->db->query('select * from kurikulum where mulai_berlaku = "' . $mulai_berlaku . '" and kode_prodi = ' . $kode_prodi)->num_rows();
                if ($cek > 0) :
                    error('Sudah tersedia kurikulum di periode dan prodi yang anda masukkan');
                    redirect('kurikulum/edit/' . $kurikulum_id);
                endif;
            endif;


            $this->db->set('nama', $nama);
            $this->db->set('mulai_berlaku', $mulai_berlaku);
            $this->db->set('kode_prodi', $kode_prodi);
            $this->db->where('kurikulum_id', $kurikulum_id);
            $this->db->update('kurikulum');
            success('Data anda berhasil diupdate');
            redirect('kurikulum');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('kurikulum');
        endif;

        $kurikulum = $this->M_Kurikulum->getById($id);
        if ($kurikulum) :
            $kode_prodi = $kurikulum['kode_prodi'];
            $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('kurikulum');
                endif;
            endif;

            $this->db->where('kurikulum_id', $id);
            $this->db->delete('kurikulum');
            success('Data anda berhasil dihapus');
            redirect('kurikulum');
        endif;
    }
}
