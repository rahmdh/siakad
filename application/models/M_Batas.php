<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Batas extends CI_Model
{
    public function get()
    {
        $this->db->order_by('ipk_min', 'asc');
        return $this->db->get('batas')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        $this->db->order_by('ipk_min', 'asc');
        return $this->db->get('batas')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('batas')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('batas_id', $id);
        return $this->db->get('batas')->row_array();
    }

    public function batasSks($ips)
    {
        $this->db->where('ipk_min <=', $ips);
        $this->db->order_by('batas_sks', 'desc');
        return $this->db->get('batas', 1)->row_array();
    }

    public function getByKode($id)
    {
        $this->db->where('kode_batas', $id);
        return $this->db->get('batas')->row_array();
    }
}
