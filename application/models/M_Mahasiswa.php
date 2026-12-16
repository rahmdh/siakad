<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mahasiswa extends CI_Model
{
    function get($kode_prodi = null, $mulai_semester = null, $status_mhs = null)
    {
        $data['user'] = akses();
        $semester = $data['user']['semester'];
        $role = $data['user']['role'];
        $fakultas = $data['user']['fakultas'];

        $this->datatables->select('mahasiswa.mahasiswa_id, mahasiswa.nama, mh.nim, mahasiswa.jenis_kelamin, prodi.nama_prodi, mh.mulai_semester, mahasiswa.id,
        status_mhs.status_mhs
        ');
        $this->datatables->from('mahasiswa_histori mh');
        $this->datatables->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->datatables->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->datatables->join('fakultas', 'fakultas.uniqid = prodi.fakultasId', 'inner');
        $this->datatables->join('(
            SELECT 
                mh.nim, 
                COALESCE(
                    keluar.jenis_keluar, 
                    CASE 
                        WHEN (akm.status_akm != "A" AND akm.status_akm != "N") THEN akm.status_akm 
                        WHEN (ks.status = 4 AND ht.status_bayar = "paid") THEN "A"
                        #WHEN akm.status_akm IS NULL THEN "N"
                        #ELSE akm.status_akm 
                        ELSE "N"
                    END
                ) AS status_mhs
            FROM mahasiswa_histori mh
            LEFT JOIN keluar ON keluar.nim = mh.nim AND keluar.semester_keluar < "' . $semester . '"
            LEFT JOIN h2h_tagihan ht ON ht.nim = mh.nim AND ht.semester = "' . $semester . '"
            LEFT JOIN krs_status ks ON ks.nim = mh.nim AND ks.periode = "' . $semester . '"
            LEFT JOIN akm ON akm.nim = mh.nim AND akm.semester = "' . $semester . '"
            GROUP BY mh.nim
        ) AS status_mhs', 'status_mhs.nim = mh.nim', 'left');
        // $this->datatables->join('akm', 'akm.nim = mh.nim AND akm.semester = "' . $this->session->userdata('semester') . '"', 'left');
        // $this->datatables->join('h2h_tagihan ht', 'ht.nim = mh.nim AND ht.semester = "' . $this->session->userdata('semester') . '"', 'left');
        // $this->datatables->join('krs_status ks', 'ks.nim = mh.nim AND ks.periode = "' . $this->session->userdata('semester') . '"', 'left');
        // $this->datatables->join('keluar', 'keluar.nim = mh.nim', 'left');

        if ($role == 'fakultas' and $kode_prodi == 'all') :
            $this->datatables->where('fakultas.kode', $fakultas);
        elseif ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($mulai_semester != 'all') :
            $this->datatables->where('mh.mulai_semester', $mulai_semester);
        endif;
        if ($status_mhs != 'all') :
            $this->datatables->where('status_mhs.status_mhs', $status_mhs);
        endif;
        if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') :
            $hapus = '
            <button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                <i class="far fa-trash-alt"></i>
            </button>
            ';
            $script_hapus = '
            <script>
                function hapus$1() {
                    Swal.fire({
                        title: "Apakah anda yakin?",
                        text: "Akun yang dihapus tidak akan bisa dikembalikan lagi!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.value == true) {
                            Swal.fire({
                                title: "Apakah anda yakin?",
                                text: "Data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Ya, saya yakin!"
                            }).then((result) => {
                                if (result.value == true) {
                                    window.location = "' . base_url("mahasiswa/hapus/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '&status_mhs=' . $status_mhs . '&nim=$3"
                                }
                            })
                        }
                    })
                }
            </script>
            ';
        else :
            $hapus = '';
            $script_hapus = '';
        endif;

        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("mahasiswa/view/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '&status_mhs=' . $status_mhs . '&nim=$3" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data" >
                <i class="far fa-eye"></i>
            </a>
            ' . $hapus . '
        </div>
        ' . $script_hapus . '
        ', 'mahasiswa_id,mahasiswa.nama,nim,jenis_kelamin, prodi.nama_prodi,mulai_semester,id');
        return $this->datatables->generate();
    }

    public function get_total()
    {
        return $this->db->get('mahasiswa')->num_rows();
    }

    public function getById($id, $nim)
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
        return $this->db->get('mahasiswa_histori mh')->row_array();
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
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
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

        $this->db->join('periode c', 'c.semester >= mh.mulai_semester', 'inner');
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
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('periode', 'periode.semester >= mh.mulai_semester', 'inner');
        // $this->db->join('(SELECT COUNT(periode_id) total_semester FROM `periode` WHERE semester >= mh.mulai_semester) a', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->where('mh.nim', "$id");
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

    public function insert_multiple($data = null, $table = null)
    {
        if ($table == null) {
            $table = 'mahasiswa';
        }
        $this->db->insert_batch($table, $data);
    }

    public function insert_multiple_sekolah($data)
    {
        $this->db->insert_batch('mahasiswa_sekolah', $data);
    }

    public function insert_multiple_histori($data)
    {
        $this->db->insert_batch('mahasiswa_histori', $data);
    }

    // public function update_multiple($data)
    // {
    //     $this->db->update_batch('mahasiswa', $data, 'nim');
    // }

    public function getHistori($mahasiswa_id = null)
    {
        $this->db->select('mh.id, mh.nim, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, jenis_pendaftaran.nama jenis_pendaftaran, jalur_pendaftaran.nama jalur_pendaftaran, jenis_pembiayaan.nama jenis_pembiayaan, prodi.nama_prodi nama_prodi, jenis_beasiswa.nama nama_beasiswa, keluar.jenis_keluar');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('jenis_pendaftaran', 'jenis_pendaftaran.id = mh.jenis_pendaftaran', 'left');
        $this->db->join('jalur_pendaftaran', 'jalur_pendaftaran.id = mh.jalur_pendaftaran', 'left');
        $this->db->join('jenis_pembiayaan', 'jenis_pembiayaan.id = mh.jenis_pembiayaan', 'left');
        $this->db->join('jenis_beasiswa', 'jenis_beasiswa.id = mh.jenis_beasiswa', 'left');
        $this->db->join('keluar', 'keluar.nim = mh.nim', 'left');
        $this->db->where('mh.mahasiswa_id', $mahasiswa_id);
        $this->db->order_by('mh.mulai_semester', 'desc');
        return $this->db->get('mahasiswa_histori mh');
    }

    public function getHistoriDetail($id = null)
    {
        $this->db->select('mh.*, mahasiswa.nama');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->where('mh.id', $id);
        return $this->db->get('mahasiswa_histori mh');
    }

    public function getTransferDetail($id = null, $mahasiswa_id = null, $nim = null)
    {
        $this->db->select('nt.*, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = nt.nim', 'inner');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->where('nt.id', $id);
        $this->db->where('nt.nim', $nim);
        $this->db->where('mh.mahasiswa_id', $mahasiswa_id);
        return $this->db->get('nilai_transfer nt');
    }

    public function getBasic($mahasiswa_id)
    {
        $this->db->select('m.*');
        $this->db->where('m.mahasiswa_id', $mahasiswa_id);
        return $this->db->get('mahasiswa m');
    }

    public function getByNimNew($id)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jenis_beasiswa, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, keluar.jenis_keluar, fakultas.kode kode_fakultas, fakultas.uniqid fakultas_id');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('fakultas', 'fakultas.uniqid = prodi.fakultasId', 'inner');
        $this->db->join('keluar', 'keluar.nim = mh.nim', 'LEFT');
        $this->db->where('mh.nim', "$id");
        return $this->db->get('mahasiswa_histori mh')->row_array();
    }

    public function getByNimSederhana($nim)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jenis_beasiswa, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, fakultas.kode kode_fakultas, fakultas.uniqid fakultas_id');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        // $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        // $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('fakultas', 'fakultas.uniqid = prodi.fakultasId', 'inner');
        // $this->db->join('keluar', 'keluar.nim = mh.nim', 'LEFT');
        $this->db->where('mh.nim', "$nim");
        return $this->db->get('mahasiswa_histori mh')->row_array();
    }

    public function nget_total()
    {
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        return $this->db->get('mahasiswa_histori mh')->num_rows();
    }

    public function update_multiple_new($data)
    {
        $this->db->update_batch('mahasiswa_histori', $data, 'nim');
    }
}
