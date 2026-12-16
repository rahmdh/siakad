<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Bayar extends CI_Model
{
    public function getTagihan($nim, $semester)
    {
        // $this->db->order_by('nim', 'asc');
        // return $this->db->get('biaya_history')->result_array();
        $query = $this->db->query('SELECT c.semester, mh.nim, mahasiswa.nama, b.ukt, e.status_akm, f.keterangan tahun_akademik
        FROM `mahasiswa`
        INNER JOIN mahasiswa_histori mh ON mh.mahasiswa_id= mahasiswa.mahasiswa_id
        JOIN biaya_ukt b ON b.nim = mh.nim
        LEFT JOIN akm e ON e.nim = mh.nim 
        RIGHT JOIN periode c ON c.semester = e.semester AND c.semester >= mh.mulai_semester and c.semester <= "' . $semester . '"
        LEFT JOIN periode f on f.semester = c.semester
        WHERE mh.nim = "' . $nim . '" 
        AND NOT EXISTS
            (
                SELECT  null 
                FROM    biaya_history d
                WHERE   d.nim = mh.nim and d.semester = c.semester and d.status_bayar = "paid"
            )
        AND (e.status_akm IS NULL OR e.status_akm = "N")
        order by c.semester asc;
        ');
        return $query->result_array();
    }

    public function getRiwayatBelumBayar($nim, $now, $semester)
    {
        // $this->db->select('mahasiswa.nim nim_mhs, biaya_history.*, periode.semester periode_semester, periode.keterangan tahun_akademik');
        // $this->db->join('periode', '(periode.semester >= mahasiswa.mulai_semester AND periode.semester <= "' . $semester . '")', 'right');
        // $this->db->join('biaya_history', 'biaya_history.nim = mahasiswa.nim AND periode.semester = biaya_history.semester', 'left');
        // // $this->db->join('periode', 'periode.semester = semester.semester', 'left');
        // $this->db->where('mahasiswa.nim', $nim);
        // $this->db->where('biaya_history.status_bayar IS NULL');
        // $this->db->or_where('biaya_history.status_bayar', 'reversal');
        // $this->db->group_by('periode.semester');
        // $this->db->order_by('periode.semester', 'asc');
        // return $this->db->get('mahasiswa');

        $this->db->where('nim', $nim);
        $this->db->where('(("' . $now . '" between start and end) or h2h_tagihan.semester = "' . $semester . '")', false, false);
        $this->db->where('status_bayar', 'unpaid');
        $this->db->or_where('status_bayar', 'reversal');
        return $this->db->get('h2h_tagihan');
    }

    public function cekTagihan($nim, $start, $end)
    {
        // $query =  $this->db->query('select * from h2h_tagihan where nim = "' . $nim . '" and semester = "' . $semester . '" and (("' . $start . '" between start and end) OR ("' . $end . '" between start and end))');
        // $query =  $this->db->query('select * from h2h_tagihan where nim = "' . $nim . '" and (("' . $start . '" between start and end) OR ("' . $end . '" between start and end))');
        // return $query;

        $this->db->where('nim', $nim);
        $this->db->where('status_bayar', 'unpaid');
        $this->db->or_where('status_bayar', 'reversal');
        $this->db->where('(("' . $start . '" between start and end) OR ("' . $end . '" between start and end))', false, false);
        $this->db->order_by('semester', 'asc');
        return $this->db->get('h2h_tagihan');
    }

    public function bayarSemester($nim, $semester)
    {
        // $query =  $this->db->query('select * from h2h_tagihan where nim = "' . $nim . '" and semester = "' . $semester . '" and (("' . $start . '" between start and end) OR ("' . $end . '" between start and end))');
        // $query =  $this->db->query('select * from h2h_tagihan where nim = "' . $nim . '" and (("' . $start . '" between start and end) OR ("' . $end . '" between start and end))');
        // return $query;

        $this->db->where('nim', $nim);
        $this->db->where('semester', $semester);
        $this->db->where('status_bayar', 'paid');
        return $this->db->get('h2h_tagihan');
    }

    public function history($nim)
    {
        $this->db->where('nim', $nim);
        $this->db->order_by('semester', 'asc');
        return $this->db->get('biaya_history')->result_array();
    }

    public function getById($id)
    {
        $this->db->where('nim', $id);
        return $this->db->get('biaya_history')->row_array();
    }

    public function cekPembayaran($nim, $semester)
    {
        $this->db->where('nim', $nim);
        $this->db->where('semester', $semester);
        $this->db->where('status_bayar', 'paid');
        $this->db->where('keterangan', 'UKT');
        return $this->db->get('biaya_history');
    }
}
