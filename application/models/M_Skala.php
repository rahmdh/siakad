<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Skala extends CI_Model
{
    public function get()
    {
        $this->db->order_by('semester', 'desc');
        $this->db->order_by('bobot_maksimum', 'desc');
        return $this->db->get('skala')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        $this->db->order_by('semester', 'asc');
        return $this->db->get('skala')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('skala')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('skala_id', $id);
        return $this->db->get('skala')->row_array();
    }

    public function getByKode($id)
    {
        $this->db->where('kode_skala', $id);
        return $this->db->get('skala')->row_array();
    }

    public function getBySemester($semester = null, $nilai_huruf = null)
    {
        $this->db->where('semester', $semester);
        if ($nilai_huruf !== null) {
            $this->db->where('nilai_huruf', $nilai_huruf);
        }
        return $this->db->get('skala');
    }

    public function getby_nilai($semester = null, $nilai_angka = null)
    {
        $this->db->select('s.*');
        $this->db->join('skala s', 's.semester=a.semester', 'inner');
        $this->db->where("'$nilai_angka' >= s.bobot_minimum and '$nilai_angka' <= s.bobot_maksimum");
        return $this->db->get("
        (
            SELECT s.semester FROM `skala` s
            WHERE s.semester <= '$semester'
            GROUP BY s.semester
            ORDER BY s.semester DESC LIMIT 1
        ) a ");
    }
}
