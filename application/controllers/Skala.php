<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Skala extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Skala');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Skala Nilai";
        $data['table'] = "List Data Skala Nilai";
        $data['form'] = "Form Tambah Data  Skala Nilai";
        $data['action'] = "skala";

        $data['data'] = $this->M_Skala->get();
        $data['user'] = akses();

        $this->form_validation->set_rules('semester', 'semester', 'required');
        $this->form_validation->set_rules('nilai_huruf', 'Skala Nilai', 'required');

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/skala/index', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if ($data['user']['role'] == 'prodi') :
                error('anda tidak berhak mengakses module ini');
                redirect('app');
            endif;

            $data = [
                'semester' => htmlspecialchars($this->input->post('semester', true)),
                'nilai_huruf' => htmlspecialchars($this->input->post('nilai_huruf', true)),
                'nilai_indeks' => htmlspecialchars($this->input->post('nilai_indeks', true)),
                'bobot_minimum' => htmlspecialchars($this->input->post('bobot_minimum', true)),
                'bobot_maksimum' => htmlspecialchars($this->input->post('bobot_maksimum', true)),
                'tgl_mulai_efektif' => htmlspecialchars($this->input->post('tgl_mulai_efektif', true)),
                'tgl_akhir_efektif' => htmlspecialchars($this->input->post('tgl_akhir_efektif', true)),
                'semester' => htmlspecialchars($this->input->post('semester', true))
            ];
            $this->db->insert('skala', $data);

            success('Data anda sukses disimpan');
            redirect('skala');
        endif;
    }

    public function edit($id = null)
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Skala Nilai";
        $data['table'] = "Form Edit Data skala";
        $data['action'] = "skala/edit/" . $id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['skala'] = $this->M_Skala->getById($id);

        $this->form_validation->set_rules('semester', 'semester', 'required');
        $this->form_validation->set_rules('nilai_huruf', 'nilai_huruf', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/skala/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $semester = htmlspecialchars($this->input->post('semester', true));
            $nilai_huruf = htmlspecialchars($this->input->post('nilai_huruf', true));
            $nilai_indeks = htmlspecialchars($this->input->post('nilai_indeks', true));
            $bobot_minimum = htmlspecialchars($this->input->post('bobot_minimum', true));
            $bobot_maksimum = htmlspecialchars($this->input->post('bobot_maksimum', true));
            $tgl_mulai_efektif = htmlspecialchars($this->input->post('tgl_mulai_efektif', true));
            $tgl_akhir_efektif = htmlspecialchars($this->input->post('tgl_akhir_efektif', true));
            $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
            $skala_id = $this->uri->segment(3);

            $this->db->set('semester', $semester);
            $this->db->set('nilai_huruf', $nilai_huruf);
            $this->db->set('nilai_indeks', $nilai_indeks);
            $this->db->set('bobot_minimum', $bobot_minimum);
            $this->db->set('bobot_maksimum', $bobot_maksimum);
            $this->db->set('tgl_mulai_efektif', $tgl_mulai_efektif);
            $this->db->set('tgl_akhir_efektif', $tgl_akhir_efektif);
            $this->db->set('kode_prodi', $kode_prodi);
            $this->db->where('skala_id', $skala_id);
            $this->db->update('skala');

            success('Data anda berhasil diupdate');
            redirect('skala');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('skala_id', $id);
        $this->db->delete('skala');
        success('Data anda berhasil dihapus');
        redirect('skala');
    }
}
