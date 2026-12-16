<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{

    public function all_mahasiswa_count()
    {
        $query = $this->db->select("COUNT(*) as total")
            ->from("mahasiswa_histori mh")
            ->join("mahasiswa m", "mh.mahasiswa_id = m.mahasiswa_id")
            ->join("prodi p", "mh.kode_prodi = p.kode_prodi")
            ->get();
        return $query->row()->total;
    }

    public function all_mahasiswa($limit, $start, $col, $dir)
    {
        $semester = $this->session->userdata('semester');
        $query = $this->db->select("mh.mahasiswa_id, m.nama, mh.nim, m.jenis_kelamin, p.nama_prodi, mh.mulai_semester, 
                                    COALESCE(k.jenis_keluar, 
                                        CASE 
                                            WHEN ks.status = 4 THEN 'A'
                                            WHEN akm.status_akm IS NULL THEN 'N'
                                            ELSE akm.status_akm 
                                        END) AS status_mhs")
            ->from("mahasiswa_histori mh")
            ->join("mahasiswa m", "mh.mahasiswa_id = m.mahasiswa_id")
            ->join("prodi p", "mh.kode_prodi = p.kode_prodi")
            ->join("keluar k", "k.nim = mh.nim", "left")
            ->join("krs_status ks", "ks.nim = mh.nim AND ks.periode = '$semester'", "left")
            ->join("akm", "akm.nim = mh.nim AND akm.semester = '$semester'", "left")
            ->limit($limit, $start)
            ->order_by($col, $dir)
            ->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function mahasiswa_search($limit, $start, $search, $col, $dir)
    {
        $semester = $this->session->userdata('semester');
        $query = $this->db->select("mh.mahasiswa_id, m.nama, mh.nim, m.jenis_kelamin, p.nama_prodi, mh.mulai_semester, 
                                    COALESCE(k.jenis_keluar, 
                                        CASE 
                                            WHEN ks.status = 4 THEN 'A'
                                            WHEN akm.status_akm IS NULL THEN 'N'
                                            ELSE akm.status_akm 
                                        END) AS status_mhs")
            ->from("mahasiswa_histori mh")
            ->join("mahasiswa m", "mh.mahasiswa_id = m.mahasiswa_id")
            ->join("prodi p", "mh.kode_prodi = p.kode_prodi")
            ->join("keluar k", "k.nim = mh.nim", "left")
            ->join("krs_status ks", "ks.nim = mh.nim AND ks.periode = '$semester'", "left")
            ->join("akm", "akm.nim = mh.nim AND akm.semester = '$semester'", "left")
            ->like('m.nama', $search)
            ->or_like('mh.nim', $search)
            ->or_like('p.nama_prodi', $search)
            ->or_like('m.jenis_kelamin', $search)
            ->or_like('mh.mulai_semester', $search)
            ->or_like('status_mhs', $search)
            ->limit($limit, $start)
            ->order_by($col, $dir)
            ->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return null;
        }
    }

    public function mahasiswa_search_count($search)
    {
        $semester = $this->session->userdata('semester');
        $query = $this->db->select("COUNT(*) as total")
            ->from("mahasiswa_histori mh")
            ->join("mahasiswa m", "mh.mahasiswa_id = m.mahasiswa_id")
            ->join("prodi p", "mh.kode_prodi = p.kode_prodi")
            ->join("keluar k", "k.nim = mh.nim", "left")
            ->join("krs_status ks", "ks.nim = mh.nim AND ks.periode = '$semester'", "left")
            ->join("akm", "akm.nim = mh.nim AND akm.semester = '$semester'", "left")
            ->like('m.nama', $search)
            ->or_like('mh.nim', $search)
            ->or_like('p.nama_prodi', $search)
            ->or_like('m.jenis_kelamin', $search)
            ->or_like('mh.mulai_semester', $search)
            ->or_like('status_mhs', $search)
            ->get();
        return $query->row()->total;
    }
}
