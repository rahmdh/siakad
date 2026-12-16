<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Fakultas extends CI_Model
{
    public function get()
    {
        return $this->db->get('fakultas')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        $this->db->order_by('nama', 'asc');
        return $this->db->get('fakultas')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('fakultas');
    }

    public function getById($id)
    {
        $this->db->where('uniqid', $id);
        return $this->db->get('fakultas')->row_array();
    }

    public function getByKode($id)
    {
        $this->db->where('kode', $id);
        return $this->db->get('fakultas')->row_array();
    }
}
