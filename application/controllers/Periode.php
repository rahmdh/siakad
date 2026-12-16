<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Periode extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Periode');
    }

    public function index()
    {
        // $data['title'] = "Master Data";
        $data['title'] = "Periode Perkuliahan";
        $data['table'] = "List data periode perkuliahan";
        $data['action'] = "periode/form";

        $data['data'] = $this->M_Periode->get();
        $data['user'] = akses();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/periode/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        // $data['title'] = "Master Data";
        $data['title'] = "Periode Perkuliahan";
        $data['form'] = "Form tambah data periode perkuliahan";
        $data['action'] = "periode/form";
        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->form_validation->set_rules('semester', 'semester', 'required|trim|is_unique[periode.semester]', [
            'is_unique' => 'semester anda sudah terdaftar!',
        ]);

        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/periode/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $status = give_status('status');
            $data = [
                'semester' => htmlspecialchars($this->input->post('semester', true)),
                'keterangan' => htmlspecialchars($this->input->post('keterangan', true)),
                'tgl_awal_kuliah' => htmlspecialchars($this->input->post('tgl_awal_kuliah', true)),
                'tgl_akhir_kuliah' => htmlspecialchars($this->input->post('tgl_akhir_kuliah', true)),
                'tgl_mulai_krs' => htmlspecialchars($this->input->post('tgl_mulai_krs', true)),
                'tgl_akhir_krs' => htmlspecialchars($this->input->post('tgl_akhir_krs', true)),
                'tgl_mulai_nilai' => htmlspecialchars($this->input->post('tgl_mulai_nilai', true)),
                'tgl_akhir_nilai' => htmlspecialchars($this->input->post('tgl_akhir_nilai', true)),
                'tgl_mulai_bayar' => htmlspecialchars($this->input->post('tgl_mulai_bayar', true)),
                'tgl_akhir_bayar' => htmlspecialchars($this->input->post('tgl_akhir_bayar', true)),
                'status' => $status
            ];
            $this->db->insert('periode', $data);

            if ($status == 'on') :
                $this->db->set('status', 'off');
                $this->db->where('semester !=', $data['semester']);
                $this->db->update('periode');
            endif;

            success('Data anda sukses disimpan');
            redirect('periode');
        endif;
    }

    public function edit($id = null)
    {
        // $data['title'] = "Master Data";
        $data['title'] = "Periode Perkuliahan";
        $data['form'] = "Form edit data periode perkuliahan";
        $data['action'] = "periode/edit/" . $id;

        $data['user'] = akses();

        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $data['periode'] = $this->M_Periode->getById($id);

        $this->form_validation->set_rules('semester', 'semester', 'required');;
        $this->form_validation->set_rules('keterangan', 'keterangan', 'required');
        $this->form_validation->set_rules('tgl_awal_kuliah', 'tgl_awal_kuliah', 'required');
        $this->form_validation->set_rules('tgl_akhir_kuliah', 'tgl_akhir_kuliah', 'required');
        $this->form_validation->set_rules('tgl_mulai_krs', 'tgl_mulai_krs', 'required');
        $this->form_validation->set_rules('tgl_akhir_krs', 'tgl_akhir_krs', 'required');
        $this->form_validation->set_rules('tgl_mulai_nilai', 'tgl_mulai_nilai', 'required');
        $this->form_validation->set_rules('tgl_akhir_nilai', 'tgl_akhir_nilai', 'required');
        $this->form_validation->set_rules('tgl_mulai_bayar', 'tgl_mulai_bayar', 'required');
        $this->form_validation->set_rules('tgl_akhir_bayar', 'tgl_akhir_bayar', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/periode/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $semester = htmlspecialchars($this->input->post('semester', true));
            $keterangan = htmlspecialchars($this->input->post('keterangan', true));
            $tgl_awal_kuliah = htmlspecialchars($this->input->post('tgl_awal_kuliah', true));
            $tgl_akhir_kuliah = htmlspecialchars($this->input->post('tgl_akhir_kuliah', true));
            $tgl_mulai_krs = htmlspecialchars($this->input->post('tgl_mulai_krs', true));
            $tgl_akhir_krs = htmlspecialchars($this->input->post('tgl_akhir_krs', true));
            $tgl_mulai_nilai = htmlspecialchars($this->input->post('tgl_mulai_nilai', true));
            $tgl_akhir_nilai = htmlspecialchars($this->input->post('tgl_akhir_nilai', true));
            $tgl_mulai_bayar = htmlspecialchars($this->input->post('tgl_mulai_bayar', true));
            $tgl_akhir_bayar = htmlspecialchars($this->input->post('tgl_akhir_bayar', true));
            $status = give_status('status');
            $periode_id = $this->uri->segment(3);

            $data['periode'] = $this->M_Periode->getById($periode_id);
            $semester_lama = $data['periode']['semester'];
            if ($semester_lama != $semester) :
                $cek = $this->db->query('select * from periode where semester = ' . $semester)->num_rows();
                if ($cek > 0) :
                    error('Semester yang anda input sudah ada');
                    redirect('periode/edit/' . $periode_id);
                endif;
            endif;

            $this->db->set('semester', $semester);
            $this->db->set('keterangan', $keterangan);
            $this->db->set('tgl_awal_kuliah', $tgl_awal_kuliah);
            $this->db->set('tgl_akhir_kuliah', $tgl_akhir_kuliah);
            $this->db->set('tgl_mulai_krs', $tgl_mulai_krs);
            $this->db->set('tgl_akhir_krs', $tgl_akhir_krs);
            $this->db->set('tgl_mulai_nilai', $tgl_mulai_nilai);
            $this->db->set('tgl_akhir_nilai', $tgl_akhir_nilai);
            $this->db->set('tgl_mulai_bayar', $tgl_mulai_bayar);
            $this->db->set('tgl_akhir_bayar', $tgl_akhir_bayar);
            $this->db->set('status', $status);
            $this->db->where('periode_id', $periode_id);
            $this->db->update('periode');

            if ($status == 'on') :
                $this->db->set('status', 'off');
                $this->db->where('semester !=', $semester);
                $this->db->update('periode');
            endif;

            if ($semester_lama != $semester) :
                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('akm');

                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('biaya_history');

                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('biaya_hutang');

                $this->db->set('mulai_semester', $semester);
                $this->db->where('mulai_semester', $semester_lama);
                $this->db->update('biaya_ukt');

                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('jadwal');

                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('krs');

                $this->db->set('periode', $semester);
                $this->db->where('periode', $semester_lama);
                $this->db->update('krs_status');

                $this->db->set('periode', $semester);
                $this->db->where('periode', $semester_lama);
                $this->db->update('krs_tolak');

                $this->db->set('mulai_berlaku', $semester);
                $this->db->where('mulai_berlaku', $semester_lama);
                $this->db->update('kurikulum');

                $this->db->set('mulai_semester', $semester);
                $this->db->where('mulai_semester', $semester_lama);
                $this->db->update('mahasiswa');

                $this->db->set('semester', $semester);
                $this->db->where('semester', $semester_lama);
                $this->db->update('skala');
            endif;

            success('Data anda berhasil diupdate');
            redirect('periode');
        }
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;

        $this->db->where('periode_id', $id);
        $this->db->delete('periode');
        success('Data anda berhasil dihapus');
        redirect('periode');
    }
}
