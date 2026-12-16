<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Akm extends CI_Model
{
    public function get($nim)
    {
        $this->db->select("a.nim, m.nama, d.nama_prodi, b.semester, 
        IFNULL(c.status_akm, 'N') status_akm, 
        COALESCE( 
            NULL, 
            CASE 
            WHEN (c.status_akm != 'A' AND c.status_akm != 'N') THEN c.status_akm 
            WHEN (ks.status = 4 AND ht.status_bayar = 'paid') THEN 'A' 
            #WHEN akm.status_akm IS NULL THEN 'N' 
            #ELSE akm.status_akm 
            ELSE 'N' END ) AS akm 
        ");
        $this->db->join("mahasiswa m", "m.mahasiswa_id=a.mahasiswa_id", "inner");
        $this->db->join("periode b", "b.semester >= a.mulai_semester", "right");
        $this->db->join("akm c", "c.nim = a.nim AND c.semester = b.semester", "left");
        $this->db->join("prodi d", "d.kode_prodi = a.kode_prodi", "left");
        $this->db->join("h2h_tagihan ht", "ht.nim = a.nim AND ht.semester =  b.semester", "left");
        $this->db->join("krs_status ks", "ks.nim = a.nim AND ks.periode =  b.semester", "left");
        // $this->db->join("akm", "akm.nim = mh.nim AND akm.semester = '$semester'", "left");

        $this->db->where("a.nim", $nim);
        $this->db->order_by('b.semester', 'asc');
        return $this->db->get('mahasiswa_histori a')->result_array();
    }

    public function getDetail($nim = null, $semester = null, $akm = null)
    {
        $this->db->select("a.nim, m.nama, d.nama_prodi, b.semester, IFNULL(c.status_akm , 'N') status_akm, 
        COALESCE( 
            NULL, 
            CASE 
            WHEN (c.status_akm != 'A' AND c.status_akm != 'N') THEN c.status_akm 
            WHEN (ks.status = 4 AND ht.status_bayar = 'paid') THEN 'A' 
            #WHEN akm.status_akm IS NULL THEN 'N' 
            #ELSE akm.status_akm 
            ELSE 'N' END ) AS akm ");
        $this->db->join("mahasiswa m", "m.mahasiswa_id=a.mahasiswa_id", "inner");
        $this->db->join("periode b", "b.semester >= a.mulai_semester", "right");
        $this->db->join("akm c", "c.nim = a.nim AND c.semester = b.semester", "left");
        $this->db->join("prodi d", "d.kode_prodi = a.kode_prodi", "left");
        $this->db->join("h2h_tagihan ht", "ht.nim = a.nim AND ht.semester =  b.semester", "left");
        $this->db->join("krs_status ks", "ks.nim = a.nim AND ks.periode =  b.semester", "left");
        if ($nim != null) :
            $this->db->where("a.nim", $nim);
        endif;
        if ($semester != null) :
            $this->db->where("c.semester", $semester);
        endif;
        if ($akm != null) :
            $this->db->where("c.status_akm", $akm);
        endif;
        $this->db->order_by('b.semester', 'asc');
        return $this->db->get('mahasiswa_histori a');
    }

    public function getAktif($nim, $semester, $mulai_semester)
    {
        $this->db->select("a.semester, IFNULL(b.status_akm , 'N') status_akm");
        $this->db->join("akm b", "b.semester = a.semester AND b.nim = '$nim'", "left");
        // $this->db->join("akm c", "c.nim = a.nim AND c.semester = b.semester", "left");
        // $this->db->join("prodi d", "d.kode_prodi = a.kode_prodi");
        $this->db->where("a.semester <", $semester);
        $this->db->where("a.semester >=", $mulai_semester);
        $this->db->where("(b.status_akm = 'A' OR b.status_akm = 'M')");
        $this->db->order_by('a.semester', 'desc');
        return $this->db->get('periode a')->result_array();
    }

    public function getLast($nim, $semester = null)
    {
        $this->db->select("akm.*");
        $this->db->where("akm.nim", $nim);
        if ($semester !== null) {
            $this->db->where("akm.semester", $semester);
        }
        return $this->db->get('akm');
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('akm', $data);
    }

    public function get_aktif($semester = null, $prodi = null)
    {
        // $query = $this->db->query('select mh.* FROM mahasiswa_histori mh
        //     LEFT JOIN mahasiswa ON mahasiswa.mahasiswa_id = mh.mahasiswa_id
        //     join akm on akm.nim=mh.nim 
        //     INNER JOIN biaya_history bh ON bh.nim = mh.nim AND bh.semester=akm.semester AND bh.jenis = "UKT"
        //     INNER JOIN krs_status ks ON ks.nim = mh.nim AND ks.periode=akm.semester 
        //     where (akm.status_akm = "A" OR akm.status_akm = "N")
        //     and NOT EXISTS
        //     (SELECT * FROM keluar WHERE keluar.semester_keluar < "' . $semester . '" AND keluar.nim = mh.nim)
        //     and akm.semester = "' . $semester . '" AND bh.status_bayar = "paid" AND ks.status = "4"');
        // return $query;
        $this->db->select("mh.*");
        $this->db->join("mahasiswa", "mahasiswa.mahasiswa_id = mh.mahasiswa_id", "left");
        $this->db->join("akm", "akm.nim=mh.nim", "inner");
        $this->db->join("h2h_tagihan ht", "ht.nim = mh.nim AND ht.semester=akm.semester AND ht.jenis = 'UKT'", "inner");
        $this->db->join("krs_status ks", "ks.nim = mh.nim AND ks.periode=akm.semester", "inner");
        $this->db->where("mh.mulai_semester <=", $semester);
        $this->db->where("(akm.status_akm = 'A' OR akm.status_akm = 'N')");
        $this->db->where("NOT EXISTS
        (SELECT * FROM keluar WHERE keluar.semester_keluar < '$semester' AND keluar.nim = mh.nim)");
        $this->db->where("akm.semester = '$semester'");
        $this->db->where("ht.status_bayar = 'paid'");
        $this->db->where("ks.status = '4'");
        if ($prodi != null) :
            $this->db->where("mh.kode_prodi", $prodi);
        endif;
        $this->db->group_by("mh.nim");
        return $this->db->get('mahasiswa_histori mh');
    }

    public function get_cuti($semester = null, $prodi = null)
    {
        // $query = $this->db->query('select * FROM mahasiswa_histori mh
        // LEFT JOIN mahasiswa ON mahasiswa.mahasiswa_id = mh.mahasiswa_id
        // INNER JOIN akm on akm.nim=mh.nim 
        // where akm.status_akm = "C" 
        // and NOT EXISTS
        // (SELECT * FROM keluar WHERE keluar.semester_keluar < "' . $semester . '" AND keluar.nim = mh.nim)
        // and akm.semester = "' . $semester . '"');
        // return $query;
        $this->db->join("mahasiswa", "mahasiswa.mahasiswa_id = mh.mahasiswa_id", "left");
        $this->db->join("akm", "akm.nim=mh.nim", "INNER");
        $this->db->where("mh.mulai_semester <=", $semester);
        $this->db->where("akm.status_akm", "C");
        $this->db->where("NOT EXISTS
        (SELECT * FROM keluar WHERE keluar.semester_keluar < '" . $semester . "' AND keluar.nim = mh.nim)");
        $this->db->where("akm.semester", $semester);
        if ($prodi != null) :
            $this->db->where("mh.kode_prodi", $prodi);
        endif;
        return $this->db->get('mahasiswa_histori mh');
    }

    public function get_mbkm($semester = null, $prodi = null)
    {
        // $query = $this->db->query('select * FROM mahasiswa_histori mh
        // LEFT JOIN mahasiswa ON mahasiswa.mahasiswa_id = mh.mahasiswa_id
        // INNER JOIN akm on akm.nim=mh.nim 
        // where akm.status_akm = "M" 
        // and NOT EXISTS
        // (SELECT * FROM keluar WHERE keluar.semester_keluar < "' . $semester . '" AND keluar.nim = mh.nim)
        // and akm.semester = "' . $semester . '"');
        // return $query;
        $this->db->join("mahasiswa", "mahasiswa.mahasiswa_id = mh.mahasiswa_id", "left");
        $this->db->join("akm", "akm.nim=mh.nim", "INNER");
        $this->db->where("mh.mulai_semester <=", $semester);
        $this->db->where("akm.status_akm", "M");
        $this->db->where("NOT EXISTS
        (SELECT * FROM keluar WHERE keluar.semester_keluar < '" . $semester . "' AND keluar.nim = mh.nim)");
        $this->db->where("akm.semester", $semester);
        if ($prodi != null) :
            $this->db->where("mh.kode_prodi", $prodi);
        endif;
        return $this->db->get('mahasiswa_histori mh');
    }

    public function get_all($semester = null, $jk = null, $prodi = null)
    {
        $this->db->join("mahasiswa", "mahasiswa.mahasiswa_id = mh.mahasiswa_id", "left");
        $this->db->where("NOT EXISTS
        (SELECT * FROM keluar WHERE keluar.semester_keluar < '" . $semester . "' AND keluar.nim = mh.nim)");
        $this->db->where("mh.mulai_semester <=", $semester);
        if ($jk != null) :
            $this->db->where("mahasiswa.jenis_kelamin", $jk);
        endif;
        if ($prodi != null) :
            $this->db->where("mh.kode_prodi", $prodi);
        endif;
        return $this->db->get('mahasiswa_histori mh');
    }

    public function get_akm_persemester($nim = null, $semester = null)
    {
        if ($nim != null) :
            $this->db->where("akm.nim", $nim);
        endif;
        if ($semester != null) :
            $this->db->where("akm.semester", $semester);
        endif;
        return $this->db->get('akm');
    }
}
