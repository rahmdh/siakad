<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Survei extends CI_Model
{
    public function get($num = null, $prodi = null, $periode = null)
    {
        $date_now = date('Y-m-d');
        $this->db->select("s.*");
        $this->db->select("IF(('$date_now' BETWEEN start AND end) AND (s.periode='$periode'), 'aktif', 'nonaktif') status_survei");
        if ($prodi != null) :
            $this->db->join("survei_prodi sp", "sp.survei_id=s.uniqid AND sp.kode_prodi=$prodi");
        endif;
        $this->db->where('s.status', 'on');
        $this->db->order_by('s.end', 'desc');
        $this->db->order_by('s.start', 'asc');
        if ($num != null) :
            return $this->db->get('survei s')->num_rows();
        else :
            return $this->db->get('survei s')->result_array();
        endif;
    }

    public function get_new($kode_prodi = null, $account = null)
    {
        if ($kode_prodi !== null) :
            $this->db->join("survei_prodi sp", "sp.survei_id=s.uniqid AND sp.kode_prodi='$kode_prodi'", "inner");
        endif;
        if ($account !== null) :
            $this->db->join("account a", "a.account_id=s.account_created", "inner");
            $this->db->where('s.account_created', $account);
        endif;
        return $this->db->get('survei s');
    }

    public function update_order($id, $new_no)
    {
        $this->db->set('no', $new_no);
        $this->db->where('uniqid', $id);
        $this->db->update('survei_tanya');
    }

    public function getByPeriode($periode)
    {
        $this->db->where('periode', $periode);
        $this->db->where('status', 'on');
        return $this->db->get('survei')->row_array();
    }

    public function getBySurveiId($uniqid)
    {
        $date_now = date('Y-m-d');
        $this->db->select("s.*");
        $this->db->select("IF('$date_now' BETWEEN start AND end, 'aktif', 'nonaktif') status_survei");
        $this->db->where('uniqid', $uniqid);
        return $this->db->get('survei s')->row_array();
    }

    public function getPertanyaan($id = null, $nim = null, $status = null)
    {
        $this->db->select('s.periode, s.status, st.*, sj.nim, sj.jawaban');
        $this->db->join('survei_tanya st', 'st.surveiId = s.uniqid', 'left');
        $this->db->join('survei_jawab sj', 'sj.stanya_id=st.uniqid AND sj.nim = "' . $nim . '"', 'left');
        $this->db->where('s.uniqid', $id);
        if ($status != null) :
            $this->db->where('s.status', $status);
        endif;
        $this->db->order_by('st.no', 'asc');
        return $this->db->get('survei s')->result_array();
    }

    public function get_pertanyaan_belum($survei_id = null, $nim = null)
    {
        $this->db->select('s.periode, s.status, st.*');
        $this->db->join('survei_tanya st', 'st.surveiId = s.uniqid', 'left');
        // if ($survei_id != null) :
        //     $a = "and s.uniqid = '$survei_id'";
        // else :
        //     $a = '';
        // endif;
        $this->db->where('
        NOT EXISTS(
            SELECT null 
            FROM survei_jawab sj
            WHERE sj.stanya_id=st.uniqid
            AND sj.nim = "' . $nim . '" 
        )
        ');
        if ($survei_id != null) :
            $this->db->where('s.uniqid', $survei_id);
        endif;
        return $this->db->get('survei s');
    }

    public function cekSisaPertanyaan($nim = null)
    {
        $date_now = date('Y-m-d');

        $this->db->select('st.*');
        $this->db->join('mahasiswa_histori mh', "mh.nim = $nim", 'inner');
        $this->db->join('survei_tanya st', 'st.surveiId = s.uniqid', 'inner');
        $this->db->join('survei_prodi sp', 'sp.survei_id = s.uniqid AND sp.kode_prodi=mh.kode_prodi', 'inner');
        $this->db->where("
        s.status = 'on' AND st.status = 'on' AND ('$date_now' BETWEEN s.start and s.end)
        AND NOT EXISTS(
            SELECT null 
            FROM survei_jawab sj
            WHERE sj.stanya_id=st.uniqid
            AND sj.nim = '$nim'
        )
        ");
        return $this->db->get('survei s');
    }

    public function getByPertanyaanId($id = null)
    {
        $this->db->where('a.uniqid', $id);
        // $this->db->order_by('a.no', 'asc');
        return $this->db->get('survei_tanya a')->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('survei_tanya', $data);
    }

    // AI
    public function get_survei_by_id($uniqid)
    {
        $query = $this->db->get_where('survei', array('uniqid' => $uniqid));
        return $query->row_array();
    }

    public function create_survei($data, $kode_prodi)
    {
        $this->db->insert('survei', $data);
        // $uniqid = $this->db->insert_id();
        $uniqid = $data['uniqid'];
        foreach ($kode_prodi as $kode_prodi) {
            $this->db->insert('survei_prodi', array('survei_id' => $uniqid, 'kode_prodi' => $kode_prodi));
        }
    }

    public function update_survei($uniqid, $data, $kode_prodis)
    {
        $this->db->where('uniqid', $uniqid);
        $this->db->update('survei', $data);

        $this->db->delete('survei_prodi', array('survei_id' => $uniqid));
        foreach ($kode_prodis as $kode_prodi) {
            $this->db->insert('survei_prodi', array('survei_id' => $uniqid, 'kode_prodi' => $kode_prodi));
        }
    }

    public function delete_survei($uniqid)
    {
        $this->db->delete('survei', array('uniqid' => $uniqid));
    }

    public function get_prodi_for_survei($survei_id)
    {
        $this->db->select('prodi.*');
        $this->db->from('survei_prodi');
        $this->db->join('prodi', 'survei_prodi.kode_prodi = prodi.kode_prodi');
        $this->db->where('survei_prodi.survei_id', $survei_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_prodi_by_survei($uniqid)
    {
        $this->db->select('kode_prodi');
        $this->db->from('survei_prodi');
        $this->db->where('survei_id', $uniqid);
        $query = $this->db->get();
        $result = $query->result_array();
        return array_column($result, 'kode_prodi');
    }


    public function get_all_questions($survei_id)
    {
        $this->db->order_by('no', 'ASC');
        $this->db->order_by('date_modified', 'desc');
        $this->db->where('surveiId', $survei_id);
        $query = $this->db->get('survei_tanya');
        return $query->result_array();
    }
    // //AI

    public function create_survei_jawab($data)
    {
        $this->db->insert('survei_jawab', $data);
    }

    public function get_count_surveiid($survei_id = null, $prodi = null)
    {
        // SELECT sp.survei_id,
        // COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
        // COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
        // COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
        // COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik
        // FROM survei_prodi sp 
        // LEFT JOIN (
        //     SELECT s.uniqid survei_id, sj.nim, m.nama nama_mhs, mh.kode_prodi , sj.jawaban, st.kategori, st.no, st.pertanyaan, s.nama, s.periode FROM `survei_jawab` sj
        //     INNER JOIN mahasiswa_histori mh ON mh.nim=sj.nim
        //     INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
        //     INNER JOIN survei_tanya st ON st.uniqid=sj.stanya_id
        //     INNER JOIN survei s ON s.uniqid=st.surveiId
        //     WHERE s.uniqid='660ad59dd8c4a'
        //     ORDER BY sj.nim ASC, st.no ASC
        // ) a ON a.kode_prodi=sp.kode_prodi AND a.survei_id=sp.survei_id
        // WHERE sp.survei_id='660ad59dd8c4a'
        // GROUP BY sp.survei_id;
        $this->db->select('sp.survei_id');
        $this->db->select('COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang', FALSE);
        $this->db->select('COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang', FALSE);
        $this->db->select('COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik', FALSE);
        $this->db->select('COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik', FALSE);
        // $this->db->from('survei_prodi sp');
        $this->db->join("(SELECT s.uniqid survei_id, sj.nim, m.nama nama_mhs, mh.kode_prodi, sj.jawaban, st.kategori, st.no, st.pertanyaan, s.nama, s.periode 
            FROM survei_jawab sj 
            INNER JOIN mahasiswa_histori mh ON mh.nim = sj.nim 
            INNER JOIN mahasiswa m ON m.mahasiswa_id = mh.mahasiswa_id 
            INNER JOIN survei_tanya st ON st.uniqid = sj.stanya_id 
            INNER JOIN survei s ON s.uniqid = st.surveiId 
            WHERE s.uniqid = '$survei_id' 
            ORDER BY sj.nim ASC, st.no ASC) a", 'a.kode_prodi = sp.kode_prodi AND a.survei_id = sp.survei_id', 'left', FALSE);
        $this->db->where('sp.survei_id', "$survei_id");
        if ($prodi != null) :
            $this->db->where('sp.kode_prodi', "$prodi");
        endif;
        $this->db->group_by('sp.survei_id');
        return $this->db->get('survei_prodi sp');
        // $query = $this->db->get();
        // $result = $query->result();
    }

    public function get_count_surveiid_no($survei_id = null, $prodi = null)
    {
        $x = '';
        if ($prodi != null) :
            $x = "AND mh.kode_prodi = '$prodi'";
        endif;
        $query = $this->db->query("
        SELECT a.survei_id, a.kategori, a.no, a.pertanyaan,
        COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
        COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
        COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
        COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik
        FROM (
            SELECT s.uniqid survei_id, sj.nim, m.nama nama_mhs, mh.kode_prodi , sj.jawaban, st.kategori, st.no, st.pertanyaan, s.nama, s.periode FROM `survei_jawab` sj
            INNER JOIN mahasiswa_histori mh ON mh.nim=sj.nim
            INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
            INNER JOIN survei_tanya st ON st.uniqid=sj.stanya_id
            INNER JOIN survei s ON s.uniqid=st.surveiId
            WHERE s.uniqid='$survei_id'
            $x
            ORDER BY sj.nim ASC, st.no ASC
        ) a
        GROUP BY a.survei_id, a.no
        ");
        return $query;
    }

    public function get_count_surveiid_prodi($survei_id)
    {
        $query = $this->db->query("
        SELECT a.survei_id, a.kode_prodi, p.nama_prodi,
        a.sangat_kurang, a.kurang, a.baik, a.sangat_baik, 
        IFNULL(ROUND(((a.sangat_kurang / a.total_jawab) * 100), 2), 0) sk_persen,
        IFNULL(ROUND(((a.kurang / a.total_jawab) * 100), 2), 0) k_persen,
        IFNULL(ROUND(((a.baik / a.total_jawab) * 100), 2), 0) b_persen,
        IFNULL(ROUND(((a.sangat_baik / a.total_jawab) * 100), 2), 0) sb_persen
        FROM (
            SELECT sp.*,
            COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
            COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
            COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
            COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik,
            COUNT(a.jawaban) total_jawab
            FROM survei_prodi sp 
            LEFT JOIN (
                SELECT s.uniqid survei_id, sj.nim, m.nama nama_mhs, mh.kode_prodi , sj.jawaban, st.kategori, st.no, st.pertanyaan, s.nama, s.periode FROM `survei_jawab` sj
                INNER JOIN mahasiswa_histori mh ON mh.nim=sj.nim
                INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
                INNER JOIN survei_tanya st ON st.uniqid=sj.stanya_id
                INNER JOIN survei s ON s.uniqid=st.surveiId
                WHERE s.uniqid='$survei_id'
                ORDER BY sj.nim ASC, st.no ASC
            ) a ON a.kode_prodi=sp.kode_prodi AND a.survei_id=sp.survei_id
            WHERE sp.survei_id='$survei_id'
            GROUP BY sp.kode_prodi
        ) a
        INNER JOIN prodi p ON p.kode_prodi=a.kode_prodi
        ");
        return $query;
    }
}
