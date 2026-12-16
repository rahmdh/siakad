<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Ruang extends CI_Model
{
    public function get()
    {
        $this->db->order_by('ruang.nama_ruang', 'asc');
        return $this->db->get('ruang')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('ruang');
    }

    public function getById($id)
    {
        $this->db->where('ruang_id', $id);
        return $this->db->get('ruang')->row_array();
    }

    // UPDATE V2
    public function getByNama($id)
    {
        $this->db->where('nama_ruang', $id);
        return $this->db->get('ruang')->row_array();
    }
}
