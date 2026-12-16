<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Mhs_bayar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_Bayar');
        $this->load->model('M_Ukt');
        $this->load->model('M_Periode');
    }
    public function index()
    {
        date_default_timezone_set("Asia/Bangkok");
        $data['title'] = "Bayar Uang Kuliah";
        $data['table'] = "Informasi Data Tagihan";
        $data['form'] = "Form Tambah Data  Batas SKS";
        $data['action'] = "mhs_bayar";
        $data['user'] = akses();

        $date = date("Y-m-d");
        $date_3 = date('Y-m-d', strtotime($date . ' + 14 days'));
        $time = date("H:i:s");
        $start =  $date . ' ' . $time;
        $end =  $date_3 . ' ' . $time;

        $data['jadwalBAYAR'] = $this->M_Periode->getBySemester($data['user']['semester']);
        // Cek punya tagihan di h2h_tagihan gk ?
        $data['cekTagihan'] = $this->M_Bayar->cekTagihan($data['user']['username'], $start, $end)->num_rows();
        if ($data['cekTagihan'] > 0) :
            $data['data'] = $this->M_Bayar->cekTagihan($data['user']['username'], $start, $end)->row_array();
            $data['rincian'] = $this->db->query('SELECT * from h2h_rincian where tagihan_id = "' . $data['data']['tagihan_id'] . '"')->result_array();
        else :
            $data['cekSemesterIni'] = $this->M_Bayar->bayarSemester($data['user']['username'], $data['user']['semester'])->num_rows();
            if ($data['cekSemesterIni'] == 0) :
            // $data['belum_bayar'] = $this->M_Bayar->getRiwayatBelumBayar($data['user']['username'], $data['user']['semester'])->result_array();
            else :
                $data['cekSemesterIni'] = $this->M_Bayar->bayarSemester($data['user']['username'], $data['user']['semester'])->row_array();
            endif;

        endif;

        // $this->form_validation->set_rules('no_bayar', 'no_bayar', 'required');

        // if ($this->form_validation->run() == false) :
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_bayar/index', $data);
        $this->load->view('admin/templates/footer', $data);
        // else :
        //     $date = date("Y-m-d");
        //     $date_3 = date('Y-m-d', strtotime($date . ' + 14 days'));
        //     $time = date("H:i:s");
        //     $time1 = date("H:i:s");
        //     $uniqid = md5(uniqid());

        //     $jadwalBAYAR = $this->M_Periode->getBySemester($data['user']['semester']);
        //     $tgl_skarang = date('Y-m-d', strtotime($date));
        //     $tgl_skarang1 = date('Y-m-d', strtotime($date_3));
        //     $tgl_mulai_bayar = date('Y-m-d', strtotime($jadwalBAYAR['tgl_mulai_bayar']));
        //     $tgl_akhir_bayar = date('Y-m-d', strtotime($jadwalBAYAR['tgl_akhir_bayar']));

        //     // if (($tgl_skarang >= $tgl_mulai_bayar) && ($tgl_skarang <= $tgl_akhir_bayar)) {
        //     //     echo "dalam jadwal";
        //     // } else {
        //     //     error('Maaf jadwal pembayaran telah berakhir');
        //     //     redirect('mhs_bayar');
        //     // }

        //     if (($tgl_skarang < $tgl_mulai_bayar or $tgl_skarang > $tgl_akhir_bayar)) {
        //         error('Maaf jadwal pembayaran telah berakhir');
        //         redirect('mhs_bayar');
        //     }

        //     if ($tgl_skarang1 > $tgl_akhir_bayar) :
        //         $date_3 = $jadwalBAYAR['tgl_akhir_bayar'];
        //         $time1 = '23:59:59';
        //     endif;

        //     $data1 = [
        //         'tagihan_id' => $uniqid,
        //         'no_bayar' => $data['user']['username'],
        //         'nim' => $data['user']['username'],
        //         'semester' => $data['user']['semester'],
        //         'start' => $date . ' ' . $time,
        //         'end' => $date_3 . ' ' . $time1,
        //         'urutan' => 1,
        //         'total_nominal' => htmlspecialchars($this->input->post('total_nominal', true)),
        //         'status_bayar' => 'unpaid',
        //         'jenis' => 'UKT'
        //     ];

        //     $cekTagihan = $this->M_Bayar->cekTagihan($data['user']['username'], $data1['start'], $data1['end'])->num_rows();
        //     if ($cekTagihan > 0) :
        //         error('<b>Tagihan anda sudah ada</b>, mohon selesaikan tagihan anda sebelumnya terlebih dahulu');
        //         redirect('mhs_bayar');
        //     endif;

        //     $this->db->insert('h2h_tagihan', $data1);
        //     $h2h_rincian = $this->input->post('h2h_rincian');
        //     foreach ($h2h_rincian as $row1) :
        //         $data2 = [
        //             'tagihan_id' => $uniqid,
        //             'kode_rincian' => $row1['rincian'],
        //             'semester' => $row1['semester'],
        //             'nominal' =>  $row1['nominal']
        //         ];
        //         $this->db->insert('h2h_rincian', $data2);
        //     endforeach;

        //     successbutton('Tagihan anda sukses dibuat, silahkan lakukan pembayaran sesuai dengan tata cara pembayaran yang telah disediakan pada halaman ini, Terimakasih');
        //     redirect('mhs_bayar');
        // endif;
    }

    public function edit($id = null)
    {
        $data['title'] = "Bayar Uang Kuliah";
        $data['table'] = "Form Edit Data batas";
        $data['action'] = "batas/edit/" . $id;
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;
        $data['batas'] = $this->M_Bayar->getById($id);
        $this->form_validation->set_rules('ipk_min', 'ipk_min', 'required');
        $this->form_validation->set_rules('batas_sks', 'batas_sks', 'required|numeric');
        if ($this->form_validation->run() == false) {
            $this->load->view('admin/templates/header', $data);
            $this->load->view('admin/templates/sidebar', $data);
            $this->load->view('admin/templates/navbar', $data);
            $this->load->view('admin/module/batas/edit', $data);
            $this->load->view('admin/templates/footer', $data);
        } else {
            $batas_sks = htmlspecialchars($this->input->post('batas_sks', true));
            $ipk_min = htmlspecialchars($this->input->post('ipk_min', true));
            $batas_id = $this->uri->segment(3);
            $this->db->set('batas_sks', $batas_sks);
            $this->db->set('ipk_min', $ipk_min);
            $this->db->where('batas_id', $batas_id);
            $this->db->update('batas');
            success('Data anda berhasil diupdate');
            redirect('batas');
        }
    }

    public function history()
    {
        $data['title'] = "Bayar Uang Kuliah";
        $data['table'] = "Riwayat Pembayaran";
        $data['user'] = akses();
        $data['jadwalBAYAR'] = $this->M_Periode->getBySemester($data['user']['semester']);
        $data['data'] = $this->M_Bayar->history($data['user']['username']);

        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/templates/navbar', $data);
        $this->load->view('admin/module/mhs_bayar/history', $data);
        $this->load->view('admin/templates/footer', $data);
    }

    public function hapus($id)
    {
        $data['user'] = akses();
        if ($data['user']['role'] == 'prodi') :
            error('anda tidak berhak mengakses module ini');
            redirect('app');
        endif;
        $this->db->where('batas_id', $id);
        $this->db->delete('batas');
        success('Data anda berhasil dihapus');
        redirect('batas');
    }
}
