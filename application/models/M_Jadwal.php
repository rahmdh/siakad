<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Jadwal extends CI_Model
{
    public function get($kode_prodi, $periode)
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

        $this->db->where('jadwal.kode_prodi', $kode_prodi);
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal')->result_array();
    }

    public function get_disetujui($kode_prodi, $periode)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, a.terisi jadwal_terisi, ruang.nama_ruang, jadwal_lms.link, jadwal_lms.token, jadwal_rps.nama_file rps');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        $this->db->join('jadwal_lms', 'jadwal_lms.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('jadwal_rps', 'jadwal_rps.jadwal_id = jadwal.jadwal_id', 'left');

        // $this->db->join('
        // (SELECT jadwal_id, COUNT(*) terisi FROM `krs` GROUP BY jadwal_id) a
        // ', 'a.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('
        (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        WHERE krs_status.status = 4
        GROUP BY krs.jadwal_id) a
        ', 'a.jadwal_id = jadwal.jadwal_id', 'left');

        $this->db->where('jadwal.kode_prodi', $kode_prodi);
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal')->result_array();
    }

    public function jadwalByDosen($nidn, $periode)
    {
        // JANGAN DIHAPUS
        // $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, a.terisi jadwal_terisi, ruang.nama_ruang');
        // $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        // $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        // $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        // $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        // $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        // $this->db->join('
        // (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        // LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        // LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        // WHERE krs_status.status = 4 AND jadwal.nidn = "'.$nidn.'" AND jadwal.periode = "'.$periode.'"
        // GROUP BY krs.jadwal_id) a
        // ', 'a.jadwal_id = jadwal.jadwal_id', 'left');
        // $this->db->where('jadwal.nidn', $nidn);
        // $this->db->where('jadwal.periode', $periode);
        // $this->db->order_by('jadwal.semester', 'asc');
        // $this->db->order_by('jadwal.hari', 'asc');
        // $this->db->order_by('jadwal.start', 'asc');
        // return $this->db->get('jadwal');
        // 

        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, ruang.nama_ruang, jadwal_lms.link, jadwal_lms.token, jadwal_rps.nama_file rps');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        $this->db->join('jadwal_lms', 'jadwal_lms.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('jadwal_rps', 'jadwal_rps.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->where('jadwal.nidn', $nidn);
        $this->db->where('jadwal.periode', $periode);
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal');
    }

    public function jadwalByMhs($nim, $periode)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, ruang.nama_ruang');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        $this->db->join('krs', 'krs.jadwal_id = jadwal.jadwal_id');
        $this->db->join('krs_status', 'krs_status.nim = krs.nim and krs_status.periode = jadwal.periode', 'left');
        $this->db->where('krs.nim', $nim);
        $this->db->where('jadwal.periode', $periode);
        $this->db->where('krs_status.status', '4');
        $this->db->order_by('jadwal.semester', 'asc');
        $this->db->order_by('jadwal.hari', 'asc');
        $this->db->order_by('jadwal.start', 'asc');
        return $this->db->get('jadwal');
    }

    public function get_total()
    {
        return $this->db->get('jadwal')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('jadwal.*, prodi.nama_prodi, matakuliah.kode_mk, matakuliah.nama_mk, dosen.nama nama_dosen, dosen.nidn, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, ruang.nama_ruang, jadwal_lms.link, jadwal_lms.token, jadwal_rps.nama_file rps');
        $this->db->join('prodi', 'prodi.kode_prodi = jadwal.kode_prodi');
        $this->db->join('matakuliah', 'matakuliah.mk_id = jadwal.mk_id');
        $this->db->join('dosen', 'dosen.nidn = jadwal.nidn');
        $this->db->join('kelas', 'kelas.nama_kelas = jadwal.nama_kelas', 'left');
        $this->db->join('ruang', 'ruang.ruang_id = jadwal.ruang_id', 'left');
        $this->db->join('jadwal_lms', 'jadwal_lms.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->join('jadwal_rps', 'jadwal_rps.jadwal_id = jadwal.jadwal_id', 'left');
        $this->db->where('jadwal.jadwal_id', $id);
        return $this->db->get('jadwal')->row_array();
    }

    // UPDATE V2
    public function insert_multiple($data)
    {
        $this->db->insert_batch('jadwal', $data);
    }
}
