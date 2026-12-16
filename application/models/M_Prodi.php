<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Prodi extends CI_Model
{
    public function get()
    {
        $this->db->select('prodi.*, a.nama nama_fakultas');
        $this->db->join('fakultas a', 'a.uniqid = prodi.fakultasId', 'inner');
        $this->db->order_by('a.nama', 'asc');
        $this->db->order_by('prodi.nama_prodi', 'asc');
        return $this->db->get('prodi')->result_array();
    }

    public function get_on($fakultas = null)
    {
        $this->db->select('prodi.*, a.nama nama_fakultas');
        $this->db->join('fakultas a', 'a.uniqid = prodi.fakultasId', 'inner');
        $this->db->where('prodi.status', 'on');
        if ($fakultas !== null) :
            $this->db->where('a.kode', $fakultas);
        endif;
        $this->db->order_by('a.nama', 'asc');
        $this->db->order_by('prodi.nama_prodi', 'asc');
        return $this->db->get('prodi')->result_array();
    }

    public function get_total()
    {
        $this->db->join('fakultas a', 'a.uniqid = prodi.fakultasId', 'inner');
        return $this->db->get('prodi')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('prodi.*, a.nama nama_fakultas, a.uniqid fakultas_id, a.kode kode_fakultas');
        $this->db->join('fakultas a', 'a.uniqid = prodi.fakultasId', 'inner');
        $this->db->where('prodi.prodi_id', $id);
        return $this->db->get('prodi')->row_array();
    }

    public function getByKode($id)
    {
        $this->db->select('prodi.*, a.nama nama_fakultas, a.uniqid fakultas_id, a.kode kode_fakultas');
        $this->db->join('fakultas a', 'a.uniqid = prodi.fakultasId', 'inner');
        $this->db->where('prodi.kode_prodi', $id);
        return $this->db->get('prodi')->row_array();
    }

    // Fungsi untuk mendapatkan semua prodi_id
    public function get_all_kode_prodi()
    {
        $this->db->select('kode_prodi');
        $query = $this->db->get('prodi');
        $result = $query->result_array();
        return array_column($result, 'kode_prodi');
    }
}
