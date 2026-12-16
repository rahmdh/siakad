<?php
defined('BASEPATH') or exit('No direct script access allowed');
class M_Riwayat extends CI_Model
{
    function get($kode_prodi, $mulai_semester)
    {
        $this->datatables->select('mh.nim, mahasiswa.nama, mh.nim, mahasiswa.jenis_kelamin, prodi.nama_prodi, mh.mulai_semester, mahasiswa.id');
        $this->datatables->from('mahasiswa');
        $this->datatables->join('mahasiswa_histori mh', 'mh.mahasiswa_id = mahasiswa.mahasiswa_id', 'inner');
        $this->datatables->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        if ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($mulai_semester != 'all') :
            $this->datatables->where('mh.mulai_semester', $mulai_semester);
        endif;
        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("riwayat/view/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Riwayat Pembayaran">
                <i class="far fa-eye"></i>
            </a>
        </div>
        ', 'nim,mahasiswa.nama,nim,jenis_kelamin, prodi.nama_prodi,mulai_semester,id');
        return $this->datatables->generate();
    }

    public function getById($id)
    {
        $this->db->select('biaya_history.*');
        $this->db->where('biaya_history.id', $id);
        return $this->db->get('biaya_history')->row_array();
    }

    public function getByNim($id)
    {
        $this->db->select('biaya_history.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = biaya_history.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        $this->db->join('h2h_tagihan', 'h2h_tagihan.tagihan_id = biaya_history.tagihan_id', 'left');
        $this->db->where('mh.nim', $id);
        $this->db->order_by('biaya_history.date_created', 'desc');
        $this->db->order_by('biaya_history.semester', 'desc');
        return $this->db->get('biaya_history')->result_array();
    }

    public function report($start, $end)
    {
        $this->db->select('biaya_history.*, prodi.nama_prodi, mahasiswa.nama, h2h_tagihan.no_bayar');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = biaya_history.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('h2h_tagihan', 'h2h_tagihan.tagihan_id = biaya_history.tagihan_id', 'left');
        // $this->db->where('mahasiswa.nim', $id);
        $this->db->where('biaya_history.date_created >=', $start);
        $this->db->where('biaya_history.date_created <=', $end);
        $this->db->order_by('biaya_history.date_created', 'desc');
        $this->db->order_by('biaya_history.semester', 'desc');
        return $this->db->get('biaya_history')->result_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('biaya_history', $data);
    }
    public function update_multiple($data)
    {
        $this->db->update_batch('biaya_history', $data, 'nim');
    }
}
