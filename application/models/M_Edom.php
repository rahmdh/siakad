<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Edom extends CI_Model
{
    public function get($num = null)
    {
        $this->db->where('status', 'on');
        if ($num != null) :
            return $this->db->get('edom')->num_rows();
        else :
            return $this->db->get('edom')->result_array();
        endif;
    }

    public function get_new($status = null)
    {
        if ($status != null) :
            $this->db->where('status', 'on');
        endif;
        return $this->db->get('edom');
    }

    public function getByPeriode($id)
    {
        $this->db->where('periode', $id);
        $this->db->where('status', 'on');
        return $this->db->get('edom')->row_array();
    }

    public function getByGroupPeriode()
    {
        $this->db->group_by('periode');
        $this->db->order_by('periode', 'desc');
        return $this->db->get('edom');
    }

    public function getSumDosen($periode, $nidn, $jadwal_id)
    {
        $query =  $this->db->query("SELECT a.jadwal_id, a.nama_prodi, a.nama_mk, a.nidn, a.nama,
        COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
        COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
        COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
        COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik
        FROM (
            SELECT e.periode, ej.nim, ej.jadwal_id, mk.nama_mk, p.nama_prodi, j.nidn, d.nama, et.kategori, et.pertanyaan, ej.jawaban FROM `edom_jawab` ej
            INNER JOIN edom_tanya et ON et.uniqid=ej.edom_tanya_id
            INNER JOIN edom e ON e.uniqid=et.edom_id
            INNER JOIN jadwal j ON j.jadwal_id = ej.jadwal_id
            INNER JOIN dosen d ON d.nidn = j.nidn
            INNER JOIN matakuliah mk ON mk.mk_id = j.mk_id
            INNER JOIN prodi p ON p.kode_prodi=j.kode_prodi 
            WHERE e.periode = '$periode' AND j.nidn = '$nidn' AND ej.jadwal_id = '$jadwal_id'
        ) a
        GROUP BY a.jadwal_id, a.nidn
        ORDER BY a.jadwal_id asc;");
        return $query;
    }

    public function getSumDosenByPertanyaan($periode, $nidn, $jadwal_id)
    {
        $query =  $this->db->query("SELECT a.jadwal_id, a.nama_prodi, a.nama_mk, a.nidn, a.nama, a.kategori, a.no, a.pertanyaan,
        COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
        COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
        COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
        COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik
        FROM (
            SELECT e.periode, ej.nim, ej.jadwal_id, mk.nama_mk, p.nama_prodi, j.nidn, d.nama, et.kategori, et.no, et.pertanyaan, ej.jawaban FROM `edom_jawab` ej
            INNER JOIN edom_tanya et ON et.uniqid=ej.edom_tanya_id
            INNER JOIN edom e ON e.uniqid=et.edom_id
            INNER JOIN jadwal j ON j.jadwal_id = ej.jadwal_id
            INNER JOIN dosen d ON d.nidn = j.nidn
            INNER JOIN matakuliah mk ON mk.mk_id = j.mk_id
            INNER JOIN prodi p ON p.kode_prodi=j.kode_prodi 
            WHERE e.periode = '$periode' AND j.nidn = '$nidn' AND ej.jadwal_id = '$jadwal_id'
            ORDER BY et.no ASC
        ) a
        GROUP BY a.jadwal_id, a.nidn, a.no
        ORDER BY a.jadwal_id asc;");
        return $query;
    }

    public function getOnlyPertanyaan($id = null)
    {
        $this->db->where('a.edom_id', $id);
        $this->db->order_by('a.no', 'asc');
        return $this->db->get('edom_tanya a')->result_array();
    }

    public function getById($id = null, $nim = null, $jadwal_id = null, $krs_id = null, $status = null)
    {
        $this->db->select('a.periode, a.status, b.*, c.nim, c.jawaban');
        $this->db->join('edom_tanya b', 'b.edom_id = a.uniqid', 'left');
        $this->db->join('edom_jawab c', 'c.edom_id = b.edom_id AND c.edom_tanya_id=b.uniqid AND c.nim = "' . $nim . '" and c.jadwal_id = "' . $jadwal_id . '" and c.krs_id = "' . $krs_id . '"', 'left');
        $this->db->where('a.uniqid', $id);
        if ($status != null) :
            $this->db->where('a.status', $status);
        endif;
        $this->db->order_by('b.no', 'asc');
        return $this->db->get('edom a')->result_array();
    }

    public function getByIdBelum($id = null, $nim = null, $jadwal_id = null, $krs_id = null, $status = null)
    {
        $this->db->select('a.periode, a.status, b.*');
        $this->db->join('edom_tanya b', 'b.edom_id = a.uniqid', 'left');
        $this->db->where('
        NOT EXISTS(
            SELECT null 
            FROM edom_jawab c
            WHERE c.edom_id = b.edom_id AND c.edom_tanya_id=b.uniqid
            AND c.nim = "' . $nim . '" AND c.jadwal_id = "' . $jadwal_id . '" and c.krs_id = "' . $krs_id . '"
        ) and a.uniqid = "' . $id . '"
        ');
        return $this->db->get('edom a');
    }

    public function cekSisaPertanyaan($nim = null)
    {
        $this->db->select('a.nim, a.krs_id, b.*, c.*, d.*');
        $this->db->join('jadwal b', 'b.jadwal_id = a.jadwal_id', 'inner');
        $this->db->join('edom c', 'c.periode = b.periode', 'inner');
        $this->db->join('edom_tanya d', 'd.edom_id = c.uniqid', 'inner');
        $this->db->join('krs_status', 'krs_status.nim = a.nim AND krs_status.periode = b.periode', 'inner');
        $this->db->where('
        a.nim = "' . $nim . '" AND c.status = "on" AND d.status = "on" AND krs_status.status = "4"
        AND NOT EXISTS(
            SELECT null 
            FROM edom_jawab e
            WHERE e.edom_id = c.uniqid AND e.edom_tanya_id=d.uniqid
            AND e.nim = a.nim AND e.jadwal_id = b.jadwal_id and e.krs_id = a.krs_id
        )
        ');
        return $this->db->get('krs a');
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('edom_tanya', $data);
    }

    public function getByIdEdom($id = null, $periode = null)
    {
        if ($periode !== null) :
            $this->db->where('periode', $periode);
        endif;
        if ($id !== null) :
            $this->db->where('uniqid', $id);
        endif;
        return $this->db->get('edom');
    }

    public function getByIdEdomTanya($edomId = null, $id = null)
    {
        if ($edomId !== null) :
            $this->db->where('edom_id', $edomId);
        endif;
        if ($id !== null) :
            $this->db->where('uniqid', $id);
        endif;
        return $this->db->get('edom_tanya');
    }

    public function get_all_questions($edom_id)
    {
        $this->db->order_by('no', 'ASC');
        $this->db->order_by('date_modified', 'desc');
        $this->db->where('edom_id', $edom_id);
        $query = $this->db->get('edom_tanya');
        return $query->result_array();
    }

    public function update_order($id, $new_no)
    {
        $this->db->set('no', $new_no);
        $this->db->where('uniqid', $id);
        $this->db->update('edom_tanya');
    }
}
