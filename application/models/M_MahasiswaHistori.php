<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_MahasiswaHistori extends CI_Model
{

    public function get($id, $nim)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, periode.keterangan, jenis_pendaftaran.nama nama_jenispendaftaran, jalur_pendaftaran.nama nama_jalurpendaftaran, jenis_tinggal.nama nama_jenistinggal, alat_transportasi.nama nama_alattransportasi, jenis_pembiayaan.nama nama_jenispembiayaan, a1.nama nama_ayah_pendidikan, a2.nama nama_ayah_pekerjaan, a3.nama nama_ayah_penghasilan, i1.nama nama_ibu_pendidikan, i2.nama nama_ibu_pekerjaan, i3.nama nama_ibu_penghasilan, w1.nama nama_wali_pendidikan, w2.nama nama_wali_pekerjaan, w3.nama nama_wali_penghasilan, ms.sekolah_nama, ms.sekolah_alamat, ms.sekolah_kontak, ms.sekolah_kecamatan, dw.nm_wil sekolah_nm_wil, ms.mahasiswa_id mahasiswa_id_ms, ms.sekolah_jenis, js.nama nama_sekolah_jenis');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('jenis_sekolah js', 'js.id = ms.sekolah_jenis', 'left');
        $this->db->join('data_wilayah dw', 'dw.id_wil = ms.sekolah_kecamatan', 'left');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('periode', 'periode.semester = mh.mulai_semester');
        $this->db->join('jenis_pendaftaran', 'jenis_pendaftaran.id = mh.jenis_pendaftaran', 'left');
        $this->db->join('jalur_pendaftaran', 'jalur_pendaftaran.id = mh.jalur_pendaftaran', 'left');
        $this->db->join('jenis_tinggal', 'jenis_tinggal.id = mahasiswa.jenis_tinggal', 'left');
        $this->db->join('alat_transportasi', 'alat_transportasi.id = mahasiswa.alat_transportasi', 'left');
        $this->db->join('jenis_pembiayaan', 'jenis_pembiayaan.id = mh.jenis_pembiayaan', 'left');
        $this->db->join('pendidikan a1', 'a1.id = mahasiswa.ayah_pendidikan', 'left');
        $this->db->join('pekerjaan a2', 'a2.id = mahasiswa.ayah_pekerjaan', 'left');
        $this->db->join('penghasilan a3', 'a3.id = mahasiswa.ayah_penghasilan', 'left');
        $this->db->join('pendidikan i1', 'i1.id = mahasiswa.ibu_pendidikan', 'left');
        $this->db->join('pekerjaan i2', 'i2.id = mahasiswa.ibu_pekerjaan', 'left');
        $this->db->join('penghasilan i3', 'i3.id = mahasiswa.ibu_penghasilan', 'left');
        $this->db->join('pendidikan w1', 'w1.id = mahasiswa.wali_pendidikan', 'left');
        $this->db->join('pekerjaan w2', 'w2.id = mahasiswa.wali_pekerjaan', 'left');
        $this->db->join('penghasilan w3', 'w3.id = mahasiswa.wali_penghasilan', 'left');
        $this->db->where('mahasiswa.mahasiswa_id', $id);
        $this->db->where('mh.nim', $nim);
        $this->db->order_by('mh.mulai_semester', 'desc');
        return $this->db->get('mahasiswa_histori mh')->result_array();
    }

    public function getLengkap($id, $semester = null, $nim = null)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, periode.keterangan, jenis_pendaftaran.nama nama_jenispendaftaran, jalur_pendaftaran.nama nama_jalurpendaftaran, jenis_tinggal.nama nama_jenistinggal, alat_transportasi.nama nama_alattransportasi, jenis_pembiayaan.nama nama_jenispembiayaan, a1.nama nama_ayah_pendidikan, a2.nama nama_ayah_pekerjaan, a3.nama nama_ayah_penghasilan, i1.nama nama_ibu_pendidikan, i2.nama nama_ibu_pekerjaan, i3.nama nama_ibu_penghasilan, w1.nama nama_wali_pendidikan, w2.nama nama_wali_pekerjaan, w3.nama nama_wali_penghasilan, a.ukt, account.foto, COUNT(c.periode_id) total_semester, ms.sekolah_nama, ms.sekolah_alamat, ms.sekolah_kontak, ms.sekolah_kecamatan, dw.nm_wil sekolah_nm_wil, ms.mahasiswa_id mahasiswa_id_ms, ms.sekolah_jenis, js.nama nama_sekolah_jenis');
        if ($semester != null) :
            $this->db->select('IFNULL(d.status_akm , "N") status_akm');
        endif;
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('jenis_sekolah js', 'js.id = ms.sekolah_jenis', 'left');
        $this->db->join('data_wilayah dw', 'dw.id_wil = ms.sekolah_kecamatan', 'left');
        $this->db->join('account', 'account.account_id = mahasiswa.mahasiswa_id');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('periode', 'periode.semester = mh.mulai_semester', 'left');
        $this->db->join('jenis_pendaftaran', 'jenis_pendaftaran.id = mh.jenis_pendaftaran', 'left');
        $this->db->join('jalur_pendaftaran', 'jalur_pendaftaran.id = mh.jalur_pendaftaran', 'left');
        $this->db->join('jenis_tinggal', 'jenis_tinggal.id = mahasiswa.jenis_tinggal', 'left');
        $this->db->join('alat_transportasi', 'alat_transportasi.id = mahasiswa.alat_transportasi', 'left');
        $this->db->join('jenis_pembiayaan', 'jenis_pembiayaan.id = mh.jenis_pembiayaan', 'left');
        $this->db->join('pendidikan a1', 'a1.id = mahasiswa.ayah_pendidikan', 'left');
        $this->db->join('pekerjaan a2', 'a2.id = mahasiswa.ayah_pekerjaan', 'left');
        $this->db->join('penghasilan a3', 'a3.id = mahasiswa.ayah_penghasilan', 'left');
        $this->db->join('pendidikan i1', 'i1.id = mahasiswa.ibu_pendidikan', 'left');
        $this->db->join('pekerjaan i2', 'i2.id = mahasiswa.ibu_pekerjaan', 'left');
        $this->db->join('penghasilan i3', 'i3.id = mahasiswa.ibu_penghasilan', 'left');
        $this->db->join('pendidikan w1', 'w1.id = mahasiswa.wali_pendidikan', 'left');
        $this->db->join('pekerjaan w2', 'w2.id = mahasiswa.wali_pekerjaan', 'left');
        $this->db->join('penghasilan w3', 'w3.id = mahasiswa.wali_penghasilan', 'left');
        $this->db->join('(SELECT biaya_ukt.nim, biaya_ukt.ukt, biaya_ukt.mulai_semester FROM biaya_ukt 
                            JOIN (
                                SELECT nim, MAX(mulai_semester) mulai_semester FROM biaya_ukt GROUP BY nim 
                            )b on biaya_ukt.nim = b.nim AND biaya_ukt.mulai_semester = b.mulai_semester
                            WHERE biaya_ukt.mulai_semester <= "' . $semester . '") a', 'mh.nim = a.nim', 'left');

        $this->db->join('periode c', 'c.semester >= mh.mulai_semester');
        if ($semester != null) :
            $this->db->join("akm d", "d.nim = mh.nim AND d.semester = " . $semester, "left");
        endif;
        $this->db->where('mahasiswa.mahasiswa_id', $id);
        $this->db->where('mh.nim', $nim);
        return $this->db->get('mahasiswa_histori mh')->row_array();
    }

    public function getByNim($id)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, COUNT(periode.periode_id) total_semester');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('periode', 'periode.semester >= mh.mulai_semester');
        // $this->db->join('(SELECT COUNT(periode_id) total_semester FROM `periode` WHERE semester >= mh.mulai_semester) a', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->where('mh.nim', $id);
        return $this->db->get('mahasiswa_histori mh')->row_array();
    }

    public function getSemester($nim, $semester)
    {
        $this->db->select("a.nim, b.semester");
        $this->db->join("periode b", "b.semester >= a.mulai_semester", "right");
        $this->db->where("a.nim", $nim);
        $this->db->where("b.semester <=", $semester);
        return $this->db->get('mahasiswa_histori a')->num_rows();
    }


    public function insert_multiple($data)
    {
        $this->db->insert_batch('mahasiswa', $data);
    }

    public function insert_multiple_sekolah($data)
    {
        $this->db->insert_batch('mahasiswa_sekolah', $data);
    }

    public function update_multiple($data)
    {
        $this->db->update_batch('mahasiswa', $data, 'nim');
    }
}
