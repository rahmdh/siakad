<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ekivalensi_mk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Ekivalensi');
        $this->load->model('M_Prodi');
        $this->load->model('M_Import');
        $this->load->model('M_Kurikulum');
        $this->load->model('M_Mk');
    }

    public function index($id = null)
    {
		if (empty($id)) :
            redirect(404);
        endif;

        $data['title'] = "Master Data";
        $data['subtitle'] = "Ekivalensi Kurikulum";
        $data['table'] = "List data matakuliah";
        $data['user'] = akses();
        $data['action'] = "ekivalensi_mk/index/$id";
        $data['back'] = "ekivalensi";

        $data['ek'] = $this->M_Ekivalensi->getById($id);
        $data['data'] = $this->M_Ekivalensi->getMK($id);

        if ($this->session->userdata('role') == 'prodi' and $data['user']['prodi'] != $data['ek']['kode_prodi']) :
            error('anda tidak berhak akses halaman ini');
            redirect('ekivalensi');
        endif;

		$kl = $data['ek']['kurikulum_lama'];
		$kb = $data['ek']['kurikulum_baru'];

		$data['kl_mk'] = $this->M_Mk->get($kl);
		$data['kb_mk'] = $this->M_Mk->get($kb);

		$this->form_validation->set_rules('mk_lama', 'mk_lama', 'required');
        $this->form_validation->set_rules('mk_baru', 'mk_baru', 'required');
        if ($this->form_validation->run() == false) :
			$this->load->view('admin/templates/header', $data);
			$this->load->view('admin/templates/sidebar', $data);
			$this->load->view('admin/templates/navbar', $data);
			$this->load->view('admin/module/ekivalensi_mk/index', $data);
			$this->load->view('admin/templates/footer', $data);
		else:
			$id = $data['ek']['id'];
            $data = [
                'ekivalensik_id' => $id,
                'mk_lama' => htmlspecialchars($this->input->post('mk_lama', true)),
                'mk_baru' => htmlspecialchars($this->input->post('mk_baru', true)),
                'user_created' => $data['user']['id'],
            ];

            $this->db->insert('ekivalensi_mk', $data);
            success('Data anda sukses disimpan');
            redirect('ekivalensi_mk/index/' . $id);
		endif;
    }

    public function hapus($id = null)
    {
        if (empty($id) OR $this->session->userdata('role') == 'prodi') :
            redirect(404);
        endif;

		$data['em'] = $this->M_Ekivalensi->getMKById($id);

        $this->db->where('id', $id);
        $this->db->delete('ekivalensi_mk');

        success('Data anda berhasil dihapus');
        redirect('ekivalensi_mk/index/' . $data['em']['ekivalensik_id']);
    }
}
