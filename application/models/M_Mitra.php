<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mitra extends CI_Model
{
    public function get($status = null)
    {
        if ($status != null) {
            $this->db->where('m.status', $status);
        }
        return $this->db->get('mitra m');
    }

    public function getById($id)
    {
        $this->db->where('mitra.uniqid', $id);
        return $this->db->get('mitra')->row_array();
    }
}
