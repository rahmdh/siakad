<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Jenis_bayar extends CI_Model
{
    public function get()
    {
        $this->db->order_by('id', 'asc');
        return $this->db->get('jenis_bayar')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        $this->db->order_by('id', 'asc');
        return $this->db->get('jenis_bayar')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('jenis_bayar')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('jenis_bayar')->row_array();
    }
}
