<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Kurikulum extends CI_Model
{
    public function get($kode_prodi = null, $kode_fakultas = null)
    {
        $user = akses();
        $this->db->select("a.*, b.total_sks_wajib, b.total_sks_pilihan, prodi.nama_prodi, fakultas.kode kode_fakultas");
        $this->db->join("(
            SELECT kurikulum_id, SUM(IF(jenis_mk = 'A' or jenis_mk = 'S' or jenis_mk = 'W', sks_tatapmuka + sks_praktek + sks_praktek_lapangan + sks_simulasi, 0)) total_sks_wajib, SUM(IF(jenis_mk = 'B' or jenis_mk = 'B', sks_tatapmuka + sks_praktek + sks_praktek_lapangan + sks_simulasi, 0)) total_sks_pilihan FROM `matakuliah` GROUP BY kurikulum_id) b", 'a.kurikulum_id = b.kurikulum_id', "left");
        $this->db->join('prodi', 'prodi.kode_prodi = a.kode_prodi', 'inner');
        $this->db->join('fakultas', 'fakultas.uniqid = prodi.fakultasId', 'inner');
        if (!empty($kode_prodi)) :
            $this->db->where('a.kode_prodi', $kode_prodi);
        endif;
        if ($user['role'] == 'fakultas') :
            $this->db->where('fakultas.kode', $user['fakultas']);
        endif;
        $this->db->order_by('a.mulai_berlaku', 'desc');
        $this->db->order_by('a.nama', 'asc');
        return $this->db->get('kurikulum a')->result_array();
        // $query = $this->db->query("SELECT a.*, b.total_sks_wajib, b.total_sks_pilihan, prodi.nama_prodi FROM `kurikulum`a
        // LEFT JOIN (
        //     SELECT kurikulum_id, SUM(IF(jenis_mk = 'A' or jenis_mk = 'S' or jenis_mk = 'W', sks_tatapmuka + sks_praktek + sks_praktek_lapangan + sks_simulasi, 0)) total_sks_wajib, SUM(IF(jenis_mk = 'B' or jenis_mk = 'B', sks_tatapmuka + sks_praktek + sks_praktek_lapangan + sks_simulasi, 0)) total_sks_pilihan FROM `matakuliah` GROUP BY kurikulum_id) b
        // ON a.kurikulum_id = b.kurikulum_id
        // LEFT JOIN prodi ON prodi.kode_prodi = a.kode_prodi
        // ORDER BY a.mulai_berlaku DESC, a.nama asc");
        // return $query->result_array();
    }

    public function get_total()
    {
        return $this->db->get('kurikulum')->num_rows();
    }

    public function get_kurikulum($kode_prodi = null)
    {
        if ($kode_prodi) :
            $this->db->where('k.kode_prodi', $kode_prodi);
        endif;
        $this->db->order_by('k.mulai_berlaku', 'desc');
        return $this->db->get('kurikulum k', 1)->row_array();
    }

    public function getById($id)
    {
        $this->db->select('kurikulum.*, prodi.nama_prodi');
        $this->db->join('prodi', 'prodi.kode_prodi = kurikulum.kode_prodi');
        $this->db->where('kurikulum_id', $id);
        return $this->db->get('kurikulum')->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('kurikulum', $data);
    }

    public function get_kurikulum_byprodi($kode_prodi, $mulai_berlaku = null)
    {
        $this->db->where('k.kode_prodi', $kode_prodi);
        if ($mulai_berlaku != null) :
            $this->db->where('k.mulai_berlaku <=', $mulai_berlaku);
        endif;
        $this->db->order_by('k.mulai_berlaku', 'desc');
        return $this->db->get('kurikulum k')->result_array();
    }
}
