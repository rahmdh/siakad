<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mk extends CI_Model
{
    public function get($kurikulum_id = null, $mk_id = null)
    {
        $this->db->select('matakuliah.*, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, jenis_mk.nama nama_jenis_mk, kurikulum.kode_prodi, kurikulum.mulai_berlaku, mk.nama_mk nama_mk_bersyarat');
        $this->db->join('jenis_mk', 'jenis_mk.id = matakuliah.jenis_mk');
        $this->db->join('kurikulum', 'kurikulum.kurikulum_id = matakuliah.kurikulum_id');
        $this->db->join('matakuliah mk', 'mk.mk_id = matakuliah.mk_bersyarat', 'left');
        $this->db->where('matakuliah.kurikulum_id', $kurikulum_id);
        if ($mk_id != null) {
            $this->db->where('matakuliah.mk_id !=', $mk_id);
        }
        $this->db->order_by('matakuliah.semester', 'asc');
        $this->db->order_by('matakuliah.nama_mk', 'asc');
        $this->db->order_by('matakuliah.kode_mk', 'asc');
        return $this->db->get('matakuliah')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('matakuliah')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('matakuliah.*, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks');
        $this->db->where('mk_id', $id);
        return $this->db->get('matakuliah')->row_array();
    }

    public function getByKodeMK($kode_mk, $kurikulum_id)
    {
        $this->db->select('matakuliah.*, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks');
        $this->db->where('kode_mk', "$kode_mk");
        $this->db->where('kurikulum_id', $kurikulum_id);
        return $this->db->get('matakuliah')->row_array();
    }

    public function getByKurikulum($id)
    {
        $this->db->select('matakuliah.*, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, jenis_mk.nama nama_jenis_mk');
        $this->db->join('jenis_mk', 'jenis_mk.id = matakuliah.jenis_mk');
        $this->db->where('kurikulum_id', $id);
        $this->db->order_by('matakuliah.semester', 'asc');
        $this->db->order_by('matakuliah.nama_mk', 'asc');
        $this->db->order_by('matakuliah.kode_mk', 'asc');
        return $this->db->get('matakuliah')->result_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('matakuliah', $data);
    }
}
