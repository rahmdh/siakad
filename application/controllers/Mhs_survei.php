<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mhs_survei extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Survei');
        $this->load->model('M_Prodi');
        $this->load->model('M_Mahasiswa');
    }

    public function index()
    {
        $data['title'] = "Survei";
        $data['table'] = "Daftar survei";
        $data['user'] = akses();
        $cek = $this->M_Mahasiswa->getByNimNew($data['user']['username']);
        $data['data'] = $this->M_Survei->get(null, $cek['kode_prodi'], $data['user']['semester']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_survei/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function isi()
    {
        $surveiId = $this->input->get('surveiId', TRUE);
        $data['surveiId'] = $surveiId;

        $data['title'] = "Survei";
        $data['table'] = "Daftar pertanyaan";
        $data['action'] = "mhs_survei/isi?surveiId=" . $surveiId;
        $data['user'] = akses();
        $nim = $data['user']['username'];
        $data['survei'] = $this->M_Survei->getBySurveiId($surveiId);
        $data['pertanyaan'] = $this->M_Survei->getPertanyaan($surveiId,  $nim, null);
        $data['pertanyaan_belum'] = $this->M_Survei->get_pertanyaan_belum($surveiId,  $nim)->num_rows();
        $cek = $this->db->query("
            select * from survei_jawab sj
            inner join survei_tanya st on st.uniqid=sj.stanya_id
            inner join survei s on s.uniqid=st.surveiId 
            WHERE s.uniqid='$surveiId' and sj.nim='$nim'")->num_rows();
        if (($data['survei']['status_survei'] == 'nonaktif'
            or ($data['survei']['status'] == 'off')
            or ($data['survei']['periode'] != $data['user']['semester'])
        ) and empty($cek)) :
            error('Maaf survei sudah ditutup. Terimakasih');
            redirect('mhs_survei');
        endif;

        $this->form_validation->set_rules('tes', 'tes', 'required');
        if ($this->form_validation->run() == false) :
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/mhs_survei/pertanyaan', $data);
            $this->load->view('admin/templates/footer', $data);
        else :
            if (
                $data['survei']['status_survei'] == 'nonaktif'
                or ($data['survei']['status'] == 'off')
                or ($data['survei']['periode'] != $data['user']['semester'])
            ) :
                error('Maaf survei sudah ditutup. Terimakasih');
                redirect('mhs_survei');
            endif;

            $data['user'] = akses();
            $stanya_id = $this->input->post('stanya_id');
            $jawaban = $this->input->post('jawaban');

            for ($i = 0; $i < count($stanya_id); $i++) {
                $cek = $this->db->query('select * from survei_jawab c where c.nim = "' . $data['user']['username'] . '" and stanya_id = "' . $stanya_id[$i] . '"')->num_rows();

                if ($cek < 1) :
                    $datasurvei = [
                        'uniqid' => uniqid(),
                        'stanya_id' => $stanya_id[$i],
                        'nim' => $data['user']['username'],
                        'jawaban' => $jawaban[$i]
                    ];

                    $this->M_Survei->create_survei_jawab($datasurvei);
                endif;
            }

            success('Data anda sukses disimpan');
            redirect("mhs_survei/isi?surveiId=$surveiId");
        endif;
    }
}
