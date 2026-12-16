<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Fakultas extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Fakultas');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Fakultas";
        $data['table'] = "List data fakultas";
        $data['form'] = "Form tambah data fakultas";
        $data['action'] = "fakultas";

        $data['data'] = $this->M_Fakultas->get();
        $data['user'] = akses();

        $this->form_validation->set_rules('kode', 'kode', 'required|trim|is_unique[fakultas.kode]', [
            'is_unique' => 'Kode fakultas sudah terdaftar!',
        ]);
        $this->form_validation->set_rules('nama', 'Nama fakultas', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/fakultas/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');

            $data = [
                'uniqid' => uniqid(),
                'kode' => htmlspecialchars($this->input->post('kode', true)),
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'status' => $status
            ];
            $this->db->insert('fakultas', $data);

            success('Data anda berhasil disimpan');
            redirect('fakultas');
        endif;
    }

    public function edit()
    {
        $id = $this->input->get('id', TRUE);
        $data['uniqid'] = $id;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Fakultas";
        $data['table'] = "Form edit data fakultas";
        $data['action'] = "fakultas/edit?id=$id";
        $data['user'] = akses();
        $data['data'] = $this->M_Fakultas->getById($id);

        $this->form_validation->set_rules('kode', 'kode', 'required');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/fakultas/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $kode = htmlspecialchars($this->input->post('kode', true));
            $nama = htmlspecialchars($this->input->post('nama', true));
            $status = give_status('status');
            // $uniqid = $this->uri->segment(3);

            $fakultas = $this->M_Fakultas->getById($id);
            if ($fakultas['kode'] != $kode) :
                $cek = $this->db->query('select * from fakultas where kode = "' . $kode . '"')->row_array();
                if (!empty($cek)) :
                    error('Kode fakultas yang anda input sudah ada. Silahkan cek kembali');
                    redirect("fakultas/edit?id=$id");
                endif;
            endif;

            $this->db->set('nama', $nama);
            $this->db->set('kode', $kode);
            $this->db->set('status', $status);
            $this->db->where('uniqid', $id);
            $this->db->update('fakultas');
            success('Data anda berhasil diperbaharui');
            redirect("fakultas/edit?id=$id");
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', TRUE);
        $this->db->where('uniqid', $id);
        $this->db->delete('fakultas');
        success('Data anda berhasil dihapus');
        redirect('fakultas');
    }
}
