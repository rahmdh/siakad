<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nonukt extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Nonukt');
    }

    public function index()
    {
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Biaya nonUKT";
        $data['table'] = "Daftar data biaya non-UKT";
        $data['form'] = "Form tambah data biaya non-UKT";
        $data['action'] = "nonukt";

        $data['data'] = $this->M_Nonukt->get();
        $data['user'] = akses();

        $this->form_validation->set_rules('nama', 'Nama biaya non-UKT', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal biaya non-UKT', 'required|numeric');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/nonukt/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');

            $data = [
                'nama' => htmlspecialchars($this->input->post('nama', true)),
                'nominal' => htmlspecialchars($this->input->post('nominal', true)),
                'status' => $status
            ];
            $this->db->insert('biaya_non_ukt', $data);

            success('Data anda berhasil disimpan');
            redirect('nonukt');
        endif;
    }

    public function edit()
    {
        $id = $this->input->get('id', TRUE);
        $data['title'] = "Keuangan";
        $data['subtitle'] = "Biaya nonUKT";
        $data['table'] = "Form edit data biaya non-UKT";
        $data['action'] = "nonukt/edit?id=$id";
        $data['user'] = akses();
        $data['data'] = $this->M_Nonukt->getById($id);

        $this->form_validation->set_rules('nama', 'Nama biaya non-UKT', 'required');
        $this->form_validation->set_rules('nominal', 'Nominal biaya non-UKT', 'required|numeric');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/nonukt/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $nama = htmlspecialchars($this->input->post('nama', true));
            $nominal = htmlspecialchars($this->input->post('nominal', true));
            $status = give_status('status');

            $this->db->set('nama', $nama);
            $this->db->set('nominal', $nominal);
            $this->db->set('status', $status);
            $this->db->where('id', $id);
            $this->db->update('biaya_non_ukt');
            success('Data anda berhasil diperbaharui');
            redirect("nonukt/edit?id=$id");
        }
    }

    public function hapus()
    {
        $id = $this->input->get('id', TRUE);
        $this->db->where('id', $id);
        $this->db->delete('biaya_non_ukt');
        success('Data anda berhasil dihapus');
        redirect('nonukt');
    }
}
