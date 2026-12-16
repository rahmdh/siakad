<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ekivalensi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Ekivalensi');
        $this->load->model('M_Kurikulum');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
    }

    public function index()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Ekivalensi Kurikulum";
        $data['table'] = "List data ekivalensi kurikulum";
        $data['action'] = "ekivalensi/form";

        $data['user'] = akses();
        $data['data'] = $this->M_Ekivalensi->get();

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/ekivalensi/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function form()
    {
        $data['title'] = "Master Data";
        $data['subtitle'] = "Ekivalensi Kurikulum";
        $data['form'] = "Form tambah data ekivalensi kurikulum";
        $data['action'] = "ekivalensi/form";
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

		$this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');
		$this->form_validation->set_rules('kurikulum_lama', 'kurikulum_lama', 'required');
		$this->form_validation->set_rules('kurikulum_baru', 'kurikulum_baru', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/ekivalensi/form', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
            $kurikulum_lama = htmlspecialchars($this->input->post('kurikulum_lama', true));
            $kurikulum_baru = htmlspecialchars($this->input->post('kurikulum_baru', true));

            $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('ekivalensi');
                endif;
            endif;

            $data = [
                'kode_prodi'		=> $kode_prodi,
                'kurikulum_lama'	=> $kurikulum_lama,
                'kurikulum_baru'	=> $kurikulum_baru,
                'user_created'		=> $data['user']['id']
            ];

			$cek = $this->M_Ekivalensi->cek($kode_prodi, $kurikulum_lama, $kurikulum_baru, null);
            if ($cek !== null) :
                error('Sudah tersedia ekivalensi data yang anda inputkan');
                redirect('ekivalensi');
            endif;

            $this->db->insert('ekivalensi_kurikulum', $data);
            success('Data anda sukses disimpan');
            redirect('ekivalensi');
        endif;
    }

    // public function edit($id = null)
    // {
    //     $data['title'] = "Master Data";
    //     $data['subtitle'] = "Ekivalensi Kurikulum";
    //     $data['form'] = "Form edit data ekivalensi kurikulum";
    //     $data['action'] = "ekivalensi/edit/" . $id;

    //     $data['user'] = akses();

    //     if ($data['user']['role'] == 'prodi') :
    //         error('anda tidak berhak mengakses module ini');
    //         redirect('app');
    //     endif;

	// 	if ($data['user']['role'] == 'fakultas') :
    //         $fakultas = $data['user']['fakultas'];
    //     else :
    //         $fakultas = null;
    //     endif;

    //     $data['prodi'] = $this->M_Prodi->get_on($fakultas);
		
    //     $data['ekivalensi'] = $this->M_Ekivalensi->getById($id);

	// 	$data['data_prodi'] = $this->M_Prodi->getByKode($data['ekivalensi']['kode_prodi']);
    //     if ($this->session->userdata('role') == 'fakultas') :
    //         if ($data['data_prodi']['kode_fakultas'] != $data['user']['fakultas']) :
    //             error('anda tidak berhas mengakses modul ini');
    //             redirect('ekivalensi');
    //         endif;
    //     endif;

    //     $this->form_validation->set_rules('kode_prodi', 'kode_prodi', 'required');
	// 	$this->form_validation->set_rules('kurikulum_lama', 'kurikulum_lama', 'required');
	// 	$this->form_validation->set_rules('kurikulum_baru', 'kurikulum_baru', 'required');
    //     if ($this->form_validation->run() == false) {
    //         $this->load->view('admin/templates/header', $data);
    //         $this->load->view('admin/templates/sidebar', $data);
    //         $this->load->view('admin/templates/navbar', $data);
    //         $this->load->view('admin/module/ekivalensi/edit', $data);
    //         $this->load->view('admin/templates/footer', $data);
    //     } else {
    //         $kode_prodi = htmlspecialchars($this->input->post('kode_prodi', true));
    //         $kurikulum_lama = htmlspecialchars($this->input->post('kurikulum_lama', true));
    //         $kurikulum_baru = htmlspecialchars($this->input->post('kurikulum_baru', true));

    //         $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
    //         if ($this->session->userdata('role') == 'fakultas') :
    //             if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
    //                 error('anda tidak berhas mengakses modul ini');
    //                 redirect('ekivalensi');
    //             endif;
    //         endif;

    //         $ekivalensi_id = $this->uri->segment(3);
    //         $ekivalensi = $this->M_Ekivalensi->getById($ekivalensi_id);

	// 		$cek = $this->M_Ekivalensi->cek($kode_prodi, $kurikulum_lama, $kurikulum_baru, $ekivalensi_id);
    //         if ($cek !== null) :
    //             error('Sudah tersedia ekivalensi data yang anda inputkan');
    //             redirect('ekivalensi/edit/' . $ekivalensi_id);
    //         endif;
			
	// 		if($kode_prodi != $ekivalensi['kode_prodi'] OR $kurikulum_lama != $ekivalensi['kurikulum_lama'] OR $kurikulum_baru != $ekivalensi['kurikulum_baru']):
	// 			$this->db->set('user_created', $data['user']['no']);
	// 		endif;

    //         $this->db->set('kode_prodi', $kode_prodi);
    //         $this->db->set('kurikulum_lama', $kurikulum_lama);
    //         $this->db->set('kurikulum_baru', $kurikulum_baru);
    //         $this->db->where('id', $ekivalensi_id);
    //         $this->db->update('ekivalensi_kurikulum');
    //         success('Data anda berhasil diupdate');
    //         redirect('ekivalensi');
    //     }
    // }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('ekivalensi');
        endif;

        $ekivalensi = $this->M_Ekivalensi->getById($id);
        if ($ekivalensi) :
            $kode_prodi = $ekivalensi['kode_prodi'];
            $data_prodi = $this->M_Prodi->getByKode($kode_prodi);
            if ($this->session->userdata('role') == 'fakultas') :
                if ($data_prodi['kode_fakultas'] != $data['user']['fakultas']) :
                    error('anda tidak berhas mengakses modul ini');
                    redirect('ekivalensi');
                endif;
            endif;

            $this->db->where('id', $id);
            $this->db->delete('ekivalensi_kurikulum');
            success('Data anda berhasil dihapus');
            redirect('ekivalensi');
        endif;
    }

	public function get_kurikulum_baru_by_prodi()
	{
		$kode_prodi = $this->input->post('kode_prodi');
		// Ambil data kurikulum berdasarkan kode prodi
		$kurikulum = $this->M_Kurikulum->get($kode_prodi);
		echo json_encode($kurikulum);
	}

	public function get_kurikulum_lama_by_prodi()
	{
		$kode_prodi = $this->input->post('kode_prodi');
		$kurikulum_baru_id = $this->input->post('kurikulum_baru');

		// Ambil data kurikulum baru yang dipilih untuk mendapatkan tanggal mulai_berlaku
		$selected = $this->M_Kurikulum->getById($kurikulum_baru_id);
		if($selected) {
			$mulai_berlaku = $selected['mulai_berlaku'];
			// Ambil kurikulum untuk kode_prodi tersebut yang tanggal mulai_berlakunya lebih kecil dari kurikulum baru
			$kurikulum_lama = $this->M_Kurikulum->getKurikulumLamaByProdiAndDate($kode_prodi, $mulai_berlaku);
			echo json_encode($kurikulum_lama);
		} else {
			echo json_encode([]);
		}
	}




}
