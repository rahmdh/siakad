<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mbkm extends CI_Model
{
    public function get($periode = null, $kode_prodi = null, $nidn = null, $nim = null, $exists = null)
    {
        $user = akses();
        $this->db->select('a.uniqid aktivitas_id, a.account_created, a.periode, a.jenis, a.judul, a.kode_prodi, a.start, a.end, am.deskripsi, am.prodi, am.kompetensi, m.nama nama_mitra, m.alamat alamat_mitra, ja.nama jenis_aktivitas, IFNULL(amk.total_sks, 0) total_sks, IFNULL(amk.total_mk, 0) total_mk, am.kapasitas, ad1.nidn dpl1, ad2.nidn dpl2, d.nama nama_dpl1, d2.nama nama_dpl2, p.nama_prodi, IFNULL(nt.total, 0) total_konversi, IFNULL(nt.total_mk, 0) total_mk_nt,');
        $this->db->select("IFNULL(
        (SELECT 
            COUNT(ap.id) 
        FROM 
            aktivitas_peserta ap 
        WHERE 
            ap.aktivitas_id = a.uniqid AND (ap.status='setuju' OR ap.status='ajukan')
        ), 0) AS total_mahasiswa", FALSE);

        if ($nim != null) :
            $this->db->select('ap.status status_apt, account.nama nama_akun');
        endif;
        $this->db->join('aktivitas_mbkm am', 'am.aktivitas_id=a.uniqid', 'inner');
        $this->db->join('mitra m', 'm.uniqid=am.mitra', 'inner');
        $this->db->join('jenis_aktivitas ja', 'ja.id=a.jenis', 'inner');
        $this->db->join('aktivitas_dosen ad1', 'ad1.aktivitas_id=a.uniqid and ad1.urutan="1"', 'inner');
        $this->db->join('dosen d', 'd.nidn=ad1.nidn', 'inner');
        $this->db->join('aktivitas_dosen ad2', 'ad2.aktivitas_id=a.uniqid and ad2.urutan="2"', 'left');
        $this->db->join('dosen d2', 'd2.nidn=ad2.nidn', 'left');
        $this->db->join('prodi p', 'p.kode_prodi=a.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid=p.fakultasId', 'inner');
        $this->db->join("(SELECT am.aktivitas_id,
            SUM(mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks,
            COUNT(am.mk_id) total_mk
            FROM `aktivitas_mk` am
            INNER JOIN matakuliah mk ON mk.mk_id=am.mk_id
            GROUP BY am.aktivitas_id) amk
            ", "amk.aktivitas_id=a.uniqid", "left");
        $this->db->join("( SELECT a.aktivitas_id, COUNT(a.nim) total, 
            ROUND((sum(a.total_mk) / COUNT(a.total_mk)),0) total_mk FROM (
                SELECT nt.nim, nt.aktivitas_id, ifnull(COUNT(nt.diakui_mk_id),0) total_mk FROM nilai_transfer nt
                INNER JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
                GROUP BY nt.nim , nt.aktivitas_id
            ) a
            GROUP BY a.aktivitas_id) nt
            ", "nt.aktivitas_id=a.uniqid", "left");
        if ($nim != null) :
            $this->db->join('aktivitas_peserta ap', 'ap.aktivitas_id=a.uniqid', 'inner');
            $this->db->join('account', 'account.account_id=ap.account_approved', 'left');
        endif;
        $this->db->where('a.periode', $periode);
        if ($nidn != null) {
            $this->db->where('ad1.nidn', $nidn);
            $this->db->or_where('ad2.nidn', $nidn);
        }
        if ($nim != null) :
            $this->db->where('ap.nim', $nim);
        endif;
        if ($kode_prodi != 'all' and $kode_prodi !== null) {
            $this->db->where('a.kode_prodi', $kode_prodi);
        } elseif ($kode_prodi == 'all' and $user['role'] == 'fakultas') {
            $this->db->where('f.kode', $user['fakultas']);
        }
        if ($exists != null) {
            $this->db->where("NOT EXISTS (
                SELECT * from aktivitas_peserta ap 
                WHERE ap.nim='$exists' AND
                ap.aktivitas_id = a.uniqid
            )");
        }
        return $this->db->get('aktivitas a');
    }

    public function getById($aktivitas_id = null, $nim = null, $periode = null)
    {
        $this->db->select('a.uniqid aktivitas_id, a.periode, a.jenis, a.judul, a.kode_prodi, a.start, a.end, am.mitra, am.deskripsi, am.prodi, am.kompetensi, am.kapasitas, ad1.nidn dpl1, ad2.nidn dpl2, ja.nama jenis_aktivitas, p.nama_prodi, m.nama nama_mitra, m.alamat alamat_mitra, m.kode_pt, d.nama nama_dpl1, d2.nama nama_dpl2, IFNULL(amk.total_sks, 0) total_sks');

        // $this->db->select("(SELECT 
        //     COUNT(apt.id) 
        // FROM 
        //     aktivitas_ptemp apt 
        // WHERE 
        //     apt.aktivitas_id = a.uniqid 
        //     AND (apt.status = 'ajukan' OR apt.status = 'setuju')
        // GROUP BY apt.aktivitas_id, apt.nim
        // ) + 
        // (SELECT 
        //     COUNT(ap.id) 
        // FROM 
        //     aktivitas_peserta ap 
        // WHERE 
        //     ap.aktivitas_id = a.uniqid
        // GROUP BY ap.aktivitas_id, ap.nim
        // ) AS total_mahasiswa", FALSE);
        $this->db->select("
        (SELECT 
            COUNT(ap.id) 
        FROM 
            aktivitas_peserta ap 
        WHERE 
            ap.aktivitas_id = a.uniqid AND (ap.status='setuju' OR ap.status='ajukan')
        ) AS total_mahasiswa", FALSE);

        if ($nim != null) :
            $this->db->select('ap.status status_apt, account.nama nama_akun');
        endif;

        $this->db->join('aktivitas_mbkm am', 'am.aktivitas_id=a.uniqid', 'inner');
        $this->db->join('mitra m', 'm.uniqid=am.mitra', 'inner');
        $this->db->join('jenis_aktivitas ja', 'ja.id=a.jenis', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi=a.kode_prodi', 'inner');
        $this->db->join('aktivitas_dosen ad1', 'ad1.aktivitas_id=a.uniqid and ad1.urutan="1"', 'inner');
        $this->db->join('dosen d', 'd.nidn=ad1.nidn', 'inner');
        $this->db->join('aktivitas_dosen ad2', 'ad2.aktivitas_id=a.uniqid and ad2.urutan="2"', 'left');
        $this->db->join('dosen d2', 'd2.nidn=ad2.nidn', 'left');
        if ($nim != null) :
            $this->db->join('aktivitas_peserta ap', 'ap.aktivitas_id=a.uniqid', 'inner');
            $this->db->join('account', 'account.account_id=ap.account_approved', 'left');
        endif;
        $this->db->join("(SELECT am.aktivitas_id,
            SUM(mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks
            FROM `aktivitas_mk` am
            INNER JOIN matakuliah mk ON mk.mk_id=am.mk_id
            GROUP BY am.aktivitas_id) amk
            ", "amk.aktivitas_id=a.uniqid", "left");
        if ($aktivitas_id != null) :
            $this->db->where('a.uniqid', $aktivitas_id);
        endif;
        if ($nim != null) :
            $this->db->where('ap.nim', $nim);
        endif;
        if ($periode != null) :
            $this->db->where('a.periode', $periode);
        endif;
        return $this->db->get('aktivitas a');
    }

    public function update_aktivitas($uniqid, $data)
    {
        $this->db->where('uniqid', $uniqid);
        $this->db->update('aktivitas', $data);
    }

    public function update_mbkm($uniqid, $data)
    {
        $this->db->where('aktivitas_id', $uniqid);
        $this->db->update('aktivitas_mbkm', $data);
    }

    public function update_aktivitas_dosen($uniqid, $urutan, $data)
    {
        if ($urutan == 2) :
            $cek = $this->db->query("select * from aktivitas_dosen where aktivitas_id='$uniqid' and urutan='$urutan'")->num_rows();

            if (empty($cek)) :
                $data['uniqid'] = uniqid();
                $data['aktivitas_id'] = $uniqid;
                $this->db->insert('aktivitas_dosen', $data);
            else :
                $this->db->where('aktivitas_id', $uniqid);
                $this->db->where('urutan', $urutan);
                $this->db->update('aktivitas_dosen', $data);
            endif;
        else :
            $this->db->where('aktivitas_id', $uniqid);
            $this->db->where('urutan', $urutan);
            $this->db->update('aktivitas_dosen', $data);
        endif;
    }

    public function delete_aktivitas_dosen($uniqid, $urutan)
    {
        $this->db->where('aktivitas_id', $uniqid);
        $this->db->where('urutan', $urutan);
        $this->db->delete('aktivitas_dosen');
    }

    // INPUT MK SEKALIGUS
    // public function get_selected_mata_kuliah()
    // {
    //     $this->db->select('aktivitas_mk.mk_id, matakuliah.kode_mk, matakuliah.nama_mk, matakuliah.total_sks');
    //     $this->db->from('aktivitas_mk');
    //     $this->db->join('matakuliah', 'aktivitas_mk.mk_id = matakuliah.mk_id');
    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    public function get_selected_mata_kuliah($aktivitas_id)
    {
        $this->db->select('matakuliah.*, (matakuliah.sks_tatapmuka + matakuliah.sks_praktek + matakuliah.sks_praktek_lapangan + matakuliah.sks_simulasi) total_sks, jenis_mk.nama nama_jenis_mk, kurikulum.kode_prodi, kurikulum.mulai_berlaku, mk.nama_mk nama_mk_bersyarat, am.asal_kode_mk, am.asal_nama_mk, am.asal_sks, am.asal_nilai_huruf, am.id hapus_id');
        $this->db->join('jenis_mk', 'jenis_mk.id = matakuliah.jenis_mk');
        $this->db->join('kurikulum', 'kurikulum.kurikulum_id = matakuliah.kurikulum_id');
        $this->db->join('matakuliah mk', 'mk.mk_id = matakuliah.mk_bersyarat', 'left');
        $this->db->join('aktivitas_mk am', 'am.mk_id = matakuliah.mk_id', 'inner');
        $this->db->where('am.aktivitas_id', $aktivitas_id);
        return $this->db->get('matakuliah')->result_array();
    }

    // public function update_selected_mata_kuliah($selected_mk_ids, $aktivitas_id)
    // {
    //     // Hapus semua mata kuliah yang dipilih sebelumnya
    //     $this->db->where('aktivitas_id', $aktivitas_id);
    //     $this->db->delete('aktivitas_mk');

    //     // Simpan mata kuliah yang baru dipilih
    //     if (!empty($selected_mk_ids)) {
    //         $data = array();
    //         foreach ($selected_mk_ids as $mk_id) {
    //             $data[] = array(
    //                 'mk_id' => $mk_id,
    //                 'aktivitas_id' => $aktivitas_id // Contoh: user_id yang sedang login
    //             );
    //         }
    //         $this->db->insert_batch('aktivitas_mk', $data);
    //     }
    // }

    public function update_selected_mata_kuliah($selected_mk_ids, $aktivitas_id)
    {
        // Dapatkan data mata kuliah yang sudah dipilih sebelumnya
        $current_mk_ids = $this->get_selected_mk_ids($aktivitas_id);

        // Mata kuliah yang harus dihapus
        $mk_ids_to_delete = array_diff($current_mk_ids, $selected_mk_ids);
        if (!empty($mk_ids_to_delete)) {
            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->where_in('mk_id', $mk_ids_to_delete);
            $this->db->delete('aktivitas_mk');

            $this->db->where('aktivitas_id', $aktivitas_id);
            $this->db->where_in('diakui_mk_id', $mk_ids_to_delete);
            $this->db->delete('nilai_transfer');
        }

        // Mata kuliah yang harus ditambahkan
        $mk_ids_to_add = array_diff($selected_mk_ids, $current_mk_ids);
        if (!empty($mk_ids_to_add)) {
            $data = array();
            foreach ($mk_ids_to_add as $mk_id) {
                $data[] = array(
                    'mk_id' => $mk_id,
                    'aktivitas_id' => $aktivitas_id
                );
            }
            $this->db->insert_batch('aktivitas_mk', $data);
        }
    }

    private function get_selected_mk_ids($aktivitas_id)
    {
        $this->db->select('mk_id');
        $this->db->where('aktivitas_id', $aktivitas_id);
        $result = $this->db->get('aktivitas_mk')->result_array();

        // Kembalikan array id mata kuliah
        return array_column($result, 'mk_id');
    }


    // public function save_selected_mk($mk_id, $aktivitas_id)
    // {
    //     // Simpan data mata kuliah yang dipilih ke tabel yang sesuai, misalnya `selected_mata_kuliah`
    //     $data = array(
    //         'mk_id' => $mk_id,
    //         'aktivitas_id' => $aktivitas_id // Contoh: user_id yang sedang login
    //     );
    //     $this->db->insert('aktivitas_mk', $data);
    // }

    public function delete_selected_mk($uniqid)
    {
        $this->db->where('aktivitas_id', $uniqid);
        $this->db->delete('aktivitas_mk');
    }
    // 

    public function getByMahasiswaTemp($periode = null, $nim = null)
    {
        $this->db->select('a.uniqid aktivitas_id, a.periode, a.jenis, a.judul, a.kode_prodi, a.start, a.end, am.mitra, am.deskripsi, am.prodi, am.kompetensi, am.kapasitas, ad1.nidn dpl1, ad2.nidn dpl2, ja.nama jenis_aktivitas, p.nama_prodi, m.nama nama_mitra, m.alamat alamat_mitra, d.nama nama_dpl1, d2.nama nama_dpl2, IFNULL(amk.total_sks, 0) total_sks, apt.status status_apt');
        $this->db->join('aktivitas_mbkm am', 'am.aktivitas_id=a.uniqid', 'inner');
        $this->db->join('mitra m', 'm.uniqid=am.mitra', 'inner');
        $this->db->join('jenis_aktivitas ja', 'ja.id=a.jenis', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi=a.kode_prodi', 'inner');
        $this->db->join('aktivitas_dosen ad1', 'ad1.aktivitas_id=a.uniqid and ad1.urutan="1"', 'inner');
        $this->db->join('dosen d', 'd.nidn=ad1.nidn', 'inner');
        $this->db->join('aktivitas_dosen ad2', 'ad2.aktivitas_id=a.uniqid and ad2.urutan="2"', 'left');
        $this->db->join('dosen d2', 'd2.nidn=ad2.nidn', 'left');
        $this->db->join("(SELECT am.aktivitas_id,
            SUM(mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks
            FROM `aktivitas_mk` am
            INNER JOIN matakuliah mk ON mk.mk_id=am.mk_id) amk
            ", "amk.aktivitas_id=a.uniqid", "left");
        $this->db->join('aktivitas_ptemp apt', 'apt.aktivitas_id=a.uniqid', 'inner');
        $this->db->where('a.periode', $periode);
        $this->db->where('apt.nim', $nim);
        return $this->db->get('aktivitas a');
    }

    public function get_akt_peserta($aktivitas_id)
    {
        $this->db->select('ap.uniqid uniqid, ap.nim, p.nama_prodi, mh.mulai_semester, m.nama nama_mhs, a.periode, ap.account_approved, ap.status, a.uniqid aktivitas_id, account.nama nama_akun');
        $this->db->join('mahasiswa_histori mh', 'mh.nim=ap.nim', 'inner');
        $this->db->join('mahasiswa m', 'm.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi=mh.kode_prodi', 'inner');
        $this->db->join('aktivitas a', 'a.uniqid=ap.aktivitas_id', 'inner');
        $this->db->join('account', 'account.account_id=ap.account_approved', 'left');
        $this->db->where('ap.aktivitas_id', $aktivitas_id);
        $this->db->where('ap.status !=', '');
        return $this->db->get('aktivitas_peserta ap');
    }

    public function get_nilai_peserta($aktivitas_id, $cek = null)
    {
        $this->db->select('ap.uniqid uniqid, ap.nim, p.nama_prodi, mh.mulai_semester, m.nama nama_mhs, a.periode, ap.status, a.uniqid aktivitas_id, ifnull(a1.nama, account.nama) nama_akun, apn.nilai');
        $this->db->join('mahasiswa_histori mh', 'mh.nim=ap.nim', 'inner');
        $this->db->join('mahasiswa m', 'm.mahasiswa_id=mh.mahasiswa_id', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi=mh.kode_prodi', 'inner');
        $this->db->join('aktivitas a', 'a.uniqid=ap.aktivitas_id', 'inner');
        $this->db->join('aktivitas_pnilai apn', 'apn.aktivitas_peserta=ap.uniqid', 'left');
        $this->db->join('account', 'account.account_id=apn.diisi_oleh', 'left');
        $this->db->join('account a1', 'a1.account_id=apn.diubah_oleh', 'left');
        $this->db->where('ap.aktivitas_id', $aktivitas_id);
        $this->db->where('ap.status', 'setuju');
        if ($cek != null) :
            $this->db->where('NOT EXISTS (
            SELECT * FROM aktivitas_pnilai apn1
            INNER JOIN aktivitas_peserta ap1 ON ap1.uniqid=apn1.aktivitas_peserta
            WHERE apn1.id=apn.id
        )');
        endif;
        return $this->db->get('aktivitas_peserta ap');
    }
}
