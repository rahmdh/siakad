<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Periode extends CI_Model
{
    public function get($order = null, $limit = null)
    {
        if ($order == null) :
            $order = 'desc';
        endif;
        if ($limit) :
            $this->db->limit($limit);
        endif;
        $this->db->order_by('periode.semester', $order);
        return $this->db->get('periode')->result_array();
    }

    public function get_limit($limit = null)
    {
        $query = $this->db->query('
        select * from
        (select * from periode order by semester DESC limit ' . $limit . ')
        a ORDER BY a.semester asc
        ')->result_array();
        return $query;
    }

    public function get_total()
    {
        return $this->db->get('periode')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('periode_id', $id);
        return $this->db->get('periode')->row_array();
    }

    public function getBySemester($id)
    {
        $this->db->where('semester', $id);
        return $this->db->get('periode')->row_array();
    }
}
