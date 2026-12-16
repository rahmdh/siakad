<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Prodi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Prodi');
        $this->load->model('M_Fakultas');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Program Studi";
        $data['table'] = "List Data Program Studi";
        $data['form'] = "Form Tambah Data  Program Studi";
        $data['action'] = "prodi";

        $data['data'] = $this->M_Prodi->get();
        $data['fakultas'] = $this->M_Fakultas->get_on();
        $data['user'] = akses();

        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required|exact_length[5]|trim|is_unique[prodi.kode_prodi]', [
            'is_unique' => 'Kode prodi sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nama_prodi', 'Nama Prodi', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/prodi/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');

            $data = [
                'nama_prodi' => htmlspecialchars($this->input->post('nama_prodi', true)),
                'kode_prodi' => htmlspecialchars($this->input->post('kode_prodi', true)),
                'fakultasId' => htmlspecialchars($this->input->post('fakultasId', true)),
                'status' => $status
            ];
            $this->db->insert('prodi', $data);

            success('Data anda sukses disimpan');
            redirect('prodi');
        endif;
    }

    public function edit($id = null)
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Program Studi";
        $data['table'] = "Form Edit Data prodi";
        $data['action'] = "prodi/edit/" . $id;

        $data['user'] = akses();
        $data['fakultas'] = $this->M_Fakultas->get_on();
        $data['prodi'] = $this->M_Prodi->getById($id);

        $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required|exact_length[5]');
        $this->form_validation->set_rules('nama_prodi', 'Nama_prodi', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/prodi/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama_prodi = htmlspecialchars($this->input->post('nama_prodi', true));
            $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
            $fakultasId = htmlspecialchars($this->input->post('fakultasId', true));
            $status = give_status('status');
            $prodi_id = $this->uri->segment(3);


            $prodi = $this->M_Prodi->getById($prodi_id);
            if ($prodi['kode_prodi'] != $kode_prodi) :
                $cek = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->row_array();
                if (!empty($cek)) :
                    error('Kode program studi yang anda input sudah ada. Silahkan cek kembali');
                    redirect('prodi/edit/' . $prodi_id);
                endif;
            endif;

            $this->db->set('nama_prodi', $nama_prodi);
            $this->db->set('kode_prodi', $kode_prodi);
            $this->db->set('fakultasId', $fakultasId);
            $this->db->set('status', $status);
            $this->db->where('prodi_id', $prodi_id);
            $this->db->update('prodi');

            success('Data anda berhasil diupdate');
            redirect('prodi');
        }
    }

    public function hapus($id)
    {
        $this->db->where('prodi_id', $id);
        $this->db->delete('prodi');
        success('Data anda berhasil dihapus');
        redirect('prodi');
    }
}
