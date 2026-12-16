<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_pa extends CI_Model
{
    public function get($kode_prodi)
    {
        $this->db->select('pa.*, dosen.nama nama_dosen, mh.kode_prodi');
        $this->db->join('dosen', 'dosen.nidn = pa.nidn');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim');
        $this->db->where('mh.kode_prodi', $kode_prodi);
        $this->db->order_by('dosen.nama', 'asc');
        $this->db->group_by('pa.nidn');
        return $this->db->get('pa')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('pa')->num_rows();
    }

    public function getById($id)
    {
        $this->db->where('pa_id', $id);
        return $this->db->get('pa')->row_array();
    }

    public function getByDosen($id, $semester)
    {
        $this->db->select('pa.*, mahasiswa.*, prodi.nama_prodi, IFNULL(krs_status.status, 0) status_ajuan');

        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('krs e', 'e.nim = mh.nim', 'left');
        $this->db->join('jadwal b', 'b.jadwal_id = e.jadwal_id', 'left');
        $this->db->join('krs_status', 'krs_status.nim = e.nim and krs_status.periode = ' . $semester, 'left');

        $this->db->where('pa.nidn', $id);
        $this->db->where('NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = pa.nim)', false, false);
        $this->db->group_by('pa.nim');
        $this->db->order_by('FIELD(IFNULL(krs_status.status, 0), 2,0,1,5,3,4)', '', FALSE);
        return $this->db->get('pa')->result_array();
    }

    public function getBimbingan($nidn, $semester = null)
    {
        $this->db->select('pa.*, mahasiswa.*, COUNT(periode.periode_id) total_semester, prodi.nama_prodi, a.total_sks, krs_status.status status_ajuan');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('periode', 'periode.semester >= mh.mulai_semester');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('krs_status', 'krs_status.nim = pa.nim and krs_status.periode =' . $semester, 'left');
        $this->db->join('(SELECT pa.*, IFNULL(sum(matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) ,0) total_sks FROM `krs`
        JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        JOIN matakuliah ON matakuliah.mk_id = jadwal.mk_id
        RIGHT JOIN pa on pa.nim = krs.nim
        GROUP BY pa.nim) a', 'a.nim = pa.nim', 'left');
        $this->db->where('pa.nidn', $nidn);
        // if (!empty($semester)) :
        //     $this->db->where('krs_status.periode', $semester);
        // endif;
        $this->db->group_by('pa.nim');
        return $this->db->get('pa')->result_array();
    }

    public function getByNim($id)
    {
        $this->db->select('pa.*, dosen.nama nama_dosen, dosen.no_hp, mh.kode_prodi');
        $this->db->join('dosen', 'dosen.nidn = pa.nidn');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim');
        $this->db->where('mh.nim', $id);
        return $this->db->get('pa')->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('pa', $data);
    }


    public function update_multiple($data)
    {
        $this->db->update_batch('pa', $data, 'nim');
    }

    public function get_belum_ajukan($nidn, $semester)
    {
        $this->db->select('pa.*, mahasiswa.nama nama_mhs, dosen.nama nama_dosen');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim', 'inner');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('dosen', 'dosen.nidn = pa.nidn', 'inner');
        $this->db->where('pa.nidn', $nidn);
        $this->db->where('NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = pa.nim AND keluar.semester_keluar < "' . $semester . '")');
        $this->db->where('NOT EXISTS (SELECT * FROM krs_status WHERE krs_status.nim = pa.nim AND krs_status.periode = "' . $semester . '" AND (krs_status.status = "2" OR krs_status.status = "4"))');
        $this->db->order_by('mahasiswa.nama', 'asc');
        return $this->db->get('pa');
    }
    public function get_belum_disetujui($nidn, $semester)
    {
        $this->db->select('pa.*, mahasiswa.nama nama_mhs, dosen.nama nama_dosen');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = pa.nim', 'inner');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('dosen', 'dosen.nidn = pa.nidn', 'inner');
        $this->db->join('krs_status ks', 'ks.nim = pa.nim', 'inner');
        $this->db->where('pa.nidn', $nidn);
        $this->db->where('NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = pa.nim AND keluar.semester_keluar < "' . $semester . '")');
        $this->db->where('ks.status', '2');
        $this->db->order_by('mahasiswa.nama', 'asc');
        return $this->db->get('pa');
    }
}
