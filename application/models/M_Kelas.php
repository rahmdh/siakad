<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Kelas extends CI_Model
{
    public function get()
    {
        $this->db->order_by('kelas.nama_kelas', 'asc');
        return $this->db->get('kelas')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('kelas')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('kelas_id', $id);
        return $this->db->get('kelas')->row_array();
    }

    public function getByNama($nama)
    {
        $this->db->where('nama_kelas', $nama);
        return $this->db->get('kelas')->row_array();
    }
}
