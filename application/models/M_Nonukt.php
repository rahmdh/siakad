<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Nonukt extends CI_Model
{
    public function get()
    {
        return $this->db->get('biaya_non_ukt')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        $this->db->order_by('nama', 'asc');
        return $this->db->get('biaya_non_ukt')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('biaya_non_ukt');
    }

    public function getById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('biaya_non_ukt')->row_array();
    }
}
