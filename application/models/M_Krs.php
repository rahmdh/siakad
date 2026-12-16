<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_krs extends CI_Model
{
    public function get($nim = null, $periode = null, $jenis_mk = null)
    {
        // $this->db->select('krs.*, jadwal.*, matakuliah.*, dosen.nama nama_dosen, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks');
        $this->db->select('krs.*, a.hari, a.start, a.end, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks, IFNULL(g.terisi ,0) terisi, a.kapasitas, ruang.nama_ruang, jadwal_lms.link, jadwal_lms.token, jadwal_rps.nama_file rps, a.kode_prodi');
        // $this->db->join('mahasiswa', 'mahasiswa.nim = krs.nim');
        // $this->db->join('jadwal', 'jadwal.jadwal_id = krs.jadwal_id');
        // $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        // $this->db->join('dosen', 'dosen.nidn = jadwal.nidn', 'left');

        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');

        $this->db->join('jadwal_lms', 'jadwal_lms.jadwal_id = a.jadwal_id', 'left');
        $this->db->join('jadwal_rps', 'jadwal_rps.jadwal_id = a.jadwal_id', 'left');

        $this->db->join('
        (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        WHERE krs_status.status = 4 OR krs_status.status = 2
        GROUP BY krs.jadwal_id) g
        ', 'g.jadwal_id = a.jadwal_id', 'left');

        $this->db->join('ruang', 'ruang.ruang_id = a.ruang_id', 'left');

        $this->db->where('mh.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $periode);
        if ($jenis_mk !== null) :
            $this->db->where('IFNULL(b.jenis_mk, e.jenis_mk) =', $jenis_mk);
        endif;
        $this->db->order_by('a.hari', 'asc');
        $this->db->order_by('a.start', 'asc');
        return $this->db->get('krs')->result_array();
    }


    public function get_jadwal($kode_prodi, $nim, $periode)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, IFNULL(a.terisi, 0) jadwal_terisi, matakuliah.wajib, ruang.nama_ruang, mk.nama_mk nama_mk_bersyarat');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn', 'left');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        $this->db->join('matakuliah mk', 'mk.mk_id = matakuliah.mk_bersyarat', 'left');

        $this->db->join('
        (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        WHERE krs_status.status = 4 OR krs_status.status = 2
        GROUP BY krs.jadwal_id) a
        ', 'a.jadwal_id = jadwal.jadwal_id', 'left');

        $this->db->where('jadwal.kode_prodi', $kode_prodi);
        $this->db->where("NOT EXISTS(SELECT jadwal_id FROM krs where krs.jadwal_id = jadwal.jadwal_id and krs.nim = '" . $nim . "')");
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal')->result_array();
    }

    public function get_jadwal_mbkm($kode_prodi, $nim, $periode)
    {
        $query = $this->db->query("SELECT a.jadwal_id, a.nama_kelas, a.semester, a.hari, a.start, a.end, a.kapasitas, a.kode_prodi, a.`nama_prodi`, a.`kode_mk`, a.`nama_mk`, a.nama_dosen, a.`nidn`, a.total_sks, a.jadwal_terisi, a.`wajib`, a.`nama_ruang`, a.nama_mk_bersyarat
        FROM (
            SELECT jadwal.jadwal_id, jadwal.nama_kelas, jadwal.semester, jadwal.hari, jadwal.start, jadwal.end, jadwal.kapasitas, jadwal.kode_prodi, `prodi`.`nama_prodi`, `matakuliah`.`kode_mk`, `matakuliah`.`nama_mk`, `dosen`.`nama` `nama_dosen`, `dosen`.`nidn`, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, IFNULL(a.terisi, 0) jadwal_terisi, `matakuliah`.`wajib`, `ruang`.`nama_ruang`, `mk`.`nama_mk` `nama_mk_bersyarat` 
            FROM `jadwal` 
            JOIN `prodi` ON `prodi`.`kode_prodi` = `jadwal`.`kode_prodi` 
            JOIN `matakuliah` ON `matakuliah`.`mk_id` = `jadwal`.`mk_id` 
            LEFT JOIN `dosen` ON `dosen`.`nidn` = `jadwal`.`nidn` 
            JOIN `kelas` ON `kelas`.`nama_kelas` = `jadwal`.`nama_kelas` 
            LEFT JOIN `ruang` ON `ruang`.`ruang_id` = `jadwal`.`ruang_id` 
            LEFT JOIN `matakuliah` `mk` ON `mk`.`mk_id` = `matakuliah`.`mk_bersyarat` 
            LEFT JOIN (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs` 
                    LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id 
                    LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode 
                    WHERE krs_status.status = 4 OR krs_status.status = 2 
                    GROUP BY krs.jadwal_id
            ) a ON `a`.`jadwal_id` = `jadwal`.`jadwal_id` 
            WHERE `jadwal`.`kode_prodi` = '$kode_prodi' 
            AND NOT EXISTS(
                SELECT jadwal_id FROM krs 
                where krs.jadwal_id = `jadwal`.`jadwal_id` and `krs`.`nim` = '$nim'
            ) AND `jadwal`.`periode` = '$periode' 

            UNION ALL

            SELECT jadwal.jadwal_id, jadwal.nama_kelas, jadwal.semester, jadwal.hari, jadwal.start, jadwal.end, jadwal.kapasitas, jadwal.kode_prodi, `prodi`.`nama_prodi`, `matakuliah`.`kode_mk`, `matakuliah`.`nama_mk`, `dosen`.`nama` `nama_dosen`, `dosen`.`nidn`, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, IFNULL(a.terisi, 0) jadwal_terisi, `matakuliah`.`wajib`, `ruang`.`nama_ruang`, `mk`.`nama_mk` `nama_mk_bersyarat` 
            FROM `jadwal` 
            INNER JOIN `prodi` ON `prodi`.`kode_prodi` = `jadwal`.`kode_prodi` 
            INNER JOIN `matakuliah` ON `matakuliah`.`mk_id` = `jadwal`.`mk_id` 
            LEFT JOIN `dosen` ON `dosen`.`nidn` = `jadwal`.`nidn` 
            INNER JOIN `kelas` ON `kelas`.`nama_kelas` = `jadwal`.`nama_kelas` 
            LEFT JOIN `ruang` ON `ruang`.`ruang_id` = `jadwal`.`ruang_id` 
            LEFT JOIN `matakuliah` `mk` ON `mk`.`mk_id` = `matakuliah`.`mk_bersyarat` 
            LEFT JOIN (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs` 
                    LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id 
                    LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode 
                    WHERE krs_status.status = 4 OR krs_status.status = 2 
                    GROUP BY krs.jadwal_id
            ) a ON `a`.`jadwal_id` = `jadwal`.`jadwal_id` 
            WHERE `jadwal`.`kode_prodi` != '$kode_prodi' 
            AND NOT EXISTS(
                SELECT jadwal_id FROM krs 
                where krs.jadwal_id = `jadwal`.`jadwal_id` and `krs`.`nim` = '$nim'
            ) AND `jadwal`.`periode` = '$periode'  AND jadwal.mbkm='1'
        )a
        ORDER BY a.`semester` ASC, a.`hari` ASC, a.`start` ASC");
        return $query->result_array();
    }

    public function jadwalById($id, $nim, $periode, $jadwal_id)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, a.terisi jadwal_terisi, matakuliah.wajib');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn', 'left');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas');

        $this->db->join('
        (SELECT jadwal_id, COUNT(*) terisi FROM `krs` GROUP BY jadwal_id) a
        ', 'a.jadwal_id = jadwal.jadwal_id', 'left');

        // $this->db->join('krs', 'krs.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->where('jadwal.kode_prodi', $id);
        $this->db->where('jadwal.jadwal_id', $jadwal_id);
        $this->db->where("!EXISTS(SELECT jadwal_id FROM krs where krs.jadwal_id = jadwal.jadwal_id and krs.nim = '" . $nim . "')");
        // $this->db->where('jadwal.jadwal_id != krs.jadwal_id');
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        return $this->db->get('jadwal')->row_array();
    }

    public function CekjadwalById($kode_prodi, $nim, $periode, $jadwal_id)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, a.terisi jadwal_terisi, matakuliah.wajib');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn', 'left');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas');
        $this->db->join('krs', 'krs.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('krs_status', 'krs_status.nim = krs.nim and krs_status.periode = jadwal.periode', 'left');

        $this->db->join('
        (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        WHERE krs_status.status = 4 OR krs_status.status = 2
        GROUP BY krs.jadwal_id) a
        ', 'a.jadwal_id = jadwal.jadwal_id', 'left');

        // $this->db->join('krs', 'krs.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->where('jadwal.kode_prodi', $kode_prodi);
        $this->db->where('jadwal.jadwal_id', $jadwal_id);
        $this->db->where('krs_status.status !=', '3');
        $this->db->or_where('krs_status.status !=', '5');
        $this->db->where("!EXISTS(SELECT jadwal_id FROM krs where krs.jadwal_id = jadwal.jadwal_id and krs.nim = '" . $nim . "')");
        // $this->db->where('jadwal.jadwal_id != krs.jadwal_id');
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        return $this->db->get('jadwal')->row_array();
    }

    public function CekKuota($kode_prodi, $nim, $periode, $jadwal_id)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, a.terisi jadwal_terisi, ruang.nama_ruang');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');

        // $this->db->join('
        // (SELECT jadwal_id, COUNT(*) terisi FROM `krs` GROUP BY jadwal_id) a
        // ', 'a.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('
        (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        WHERE krs_status.status = 4 or krs_status.status = 2
        GROUP BY krs.jadwal_id) a
        ', 'a.jadwal_id = jadwal.jadwal_id', 'left');
        if ($kode_prodi != null) :
            $this->db->where('jadwal.kode_prodi', $kode_prodi);
        endif;
        $this->db->where('jadwal.jadwal_id', $jadwal_id);
        $this->db->where('jadwal.periode', $periode);
        // $this->db->where("NOT EXISTS(SELECT jadwal_id FROM krs where krs.jadwal_id = jadwal.jadwal_id and krs.nim = " . $nim . ")");
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal')->row_array();
    }

    public function total_sks($nim, $periode)
    {
        $this->db->select('sum(IFNULL(b.sks_tatapmuka, d.sks_tatapmuka) + IFNULL(b.sks_praktek, d.sks_praktek) + IFNULL(b.sks_praktek_lapangan, d.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, d.sks_simulasi)) total_sks');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        // $this->db->join('matakuliah', 'matakuliah.mk_id = krs.mk_id');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left', 'left');
        $this->db->join('matakuliah d', 'd.mk_id = krs.mk_id', 'left');
        $this->db->where('mh.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $periode);
        $this->db->group_by('krs.nim');
        return $this->db->get('krs')->row_array();
    }

    public function total_sks_keseluruhan($nim, $periode)
    {
        $this->db->select('sum(IFNULL(b.sks_tatapmuka, d.sks_tatapmuka) + IFNULL(b.sks_praktek, d.sks_praktek) + IFNULL(b.sks_praktek_lapangan, d.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, d.sks_simulasi)) total_sks');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        // $this->db->join('matakuliah', 'matakuliah.mk_id = krs.mk_id');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left', 'left');
        $this->db->join('matakuliah d', 'd.mk_id = krs.mk_id', 'left');
        $this->db->where('mh.nim', $nim);
        $this->db->where('IFNULL(a.periode, krs.semester) <=', $periode);
        $this->db->group_by('krs.nim');
        return $this->db->get('krs')->row_array();
    }

    public function getById($id)
    {
        $this->db->where('krs_id', $id);
        return $this->db->get('krs')->row_array();
    }

    public function getKrsStatus($periode = null, $status = null, $prodi = null, $fakultas = null)
    {
        if ($prodi != null) :
            $this->db->join('mahasiswa_histori mh', 'mh.nim=ks.nim', 'inner');
            $this->db->where('mh.kode_prodi', $prodi);
        endif;
        if ($fakultas != null) :
            $this->db->join('mahasiswa_histori mh', 'mh.nim=ks.nim', 'inner');
            $this->db->join('prodi p', 'p.kode_prodi=mh.kode_prodi', 'inner');
            $this->db->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
            $this->db->where('f.kode', "'$fakultas'");
        endif;
        $this->db->where('ks.periode', $periode);
        $this->db->where('ks.status', $status);
        return $this->db->get('krs_status ks');
    }

    function getKrsStatusDetail($periode, $status, $kode_prodi = null, $fakultas = null)
    {
        $this->datatables->select('ks.id, ks.nim, ks.periode, ks.status, m.nama as nama_mhs, pa.nidn, d.nama as nama_dosen, ks.date_created, p.nama_prodi');
        $this->datatables->from('krs_status ks');
        $this->datatables->join('mahasiswa_histori mh', 'mh.nim = ks.nim', 'inner');
        $this->datatables->join('mahasiswa m', 'm.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->datatables->join('pa', 'pa.nim=ks.nim', 'inner');
        $this->datatables->join('dosen d', 'd.nidn=pa.nidn', 'inner');
        $this->datatables->join('prodi p', ' p.kode_prodi=mh.kode_prodi', 'inner');
        $this->datatables->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->datatables->where('ks.periode', $periode);
        $this->datatables->where('ks.status', $status);
        if ($kode_prodi !== null) :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($fakultas !== null) :
            $this->datatables->where('f.kode', $fakultas);
        endif;
        return $this->datatables->generate();
    }

    public function getKrs($periode = null, $status = null, $nilai = null, $nidn = null, $kode_prodi = null, $fakultas = null)
    {
        $this->db->select('krs.nim, m.nama nama_mhs, krs.nilai_angka, j.nidn, j.nama_kelas, r.nama_ruang, mk.nama_mk, p.nama_prodi, j.periode, d.nama nama_dosen, ks.status');
        $this->db->join('mahasiswa_histori mh', ' mh.nim=krs.nim', 'inner');
        $this->db->join('mahasiswa m', ' m.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->db->join('jadwal j', ' j.jadwal_id=krs.jadwal_id', 'inner');
        $this->db->join('matakuliah mk', ' mk.mk_id=j.mk_id', 'inner');
        $this->db->join('ruang r', ' r.ruang_id=j.ruang_id', 'inner');
        $this->db->join('dosen d', ' d.nidn=j.nidn ', 'inner');
        $this->db->join('prodi p', ' p.kode_prodi=j.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->db->join('krs_status ks', ' ks.nim=krs.nim AND ks.periode=j.periode', 'inner');
        if ($periode !== null) {
            $this->db->where('j.periode', $periode);
        }
        if ($status !== null) {
            $this->db->where('ks.status', $status);
        }
        if ($nilai !== null) {
            $this->db->where('krs.nilai_angka', $nilai);
        }
        if ($nidn !== null) {
            $this->db->where('j.nidn', $nidn);
        }
        if ($kode_prodi !== null) {
            $this->db->where('j.kode_prodi', $kode_prodi);
        }
        if ($fakultas !== null) {
            $this->db->where('f.kode', $fakultas);
        }
        return $this->db->get('krs');
    }

    function getKrs_detail($periode = null, $status = null, $nilai = null, $nidn = null, $kode_prodi = null, $fakultas = null)
    {
        $this->datatables->select('krs.krs_id as id, krs.nim, m.nama as nama_mhs, krs.nilai_angka, j.nidn, j.nama_kelas, r.nama_ruang, mk.kode_mk, mk.nama_mk, p.nama_prodi, j.periode, d.nama as nama_dosen, ks.status, h.nama as nama_hari, j.start, j.end');
        $this->datatables->from('krs');
        $this->datatables->join('mahasiswa_histori mh', ' mh.nim=krs.nim', 'inner');
        $this->datatables->join('mahasiswa m', ' m.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->datatables->join('jadwal j', ' j.jadwal_id=krs.jadwal_id', 'inner');
        $this->datatables->join('matakuliah mk', ' mk.mk_id=j.mk_id', 'inner');
        $this->datatables->join('ruang r', ' r.ruang_id=j.ruang_id', 'inner');
        $this->datatables->join('dosen d', ' d.nidn=j.nidn ', 'inner');
        $this->datatables->join('prodi p', ' p.kode_prodi=j.kode_prodi', 'inner');
        $this->datatables->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->datatables->join('hari h', ' h.id=j.hari', 'inner');
        $this->datatables->join('krs_status ks', ' ks.nim=krs.nim AND ks.periode=j.periode', 'inner');
        if ($periode !== null) {
            $this->datatables->where('j.periode', $periode);
        }
        if ($status !== null) {
            $this->datatables->where('ks.status', $status);
        }
        if ($nilai !== null) {
            $this->datatables->where('krs.nilai_angka', $nilai);
        }
        if ($nidn !== null) {
            $this->datatables->where('j.nidn', $nidn);
        }
        if ($kode_prodi !== null) {
            $this->datatables->where('j.kode_prodi', $kode_prodi);
        }
        if ($fakultas !== null) {
            $this->datatables->where('f.kode', $fakultas);
        }
        return $this->datatables->generate();
    }

    public function getBelumInputKrs($periode = null, $kode_prodi = null, $fakultas = null)
    {
        $this->db->select('ht.nim, ht.status_bayar, m.nama nama_mhs, mh.kode_prodi, p.nama_prodi, akm.status_akm');
        $this->db->join('mahasiswa_histori mh', ' mh.nim=ht.nim', 'inner');
        $this->db->join('mahasiswa m', ' m.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->db->join('prodi p', ' p.kode_prodi=mh.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->db->join('pa', ' pa.nim=mh.nim', 'inner');
        $this->db->join('dosen d', ' d.nidn=pa.nidn', 'inner');
        $this->db->join('akm', ' akm.nim=ht.nim AND akm.semester=ht.semester', 'inner');
        $this->db->where("ht.semester='$periode' AND ht.periode_buat='$periode' AND ht.status_bayar='paid' AND (akm.status_akm = 'A' OR akm.status_akm = 'N')");
        $this->db->where("NOT EXISTS (
                SELECT ks.nim FROM krs_status ks WHERE ks.periode='$periode' AND ks.nim=ht.nim
            )");
        if ($kode_prodi !== null) :
            $this->db->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($fakultas !== null) {
            $this->db->where('f.kode', $fakultas);
        }
        return $this->db->get('h2h_tagihan ht');
    }

    public function getBelumInputKrs_detail($periode = null, $kode_prodi = null, $fakultas = null)
    {
        $this->datatables->select('ht.id, ht.nim, ht.status_bayar, m.nama as nama_mhs, mh.kode_prodi, p.nama_prodi, akm.status_akm, pa.nidn, d.nama as nama_dosen');
        $this->datatables->from('h2h_tagihan ht');
        $this->datatables->join('mahasiswa_histori mh', ' mh.nim=ht.nim', 'inner');
        $this->datatables->join('mahasiswa m', ' m.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->datatables->join('prodi p', ' p.kode_prodi=mh.kode_prodi', 'inner');
        $this->datatables->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->datatables->join('akm', ' akm.nim=ht.nim AND akm.semester=ht.semester', 'inner');
        $this->datatables->join('pa', ' pa.nim=mh.nim', 'inner');
        $this->datatables->join('dosen d', ' d.nidn=pa.nidn', 'inner');
        $this->datatables->where("ht.semester='$periode' AND ht.periode_buat='$periode' AND ht.status_bayar='paid' AND (akm.status_akm = 'A' OR akm.status_akm = 'N')");
        $this->datatables->where("NOT EXISTS (
                SELECT ks.nim FROM krs_status ks WHERE ks.periode='$periode' AND ks.nim=ht.nim
            )");
        if ($kode_prodi !== null) :
            $this->datatables->where("mh.kode_prodi", $kode_prodi);
        endif;
        if ($fakultas !== null) {
            $this->datatables->where('f.kode', $fakultas);
        }
        return $this->datatables->generate();
    }
}
