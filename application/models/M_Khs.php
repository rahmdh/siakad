<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Khs extends CI_Model
{
    // public function get($nim, $periode)
    // {
    //     $this->db->select('krs.*, jadwal.*, matakuliah.*, dosen.nama nama_dosen, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks');
    //     $this->db->join('mahasiswa', 'mahasiswa.nim = krs.nim');
    //     // $this->db->join('matakuliah', 'matakuliah.mk_id = krs.mk_id');
    //     $this->db->join('jadwal', 'jadwal.jadwal_id = krs.jadwal_id');
    //     $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
    //     $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
    //     $this->db->where('mahasiswa.nim', $nim);
    //     $this->db->where('jadwal.periode', $periode);
    //     $this->db->order_by('jadwal.hari', 'asc');
    //     $this->db->order_by('jadwal.start', 'asc');
    //     return $this->db->get('krs')->result_array();
    // }

    public function getsemester($nim)
    {
        // $this->db->select('krs.nim, IFNULL(a.periode, krs.semester) semester, IFNULL(g.keterangan, h.keterangan) keterangan');
        // $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        // $this->db->join('periode g', 'g.semester = a.periode', 'left');
        // $this->db->join('periode h', 'h.semester = krs.semester', 'left');
        // $this->db->join('krs_status', 'krs_status.nim = krs.nim and krs_status.periode = IFNULL(a.periode, krs.semester)', 'left');
        // $where = "CASE 
        // WHEN krs.jadwal_id != 0 THEN krs_status.status = 4
        // WHEN krs.jadwal_id = 0 THEN krs_status.status IS null
        // END";
        // $this->db->where($where, false, false);

        // $this->db->where('krs.nim', $nim);
        // $this->db->group_by('IFNULL(a.periode, krs.semester)');
        // $this->db->order_by('IFNULL(a.periode,krs.semester)', 'asc', false);
        // return $this->db->get('krs')->result_array();


        // Query pertama
        $this->db->select('krs.nim, IFNULL(a.periode, krs.semester) AS semester, IFNULL(g.keterangan, h.keterangan) AS keterangan');
        $this->db->from('krs');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('periode g', 'g.semester = a.periode', 'left');
        $this->db->join('periode h', 'h.semester = krs.semester', 'left');
        $this->db->join('krs_status', 'krs_status.nim = krs.nim AND krs_status.periode = IFNULL(a.periode, krs.semester)', 'left');
        $this->db->where('((krs.jadwal_id != 0 AND krs_status.status = 4) OR (krs.jadwal_id = 0 AND krs_status.status IS NULL))');
        $this->db->where('krs.nim', "$nim");
        $this->db->group_by('IFNULL(a.periode, krs.semester)');

        // Get compiled select query
        $query1 = $this->db->get_compiled_select();

        // Query kedua
        $this->db->select('ap.nim, a.periode AS semester, p.keterangan AS keterangan');
        $this->db->from('aktivitas a');
        $this->db->join('aktivitas_mbkm am', 'am.aktivitas_id = a.uniqid');
        $this->db->join('aktivitas_peserta ap', 'ap.aktivitas_id = a.uniqid');
        $this->db->join('periode p', 'p.semester=a.periode');
        $this->db->where('ap.status', 'setuju');
        $this->db->where('ap.nim', "$nim");
        $this->db->group_by('a.periode');

        // Get compiled select query
        $query2 = $this->db->get_compiled_select();

        // Combine both queries using UNION
        $final_query = "($query1) UNION ($query2) ORDER BY semester ASC";

        // Execute the final query
        $query = $this->db->query($final_query);

        // Fetch the results
        return $query->result_array();
    }

    public function get($nim, $semester)
    {
        // $this->db->select('krs.krs_id, IFNULL(a.periode, krs.semester) semester, krs.nim, a.hari, a.start, a.end, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks, krs.nilai_angka, h.nilai_huruf, h.nilai_indeks, ruang.nama_ruang,
        // krs.jadwal_id
        // ');
        // $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        // $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        // $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        // $this->db->join('mahasiswa_histoi mh', 'mh.nim = krs.nim', 'left');
        // $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        // $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        // $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        // $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        // $this->db->join('skala h', 'krs.nilai_angka >= h.bobot_minimum and krs.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        // $this->db->join('ruang', 'ruang.ruang_id = a.ruang_id', 'left');
        // $this->db->where('krs.nim', $nim);
        // $this->db->where('IFNULL(a.periode, krs.semester) =', $semester);
        // $this->db->order_by('IFNULL(b.kode_mk, e.kode_mk) asc');
        // return $this->db->get('krs')->result_array();

        $this->db->select("krs.krs_id, IFNULL(a.periode, krs.semester) as semester, krs.nim, a.hari, a.start, a.end, IFNULL(b.kode_mk, e.kode_mk) as kode_mk, IFNULL(b.nama_mk, e.nama_mk) as nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) as nama_kelas, IFNULL(c.nidn, f.nidn) as nidn, IFNULL(c.nama, f.nama) as nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) as total_sks, krs.nilai_angka, h.nilai_huruf, h.nilai_indeks, ruang.nama_ruang, krs.jadwal_id");
        $this->db->from('krs');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join("(SELECT semester as semester_skala FROM skala WHERE semester <= '$semester' GROUP BY semester ORDER BY semester DESC LIMIT 1) g", '1=1', 'inner', false);
        $this->db->join('skala h', 'krs.nilai_angka >= h.bobot_minimum and krs.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = a.ruang_id', 'left');
        $this->db->where('krs.nim', "$nim");
        $this->db->where("IFNULL(a.periode, krs.semester) = '$semester'");
        $subquery1 = $this->db->get_compiled_select();

        // Query kedua
        $this->db->select("nt.id as krs_id, COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) as semester, nt.nim, '-' as hari, '-' as start, '-' as end, mk.kode_mk, mk.nama_mk, '-' as nama_kelas, '' as nidn, 'NILAI KONVERSI' as nama_dosen, (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) as total_sks, nt.diakui_nilai_angka, h.nilai_huruf, h.nilai_indeks, '-' as nama_ruang, '-' as jadwal_id");
        $this->db->from('nilai_transfer nt');
        $this->db->join('aktivitas a', 'a.uniqid = nt.aktivitas_id', 'left');
        $this->db->join('matakuliah mk', 'mk.mk_id = nt.diakui_mk_id', 'inner');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = nt.nim', 'inner');
        $this->db->join("(SELECT s.* FROM skala s INNER JOIN (SELECT semester as semester_skala FROM skala WHERE semester <= '$semester' GROUP BY semester ORDER BY semester DESC LIMIT 1) ss ON ss.semester_skala = s.semester) h", 'nt.diakui_nilai_angka >= h.bobot_minimum and nt.diakui_nilai_angka <= h.bobot_maksimum', 'inner', false);
        $this->db->where('nt.nim', "$nim");
        $this->db->where("COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) = '$semester'");
        $subquery2 = $this->db->get_compiled_select();

        // UNION kedua subquery
        $query = $this->db->query($subquery1 . ' UNION ' . $subquery2);
        return $query->result_array();
    }

    public function getTotalMutu($nim, $semester)
    {
        $this->db->select('ROUND( sum(h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala h', 'krs.nilai_angka >= h.bobot_minimum and krs.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        $this->db->where('krs.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $semester);
        // $this->db->group_by('IFNULL(a.periode, krs.semester)');
        $this->db->group_by('krs.nim');
        return $this->db->get('krs')->row_array();
    }

    public function getTotalMutuKeseluruhan($nim, $semester)
    {
        $this->db->select('ROUND( sum(h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala h', 'krs.nilai_angka >= h.bobot_minimum and krs.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        $this->db->where('krs.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) <=', $semester);
        $this->db->group_by('krs.nim');
        return $this->db->get('krs')->row_array();
    }

    public function MutuSeluruh($nim, $semester)
    {
        $this->db->select('ROUND( sum(h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), sum(e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('(SELECT krs.mk_id, MIN(krs.nilai_angka) nilai_angka 
        FROM `krs` 
        LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
        WHERE krs.nim = "' . $nim . '" and IFNULL(a.periode, krs.semester) <= "' . $semester . '"
        GROUP BY krs.mk_id) i', 'i.nilai_angka = krs.nilai_angka AND i.mk_id = krs.mk_id');

        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala h', 'i.nilai_angka >= h.bobot_minimum and i.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        $this->db->where('krs.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) <=', $semester);
        $this->db->group_by('krs.nim');
        return $this->db->get('krs')->row_array();
    }


    public function getById($id)
    {
        $this->db->where('krs_id', $id);
        return $this->db->get('krs')->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('krs', $data);
    }
}
