<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Nilai extends CI_Model
{
    public function getjadwal($nidn, $semester = null, $kode_prodi = null)
    {
        $this->db->select('IFNULL(a.periode, krs.semester) semester, IFNULL(g.keterangan, h.keterangan) keterangan, krs.nim, a.hari, a.start, a.end, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks, IFNULL(i.nama_prodi, j.nama_prodi) nama_prodi, a.jadwal_id jadwal_id, IFNULL(b.mk_id, e.mk_id) mk_id, IFNULL(i.kode_prodi, j.kode_prodi) kode_prodi');
        // $this->db->select('krs.nim, IFNULL(a.periode, krs.semester) semester, IFNULL(g.keterangan, h.keterangan) keterangan, krs.nim, a.hari, a.start, a.end, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks, IFNULL(i.nama_prodi, j.nama_prodi) nama_prodi, krs.jadwal_id jadwal_id, IFNULL(b.mk_id, e.mk_id) mk_id, IFNULL(i.kode_prodi, j.kode_prodi) kode_prodi, k.terisi jumlah_mahasiswa');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'right');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('periode g', 'g.semester = a.periode', 'left');
        $this->db->join('periode h', 'h.semester = krs.semester', 'left');
        $this->db->join('prodi i', 'i.kode_prodi = a.kode_prodi', 'left');
        $this->db->join('prodi j', 'j.kode_prodi = krs.kode_prodi', 'left');

        // $this->db->join('
        // (SELECT krs.jadwal_id, COUNT(*) terisi FROM `krs`
        // LEFT JOIN jadwal ON jadwal.jadwal_id = krs.jadwal_id
        // LEFT JOIN krs_status on krs_status.nim = krs.nim and krs_status.periode = jadwal.periode
        // WHERE krs_status.status = 4
        // GROUP BY krs.jadwal_id) k
        // ', 'k.jadwal_id = a.jadwal_id', 'left');

        if ($semester != null and $semester != 'all') :
            $this->db->where('IFNULL(a.periode, krs.semester) = ', $semester);
        endif;
        if ($kode_prodi != null and $kode_prodi != 'all') :
            $this->db->where('IFNULL(a.kode_prodi, krs.kode_prodi) = ', $kode_prodi);
        endif;
        $this->db->where('IFNULL(c.nidn, f.nidn) = ', $nidn);
        $this->db->group_by('IFNULL(a.mk_id, krs.mk_id)');
        // $this->db->group_by('IFNULL(a.nama_kelas, krs.nama_kelas)');
        $this->db->group_by('IFNULL(a.kode_prodi, krs.kode_prodi)');
        $this->db->group_by('IFNULL(a.periode, krs.semester)');
        $this->db->group_by('a.jadwal_id');
        return $this->db->get('krs')->result_array();
    }

    public function get_count_jadwal($semester = null, $kode_prodi = null)
    {
        $x = '';
        if ($kode_prodi != null and $kode_prodi != 'all') :
            $x = "AND j.kode_prodi = $kode_prodi";
        endif;

        $query = $this->db->query("SELECT a.*, b.sangat_kurang, b.kurang, b.baik, b.sangat_baik, 
        ROUND(((b.sangat_kurang / b.total_jawab) * 100), 2) sk_persen,
        ROUND(((b.kurang / b.total_jawab) * 100), 2) k_persen,
        ROUND(((b.baik / b.total_jawab) * 100), 2) b_persen,
        ROUND(((b.sangat_baik / b.total_jawab) * 100), 2) sb_persen
        FROM (
            SELECT d.nidn, d.nama nama_dosen, COUNT(j.jadwal_id) total_kelas, p.nama_prodi, j.periode FROM `jadwal` j
            INNER JOIN dosen d ON d.nidn=j.nidn
            INNER JOIN prodi p ON p.kode_prodi = j.kode_prodi
            WHERE j.periode='$semester' $x
            GROUP BY d.nidn
        ) a 
        INNER JOIN (
            SELECT a.nidn, a.nama,
            COUNT(IF(a.jawaban = 1, 1, NULL)) AS sangat_kurang,
            COUNT(IF(a.jawaban = 2, 1, NULL)) AS kurang,
            COUNT(IF(a.jawaban = 3, 1, NULL)) AS baik,
            COUNT(IF(a.jawaban = 4, 1, NULL)) AS sangat_baik,
            COUNT(a.jawaban) total_jawab
            FROM (
                SELECT e.periode, ej.nim, ej.jadwal_id, mk.nama_mk, p.nama_prodi, j.nidn, d.nama, et.kategori, et.pertanyaan, ej.jawaban FROM `edom_jawab` ej
                INNER JOIN edom_tanya et ON et.uniqid=ej.edom_tanya_id
                INNER JOIN edom e ON e.uniqid=et.edom_id
                INNER JOIN jadwal j ON j.jadwal_id = ej.jadwal_id
                INNER JOIN dosen d ON d.nidn = j.nidn
                INNER JOIN matakuliah mk ON mk.mk_id = j.mk_id
                INNER JOIN prodi p ON p.kode_prodi=j.kode_prodi 
                WHERE e.periode = '$semester' $x
            ) a
            GROUP BY a.nidn
        ) b ON b.nidn=a.nidn");
        return $query->result_array();
        // $this->db->select('d.nidn, d.nama nama_dosen, p.nama_prodi, COUNT(j.jadwal_id) total_kelas, j.kode_prodi, j.periode');
        // $this->db->join('dosen d', 'd.nidn = j.nidn', 'inner');
        // $this->db->join('prodi p', 'p.kode_prodi = j.kode_prodi', 'inner');
        // $this->db->where('j.periode', $semester);
        // if ($kode_prodi != null and $kode_prodi != 'all') :
        //     $this->db->where('j.kode_prodi', $kode_prodi);
        // endif;
        // $this->db->group_by('j.nidn');
        // return $this->db->get('jadwal j')->result_array();
    }

    public function getsemester($nidn)
    {
        $this->db->select('IFNULL(a.periode, krs.semester) mulai_semester');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        // $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        // $this->db->join('mahasiswa d', 'd.nim = krs.nim', 'left');
        // $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        // $this->db->join('periode g', 'g.semester = a.periode', 'left');
        // $this->db->join('periode h', 'h.semester = krs.semester', 'left');
        $this->db->where('IFNULL(c.nidn, f.nidn) = ', $nidn);
        $this->db->group_by('IFNULL(a.periode, krs.semester)');
        $this->db->order_by('IFNULL(a.periode,krs.semester)', 'desc', false);
        return $this->db->get('krs')->result_array();
    }

    public function getnilai($jadwal_id, $mk_id, $nama_kelas, $kode_prodi, $semester, $nidn)
    {
        $this->db->select('krs.nim, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL(i.nama_prodi, j.nama_prodi) nama_prodi, krs.jadwal_id, IFNULL(b.mk_id, e.mk_id) mk_id, IFNULL(i.kode_prodi, j.kode_prodi) kode_prodi, d.nama nama_mhs, krs.krs_id, krs.nilai_angka, k.nilai_huruf, k.nilai_indeks, IFNULL(a.periode, krs.semester) semester, l.status krs_status');

        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('periode g', 'g.semester = a.periode', 'left');
        $this->db->join('periode h', 'h.semester = krs.semester', 'left');
        $this->db->join('prodi i', 'i.kode_prodi = a.kode_prodi', 'left');
        $this->db->join('prodi j', 'j.kode_prodi = krs.kode_prodi', 'left');
        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala k', 'krs.nilai_angka >= k.bobot_minimum and krs.nilai_angka <= k.bobot_maksimum AND k.semester = g.semester_skala', 'left');
        $this->db->join('krs_status l', 'l.nim = krs.nim and l.periode = a.periode', 'left');

        $this->db->where('IFNULL(a.periode, krs.semester) = ', $semester);
        $this->db->where('IFNULL(a.kode_prodi, krs.kode_prodi) = ', $kode_prodi);
        $this->db->where('IFNULL(c.nidn, f.nidn) = ', $nidn);
        $this->db->where('krs.jadwal_id = ', $jadwal_id);
        $this->db->where('IFNULL(b.mk_id, e.mk_id) = ', $mk_id);
        $this->db->where('IFNULL(a.nama_kelas, krs.nama_kelas) = ', $nama_kelas);
        $where = "CASE 
        WHEN krs.jadwal_id != 0 THEN l.status = 4
        WHEN krs.jadwal_id = 0 THEN l.status IS null
        END";
        $this->db->where($where, false, false);

        $this->db->order_by('d.nama', 'asc');
        return $this->db->get('krs')->result_array();
    }

    public function getall($nim, $mk_id = null)
    {
        $a = '';
        $order = "ORDER BY IFNULL(a.periode, krs.semester) asc, IFNULL(b.kode_mk, e.kode_mk) asc";
        if ($mk_id != null) {
            $a = "AND IFNULL(krs.mk_id, a.mk_id) = '$mk_id'";
            $order = "ORDER BY sn.nilai_huruf asc LIMIT 1";
        }
        $query = $this->db->query("
            SELECT `krs`.`krs_id`, IFNULL(a.periode, krs.semester) semester, `krs`.`nim`, `a`.`hari`, `a`.`start`, `a`.`end`, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks, `krs`.`nilai_angka`, `ruang`.`nama_ruang`, `krs`.`jadwal_id`, sn.nilai_huruf, sn.nilai_indeks, sn.semester semester_nilai
            FROM `krs` 
            LEFT JOIN `jadwal` `a` ON `a`.`jadwal_id` = `krs`.`jadwal_id` 
            LEFT JOIN `matakuliah` `b` ON `b`.`mk_id` = `a`.`mk_id` 
            LEFT JOIN `dosen` `c` ON `c`.`nidn` = `a`.`nidn` 
            LEFT JOIN `mahasiswa_histori` `mh` ON `mh`.`nim` = `krs`.`nim` 
            LEFT JOIN `mahasiswa` `d` ON `d`.`mahasiswa_id` = `mh`.`mahasiswa_id` 
            LEFT JOIN `matakuliah` `e` ON `e`.`mk_id` = `krs`.`mk_id` 
            LEFT JOIN `dosen` `f` ON `f`.`nidn` = `krs`.`nidn` 
            LEFT JOIN `ruang` ON `ruang`.`ruang_id` = `a`.`ruang_id`
            LEFT JOIN krs_status ks ON ks.nim = krs.nim AND ks.periode = IFNULL(a.periode, krs.semester)
            JOIN (
                SELECT sn.*, (
                        SELECT MAX(p.semester) FROM periode p 
                        WHERE p.semester > sn.semester AND NOT EXISTS (
                                SELECT 1 FROM skala sn2
                                WHERE sn2.semester > sn.semester AND sn2.semester <= p.semester
                            )
                    ) AS periode_akhir
                FROM skala sn
                ORDER BY sn.semester DESC, sn.bobot_maksimum DESC
            ) sn ON krs.nilai_angka BETWEEN sn.bobot_minimum AND sn.bobot_maksimum AND IFNULL(a.periode, krs.semester) BETWEEN sn.semester AND sn.periode_akhir
            WHERE `krs`.`nim` = '$nim' AND ks.status = '4'
            $a
            $order
        ");
        return $query;
    }

    public function get_nilaiTransfer($nim, $semester)
    {
        $this->db->select('nt.*, COALESCE(NULLIF(a.periode, ""), mh.mulai_semester) periode, mk.kode_mk, mk.nama_mk nama_mk, (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) sks, k.nilai_indeks, k.nilai_huruf, IFNULL(a.judul," - ") judul_mbkm');
        $this->db->join('matakuliah mk', 'mk.mk_id = nt.diakui_mk_id', 'left');
        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala k', 'k.semester = g.semester_skala AND (nt.diakui_nilai_angka >= k.bobot_minimum and nt.diakui_nilai_angka  <= k.bobot_maksimum)', 'left');
        $this->db->join('aktivitas a', 'a.uniqid=nt.aktivitas_id', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim=nt.nim', 'left');
        $this->db->where('nt.nim', $nim);

        return $this->db->get('nilai_transfer nt');
    }
}
