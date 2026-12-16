<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Data extends CI_Model
{
    public function mahasiswa($kode_prodi, $mulai_semester)
    {
        $this->db->select('m.*, mh.*, a.nm_wil');
        $this->db->join('mahasiswa_histori mh', 'mh.mahasiswa_id=m.mahasiswa_id', 'INNER');
        $this->db->join('data_wilayah a', 'a.id_wil = m.kecamatan', 'left');
        $this->db->where('mh.kode_prodi', $kode_prodi);
        $this->db->where('mh.mulai_semester', $mulai_semester);
        return $this->db->get('mahasiswa m')->result_array();
    }

    public function kelas($kode_prodi, $semester)
    {
        $this->db->select('IFNULL(a.periode, krs.semester) semester, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(a.kode_prodi, krs.kode_prodi) kode_prodi');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori d', 'd.nim = krs.nim', 'left');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');

        $this->db->where('IFNULL(a.kode_prodi, krs.kode_prodi) = ', $kode_prodi);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $semester);

        $this->db->group_by('IFNULL(b.kode_mk, e.kode_mk)');
        $this->db->group_by('BINARY IFNULL(a.nama_kelas, krs.nama_kelas)');

        $this->db->order_by('IFNULL(b.kode_mk, e.kode_mk) asc');
        return $this->db->get('krs')->result_array();
    }

    public function dosen($kode_prodi, $semester)
    {
        $this->db->select('IFNULL(a.periode, krs.semester) semester, IFNULL(c.nidn, f.nidn) nidn, IFNULL(c.nama, f.nama) nama_dosen, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, IFNULL(a.kode_prodi, krs.kode_prodi) kode_prodi, IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)) total_sks');
        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');

        $this->db->where('IFNULL(a.kode_prodi, krs.kode_prodi) = ', $kode_prodi);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $semester);
        $this->db->group_by('IFNULL(c.nidn, f.nidn)');
        $this->db->group_by('IFNULL(b.kode_mk, e.kode_mk)');
        $this->db->group_by('IFNULL(a.nama_kelas, krs.nama_kelas)');

        $this->db->order_by('IFNULL(c.nama, f.nama) asc');
        return $this->db->get('krs')->result_array();
    }

    public function nilai($kode_prodi, $semester)
    {
        $this->db->select('krs.nim, d.nama nama_mhs, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(b.nama_mk, e.nama_mk) nama_mk, IFNULL(a.periode, krs.semester) semester, IFNULL(a.nama_kelas, krs.nama_kelas) nama_kelas, mh.kode_prodi kode_prodi, IFNULL(a.kode_prodi, krs.kode_prodi) kode_prodi_kelas, krs.nilai_angka, h.nilai_huruf, h.nilai_indeks');

        $this->db->join('jadwal a', 'a.jadwal_id = krs.jadwal_id', 'left');
        $this->db->join('matakuliah b', 'b.mk_id = a.mk_id', 'left');
        $this->db->join('dosen c', 'c.nidn = a.nidn', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = krs.nim', 'left');
        $this->db->join('mahasiswa d', 'd.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('matakuliah e', 'e.mk_id = krs.mk_id', 'left');
        $this->db->join('dosen f', 'f.nidn = krs.nidn', 'left');
        $this->db->join('(SELECT semester semester_skala FROM `skala` WHERE semester <= ' . $semester . ' GROUP BY semester ORDER BY semester DESC LIMIT 1) g', '1=1');
        $this->db->join('skala h', 'krs.nilai_angka >= h.bobot_minimum and krs.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala', 'left');
        $this->db->join('krs_status l', 'l.nim = krs.nim and l.periode = a.periode', 'left');

        // $this->db->where('IFNULL(a.kode_prodi, krs.kode_prodi) = ', $kode_prodi);
        $this->db->where('mh.kode_prodi', $kode_prodi);
        $this->db->where('IFNULL(a.periode, krs.semester) =', $semester);
        $where = "CASE 
        WHEN krs.jadwal_id != 0 THEN l.status = 4
        WHEN krs.jadwal_id = 0 THEN l.status IS null
        END";
        $this->db->where($where, false, false);

        $this->db->order_by('krs.nim asc');
        return $this->db->get('krs')->result_array();
    }

    public function ipk($nim, $semester)
    {
        // JANGAN DIHAPUS DULU
        //         SELECT nt.id krs_id, nt.nim, m.nama, mk.kode_mk, (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks, nt.diakui_nilai_angka,
        // h.semester semester_skala, h.nilai_huruf, h.nilai_indeks,
        // ROUND(h.nilai_indeks * (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) ,2) total_mutu, 
        // COALESCE(NULLIF(nt.periode, ''), a.periode) as periode
        // from nilai_transfer nt
        // LEFT JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
        // INNER JOIN matakuliah mk ON mk.mk_id=nt.diakui_mk_id
        // INNER JOIN mahasiswa_histori mh ON mh.nim=nt.nim
        // INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
        // INNER JOIN (
        //     SELECT s.* FROM skala s
        //     INNER JOIN (
        //         SELECT semester semester_skala FROM skala
        //         WHERE semester <= 20232 GROUP BY semester ORDER BY semester DESC LIMIT 1
        //     ) ss ON ss.semester_skala=s.semester
        // ) h ON nt.diakui_nilai_angka >= h.bobot_minimum and nt.diakui_nilai_angka <= h.bobot_maksimum
        // WHERE COALESCE(NULLIF(nt.periode, ''), a.periode) = '20232';

        // SELECT krs.krs_id, 
        // krs.nim, d.nama, 
        // IFNULL(b.kode_mk, e.kode_mk) kode_mk,
        // (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) 
        //  + IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, 
        // g.nilai_angka, 
        // h.semester semester_skala,
        // h.nilai_huruf, 
        // h.nilai_indeks, 
        // ROUND((h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), 
        //                                 (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu,
        // IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode
        // FROM krs
        // LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
        // LEFT JOIN matakuliah b on b.mk_id = a.mk_id
        // LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
        // INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
        // LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
        // LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
        // JOIN (
        //     SELECT  krs.krs_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk, MAX(g.semester) semester_skala,
        //     i.nilai_angka, 
        //     IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode
        //     FROM krs
        //     left join jadwal a on a.jadwal_id = krs.jadwal_id
        //     left join matakuliah b on b.mk_id = a.mk_id
        //     left join matakuliah e on e.mk_id = krs.mk_id
        //     LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
        //     INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
        //     JOIN
        //         (	
        // SELECT a.krs_id, a.nim, a.kode_mk, MAX(a.nilai_angka)  nilai_angka
        // FROM (
        //     SELECT krs.krs_id, krs.nim, IFNULL(b.kode_mk, e.kode_mk) kode_mk,
        //     krs.nilai_angka 
        //     FROM `krs` 
        //     left join jadwal a on a.jadwal_id = krs.jadwal_id
        //     left join matakuliah b on b.mk_id = a.mk_id
        //     LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
        //     INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
        //     left join matakuliah e on e.mk_id = krs.mk_id
        //     LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
        //     WHERE mh.nim = "23622022469" AND
        //     IFNULL(a.periode, krs.semester) <= "20232" AND ((krs.jadwal_id != 0 AND l.status = 4) OR (krs.jadwal_id = 0 AND l.status IS NULL))

        //     UNION

        //     SELECT nt.id krs_id, nt.nim, mk.kode_mk, nt.diakui_nilai_angka nilai_angka
        //     from nilai_transfer nt
        //     LEFT JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
        //     INNER JOIN matakuliah mk ON mk.mk_id=nt.diakui_mk_id
        //     WHERE  nt.nim = "23622022469" AND COALESCE(NULLIF(nt.periode, ''), a.periode) <= '20232'
        // ) a
        //             GROUP BY a.kode_mk, a.nim  
        //         ) i on  i.nilai_angka = krs.nilai_angka AND i.kode_mk = IFNULL(b.kode_mk, e.kode_mk) and i.nim = krs.nim
        //     JOIN skala g on g.semester <= IFNULL( a.periode, krs.semester)
        //     LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
        //     WHERE mh.nim = "23622022469" AND IFNULL(a.periode, krs.semester) <= "20232" AND
        //     ((krs.jadwal_id != 0 AND l.status = 4) OR (krs.jadwal_id = 0 AND l.status IS NULL))
        //     GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim
        //     ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
        // ) g ON g.krs_id = krs.krs_id
        // LEFT JOIN skala h ON g.nilai_angka >= h.bobot_minimum and g.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala
        // WHERE mh.nim = "23622022469" AND IFNULL(a.periode, krs.semester) <= "20232"
        // AND ((krs.jadwal_id != 0 AND l.status = 4) OR (krs.jadwal_id = 0 AND l.status IS NULL)) 
        // GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim;

        $query = $this->db->query(
            // 'SELECT 
            //     a.nim, 
            //     a.nama nama_mhs, 
            //     IFNULL(f.status_akm, "N") status_akm, 
            //     SUM(a.total_mutu) total_mutu,
            //     IFNULL(g.jumlah_bayar, "0") jumlah_bayar,
            //     SUM(a.total_sks) total_sks, ROUND(SUM(a.total_mutu) / SUM(a.total_sks), 2) ipk, 
            //     SUM(CASE WHEN a.periode = "' . $semester . '" THEN a.total_sks ELSE 0 END) AS sks_semester,
            //     IFNULL( ROUND(
            //     SUM(CASE WHEN a.periode = "' . $semester . '" THEN a.total_mutu ELSE 0 END) / SUM(CASE WHEN a.periode = "' . $semester . '" THEN a.total_sks ELSE 0 END) ,2) ,0) AS ips_sks
            // FROM
            // (
            //     SELECT krs.krs_id, 
            //         krs.nim, d.nama, 
            //         IFNULL(b.kode_mk, e.kode_mk) kode_mk,
            //         (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, 
            //         g.nilai_angka, 
            //         h.semester semester_skala,
            //         h.nilai_huruf, 
            //         h.nilai_indeks, 
            //         ROUND((h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu,
            //         IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode
            //     FROM krs
            //     LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
            //     LEFT JOIN matakuliah b on b.mk_id = a.mk_id
            //     LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
            //     INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
            //     LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
            //     LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
            //     JOIN (
            //         SELECT  krs.krs_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk, MAX(g.semester) semester_skala,
            //         i.nilai_angka, 
            //         IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode
            //         FROM krs
            //         left join jadwal a on a.jadwal_id = krs.jadwal_id
            //         left join matakuliah b on b.mk_id = a.mk_id
            //         left join matakuliah e on e.mk_id = krs.mk_id
            //         LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
            //         INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
            //         JOIN
            //             (SELECT krs.krs_id, krs.nim, krs.jadwal_id, krs.mk_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk,
            //                 MAX(krs.nilai_angka) nilai_angka 
            //                 FROM `krs` 
            //                 left join jadwal a on a.jadwal_id = krs.jadwal_id
            //                 left join matakuliah b on b.mk_id = a.mk_id
            //                 LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
            //                 INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
            //                 left join matakuliah e on e.mk_id = krs.mk_id
            //                 WHERE mh.nim = "' . $nim . '" AND
            //                 IFNULL(a.periode, krs.semester) <= "' . $semester . '"
            //                 GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim  ) 
            //             i on  i.nilai_angka = krs.nilai_angka AND i.kode_mk = IFNULL(b.kode_mk, e.kode_mk) and i.nim = krs.nim

            //         JOIN skala g on g.semester <= IFNULL( a.periode, krs.semester)
            //         LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
            //         WHERE mh.nim = "' . $nim . '" AND IFNULL(a.periode, krs.semester) <= "' . $semester . '" AND
            //         (CASE 
            //         WHEN krs.jadwal_id != 0 THEN l.status = 4
            //         WHEN krs.jadwal_id = 0 THEN l.status IS null
            //         END)
            //         GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim
            //         ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
            //         ) g ON g.krs_id = krs.krs_id
            //     LEFT JOIN skala h ON g.nilai_angka >= h.bobot_minimum and g.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala
            //     WHERE 
            //     mh.nim = "' . $nim . '" AND IFNULL(a.periode, krs.semester) <= "' . $semester . '"
            //     AND
            //     (CASE 
            //     WHEN krs.jadwal_id != 0 THEN l.status = 4
            //     WHEN krs.jadwal_id = 0 THEN l.status IS null
            //     END)  
            //     GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim  
            //     ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
            //     ) a 
            // left join akm f on f.nim = a.nim AND f.semester = "' . $semester . '"
            // LEFT JOIN (
            //     SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
            //     WHERE biaya_history.semester = "' . $semester . '" AND biaya_history.status_bayar = "paid"
            //     GROUP BY biaya_history.nim
            // ) g on g.nim = a.nim
            // GROUP BY a.nim'
            "SELECT 
            a.nim, 
            a.nama nama_mhs, 
            IFNULL(f.status_akm, 'N') status_akm, 
            SUM(a.total_mutu) total_mutu,
            IFNULL(g.jumlah_bayar, '0') jumlah_bayar,
            SUM(a.total_sks) total_sks, ROUND(SUM(a.total_mutu) / SUM(a.total_sks), 2) ipk, 
            SUM(CASE WHEN a.periode = '$semester' THEN a.total_sks ELSE 0 END) AS sks_semester,
            IFNULL( ROUND(
            SUM(CASE WHEN a.periode = '$semester' THEN a.total_mutu ELSE 0 END) / SUM(CASE WHEN a.periode = '$semester' THEN a.total_sks ELSE 0 END) ,2) ,0) AS ips_sks
            FROM
            (
                SELECT a.nim, m.nama, a.krs_id, a.mk_id, a.kode_mk, a.nilai_angka, a.periode, a.sumber, a.semester_skala,
                (mk.sks_tatapmuka+mk.sks_praktek+mk.sks_praktek_lapangan+mk.sks_simulasi) total_sks,
                h.nilai_huruf, 
                h.nilai_indeks,
                ROUND((h.nilai_indeks * ((mk.sks_tatapmuka+mk.sks_praktek+mk.sks_praktek_lapangan+mk.sks_simulasi)
                )) ,2) total_mutu
                FROM (
                    SELECT main.nim, main.krs_id, main.mk_id, main.kode_mk, main.nilai_angka, main.periode, main.sumber, MAX(skala.semester) AS semester_skala
                    FROM (
                        SELECT 
                        krs.krs_id, 
                        krs.nim, 
                        IFNULL(b.mk_id, e.mk_id) AS mk_id,
                        IFNULL(b.kode_mk, e.kode_mk) AS kode_mk,
                        krs.nilai_angka,
                        COALESCE(NULLIF(krs.semester, ''), a.periode) AS periode,
                        'krs' AS sumber
                        FROM krs 
                        LEFT JOIN jadwal a ON a.jadwal_id = krs.jadwal_id
                        LEFT JOIN matakuliah b ON b.mk_id = a.mk_id
                        LEFT JOIN mahasiswa_histori mh ON mh.nim = krs.nim
                        INNER JOIN mahasiswa d ON d.mahasiswa_id = mh.mahasiswa_id
                        LEFT JOIN matakuliah e ON e.mk_id = krs.mk_id
                        LEFT JOIN krs_status l ON l.nim = krs.nim AND l.periode = a.periode
                        WHERE mh.nim = '$nim' 
                        AND COALESCE(NULLIF(a.periode, ''), krs.semester) <= '$semester'
                        AND (
                            (krs.jadwal_id != 0 AND l.status = 4) 
                            OR (krs.jadwal_id = 0 AND l.status IS NULL)
                        )

                        UNION ALL

                        SELECT nt.id AS krs_id, nt.nim, nt.diakui_mk_id mk_id, mk.kode_mk, nt.diakui_nilai_angka AS nilai_angka,  COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) AS periode,
                        'nilai_transfer' AS sumber
                        FROM nilai_transfer nt
                        LEFT JOIN aktivitas a ON a.uniqid = nt.aktivitas_id
                        INNER JOIN matakuliah mk ON mk.mk_id = nt.diakui_mk_id
                        INNER JOIN mahasiswa_histori mh ON mh.nim = nt.nim
                        WHERE nt.nim = '$nim' 
                        AND  COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) <= '$semester'
                    ) AS main
                    INNER JOIN (
                        SELECT mk_id, kode_mk, nim, MAX(nilai_angka) AS nilai_angka
                        FROM (
                            SELECT krs.nim, IFNULL(b.mk_id, e.mk_id) AS mk_id, IFNULL(b.kode_mk, e.kode_mk) AS kode_mk, krs.nilai_angka
                            FROM krs 
                            LEFT JOIN jadwal a ON a.jadwal_id = krs.jadwal_id
                            LEFT JOIN matakuliah b ON b.mk_id = a.mk_id
                            LEFT JOIN mahasiswa_histori mh ON mh.nim = krs.nim
                            INNER JOIN mahasiswa d ON d.mahasiswa_id = mh.mahasiswa_id
                            LEFT JOIN matakuliah e ON e.mk_id = krs.mk_id
                            LEFT JOIN krs_status l ON l.nim = krs.nim AND l.periode = a.periode
                            WHERE mh.nim = '$nim' 
                            AND COALESCE(NULLIF(a.periode, ''), krs.semester) <= '$semester'
                            AND (
                                (krs.jadwal_id != 0 AND l.status = 4) 
                                OR (krs.jadwal_id = 0 AND l.status IS NULL)
                            )

                            UNION ALL

                            SELECT 
                                nt.nim, 
                                nt.diakui_mk_id mk_id,
                                mk.kode_mk, 
                                nt.diakui_nilai_angka AS nilai_angka
                            FROM nilai_transfer nt
                            LEFT JOIN aktivitas a ON a.uniqid = nt.aktivitas_id
                            INNER JOIN matakuliah mk ON mk.mk_id = nt.diakui_mk_id
                            INNER JOIN mahasiswa_histori mh ON mh.nim = nt.nim
                            WHERE nt.nim = '$nim' 
                            AND  COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) <= '$semester'
                        ) AS combined
                        GROUP BY kode_mk, nim
                    ) AS max_nilai ON  main.mk_id = max_nilai.mk_id AND main.kode_mk = max_nilai.kode_mk AND main.nim = max_nilai.nim AND main.nilai_angka = max_nilai.nilai_angka
                    LEFT JOIN skala skala ON skala.semester <= main.periode
                    GROUP BY main.kode_mk, main.nim
                    ORDER BY main.periode DESC, main.kode_mk ASC
                ) a
                INNER JOIN matakuliah mk ON mk.mk_id=a.mk_id
                INNER JOIN mahasiswa_histori mh ON mh.nim=a.nim
                INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
                LEFT JOIN skala h ON a.nilai_angka >= h.bobot_minimum and a.nilai_angka <= h.bobot_maksimum AND h.semester = a.semester_skala
            ) a 
            left join akm f on f.nim = a.nim AND f.semester = '$semester'
            LEFT JOIN (
                SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
                WHERE biaya_history.semester = '$semester' AND biaya_history.status_bayar = 'paid'
                GROUP BY biaya_history.nim
            ) g on g.nim = a.nim
            GROUP BY a.nim"
        )->row_array();
        return $query;
    }

    public function ips($nim, $semester)
    {
        $query = $this->db->query("
            SELECT 
            a.nim, 
            a.nama nama_mhs, 
            SUM(a.total_mutu) total_mutu,
            SUM(a.total_sks) total_sks, ROUND(SUM(a.total_mutu) / SUM(a.total_sks), 2) ipk, 
            SUM(CASE WHEN a.periode = '$semester' THEN a.total_sks ELSE 0 END) AS sks_semester,
            IFNULL( ROUND(
            SUM(CASE WHEN a.periode = '$semester' THEN a.total_mutu ELSE 0 END) / SUM(CASE WHEN a.periode = '$semester' THEN a.total_sks ELSE 0 END) ,2) ,0) AS ips
            FROM
            (
                SELECT a.nim, a.nama, a.kode_mk, a.total_sks, a.total_mutu, a.periode 
                FROM (
                    SELECT 
                    krs.nim, d.nama, 
                    IFNULL(b.kode_mk, e.kode_mk) kode_mk,
                    (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + 
                    IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) + 	IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, 
                    ROUND((h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), 
                                                    (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu,
                    IF(krs.semester IS NULL or krs.semester = '', a.periode, krs.semester) periode
                    FROM krs
                    LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
                    LEFT JOIN matakuliah b on b.mk_id = a.mk_id
                    LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                    INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
                    LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
                    LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
                    JOIN (
                        SELECT  krs.krs_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk, MAX(g.semester) semester_skala,
                        i.nilai_angka, 
                        IF(krs.semester IS NULL or krs.semester = '', a.periode, krs.semester) periode
                        FROM krs
                        left join jadwal a on a.jadwal_id = krs.jadwal_id
                        left join matakuliah b on b.mk_id = a.mk_id
                        left join matakuliah e on e.mk_id = krs.mk_id
                        LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                        INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
                        JOIN
                            (SELECT krs.krs_id, krs.nim, krs.jadwal_id, krs.mk_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk,
                                MAX(krs.nilai_angka) nilai_angka 
                                FROM `krs` 
                                left join jadwal a on a.jadwal_id = krs.jadwal_id
                                left join matakuliah b on b.mk_id = a.mk_id
                                LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                                INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
                                left join matakuliah e on e.mk_id = krs.mk_id
                                WHERE mh.nim = '$nim' AND
                                IFNULL(a.periode, krs.semester) = '$semester'
                                GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim  ) 
                            i on  i.nilai_angka = krs.nilai_angka AND i.kode_mk = IFNULL(b.kode_mk, e.kode_mk) and i.nim = krs.nim

                        JOIN skala g on g.semester <= IFNULL( a.periode, krs.semester)
                        LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
                        WHERE mh.nim = '$nim' AND IFNULL(a.periode, krs.semester) = '$semester' AND
                        ((krs.jadwal_id != 0 AND l.status = 4) OR (krs.jadwal_id = 0 AND l.status IS NULL))
                        GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim
                        ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
                    ) g ON g.krs_id = krs.krs_id
                    LEFT JOIN skala h ON g.nilai_angka >= h.bobot_minimum and g.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala
                    WHERE mh.nim = '$nim' AND IFNULL(a.periode, krs.semester) = '$semester' AND
                    ((krs.jadwal_id != 0 AND l.status = 4) OR (krs.jadwal_id = 0 AND l.status IS NULL))
                    GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim  

                    UNION

                    SELECT nt.nim, m.nama, mk.kode_mk, (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks,
                    ROUND(h.nilai_indeks * (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) ,2) total_mutu, 
                    COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) as periode
                    from nilai_transfer nt
                    LEFT JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
                    INNER JOIN matakuliah mk ON mk.mk_id=nt.diakui_mk_id
                    INNER JOIN mahasiswa_histori mh ON mh.nim=nt.nim
                    INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
                    INNER JOIN (
                        SELECT s.* FROM skala s
                        INNER JOIN (
                            SELECT semester semester_skala FROM skala
                            WHERE semester <= $semester GROUP BY semester ORDER BY semester DESC LIMIT 1
                        ) ss ON ss.semester_skala=s.semester
                    ) h ON nt.diakui_nilai_angka >= h.bobot_minimum and nt.diakui_nilai_angka <= h.bobot_maksimum
                    WHERE  COALESCE(NULLIF(a.periode, ''), mh.mulai_semester) = '$semester' AND nt.nim='$nim'
                ) a
            ) a 
            GROUP BY a.nim
        ")->row_array();
        return $query;
    }

    public function akm($kode_prodi, $semester)
    {
        $this->db->select('mh.nim, mahasiswa.nama nama_mhs, IFNULL(akm.status_akm, "N") status_akm, akm.semester, a.jumlah_bayar, mh.kode_prodi');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('akm', 'akm.nim = mh.nim AND akm.semester = "' . $semester . '"', 'left');
        $this->db->join('
        (
            SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
            WHERE biaya_history.semester = "' . $semester . '" AND biaya_history.status_bayar = "paid"
            GROUP BY biaya_history.nim
        ) a
        ', 'a.nim = mh.nim', 'left');

        $this->db->where('mh.kode_prodi', $kode_prodi);
        $this->db->where('mh.mulai_semester <=', $semester);
        $this->db->where('NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim)', false, false);
        return $this->db->get('mahasiswa_histori mh')->result_array();
    }

    public function keluar($kode_prodi = null, $semester = null)
    {
        $user = akses();
        $role = $this->session->userdata('role');
        $this->db->select('keluar.*, a.nama nama_mhs, mh.kode_prodi kode_prodi');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = keluar.nim');
        $this->db->join('mahasiswa a', 'a.mahasiswa_id = mh.mahasiswa_id');
        $this->db->join('prodi p', 'p.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        if ($kode_prodi == null and $role == 'fakultas') :
            $this->db->where('f.kode', $user['fakultas']);
        elseif ($kode_prodi != null) :
            $this->db->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($semester != null) :
            $this->db->where('keluar.semester_keluar', $semester);
        endif;
        $this->db->order_by('keluar.nim asc');
        return $this->db->get('keluar')->result_array();
    }

    public function sks($kode_prodi, $semester)
    {
        $query = $this->db->query(
            'SELECT a.nim, 
            a.nama nama_mhs, a.status_akm, a.jumlah_bayar,
            SUM(a.total_sks) total_sks, 
            SUM(CASE 
                WHEN a.periode = "' . $semester . '" 
                THEN a.total_sks 
                ELSE 0 
            END) AS sks_semester from
            (
                SELECT krs.nim, d.nama, IFNULL(b.kode_mk, e.kode_mk) kode_mk, IFNULL(f.status_akm, "N") status_akm,
                (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, IFNULL(g.jumlah_bayar, "0") jumlah_bayar,
                MAX(IFNULL(a.periode, krs.semester)) periode
                FROM krs
                left join jadwal a on a.jadwal_id = krs.jadwal_id
                left join matakuliah b on b.mk_id = a.mk_id
                LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
                left join matakuliah e on e.mk_id = krs.mk_id
                LEFT JOIN krs_status l ON l.nim = krs.nim and l.periode = a.periode
                left join akm f on f.nim = mh.nim AND f.semester = "' . $semester . '"
                LEFT JOIN (
                        SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
                        WHERE biaya_history.semester = "' . $semester . '" AND biaya_history.status_bayar = "paid"
                        GROUP BY biaya_history.nim
                    ) g on g.nim = krs.nim
                WHERE mh.kode_prodi = "' . $kode_prodi . '" AND IFNULL(a.periode, krs.semester) <= "' . $semester . '" 
                AND
                NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = krs.nim)
                AND
                (CASE 
                WHEN krs.jadwal_id != 0 THEN l.status = 4
                WHEN krs.jadwal_id = 0 THEN l.status IS null
                END)  
                GROUP BY IFNULL(b.kode_mk, e.kode_mk), krs.nim  
                ORDER BY `kode_mk`  DESC
            ) a 
            GROUP BY a.nim'
        )->result_array();
        return $query;
    }

    // public function akm_n($kode_prodi, $semester)
    // {
    //     $query = $this->db->query(
    //         'SELECT 
    //             mh.nim, 
    //             d.nama nama_mhs, IFNULL(a.jenis_pembiayaan, "1") jenis_pembiayaan,
    //             IFNULL(f.status_akm, "N") status_akm, 
    //             ks.status status_krs,
    //             IFNULL(g.jumlah_bayar, "0") jumlah_bayar,
    //             IFNULL(SUM(a.total_sks), "0") total_sks, 
    //             IFNULL(ROUND(SUM(a.total_mutu) / SUM(a.total_sks), 2), "0") ipk, 
    //             IFNULL(SUM(CASE WHEN a.periode_maks = "' . $semester . '" THEN a.total_sks ELSE 0 END), "0") sks_semester,
    //             IFNULL( ROUND(
    //             SUM(CASE WHEN a.periode_maks = "' . $semester . '" THEN a.total_mutu ELSE 0 END) / SUM(CASE WHEN a.periode_maks = "' . $semester . '" THEN a.total_sks ELSE 0 END) ,2) ,0) AS ips
    //         FROM
    //             (
    //                 SELECT krs.krs_id, 
    //                     mh.nim, d.nama, mh.jenis_pembiayaan,
    //                     IFNULL(b.kode_mk, e.kode_mk) kode_mk,
    //                     (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, 
    //                     g.nilai_angka, 
    //                     h.semester semester_skala,
    //                     h.nilai_huruf, 
    //                     h.nilai_indeks, 
    //                     ROUND((h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu,
    //                     IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode,
    //                     g.periode_maks
    //                 FROM krs
    //                 LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
    //                 LEFT JOIN matakuliah b on b.mk_id = a.mk_id
    //                 LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
    //                 INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
    //                 LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
    //                 LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
    //                 JOIN (
    //                     SELECT  krs.krs_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk, MAX(g.semester) semester_skala,
    //                     i.nilai_angka, 
    //                     IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester) periode,
    //                     i.periode_maks
    //                     FROM krs
    //                     left join jadwal a on a.jadwal_id = krs.jadwal_id
    //                     left join matakuliah b on b.mk_id = a.mk_id
    //                     left join matakuliah e on e.mk_id = krs.mk_id
    //                     LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
    //                     INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
    //                     JOIN
    //                         (SELECT krs.krs_id, mh.nim, krs.jadwal_id, krs.mk_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk,
    //                             MAX(krs.nilai_angka) nilai_angka , MAX(IF(krs.semester IS NULL or krs.semester = "", a.periode, krs.semester)) periode_maks
    //                             FROM `krs` 
    //                             left join jadwal a on a.jadwal_id = krs.jadwal_id
    //                             left join matakuliah b on b.mk_id = a.mk_id
    //                             LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
    //                             INNER JOIN mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
    //                             left join matakuliah e on e.mk_id = krs.mk_id
    //                             LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
    //                             WHERE mh.kode_prodi = "' . $kode_prodi . '" AND
    //                             IFNULL(a.periode, krs.semester) <= "' . $semester . '" AND
    //                             (CASE 
    //                             WHEN krs.jadwal_id != 0 THEN l.status = 4
    //                             WHEN krs.jadwal_id = 0 THEN l.status IS null
    //                             END)
    //                             GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim  ) 
    //                         i on  i.nilai_angka = krs.nilai_angka AND i.kode_mk = IFNULL(b.kode_mk, e.kode_mk) and i.nim = mh.nim
    //                     JOIN skala g on g.semester <= IFNULL( a.periode, krs.semester)
    //                     LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
    //                     WHERE mh.kode_prodi = "' . $kode_prodi . '" AND IFNULL(a.periode, krs.semester) <= "' . $semester . '" AND
    //                     (CASE 
    //                     WHEN krs.jadwal_id != 0 THEN l.status = 4
    //                     WHEN krs.jadwal_id = 0 THEN l.status IS null
    //                     END)
    //                     GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim
    //                     ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
    //                     ) g ON g.krs_id = krs.krs_id
    //                 LEFT JOIN skala h ON g.nilai_angka >= h.bobot_minimum and g.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala
    //                 WHERE 
    //                 mh.kode_prodi = "' . $kode_prodi . '" AND IFNULL(a.periode, krs.semester) <= "' . $semester . '" AND
    //                 NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < "' . $semester . '")
    //                 AND
    //                 (CASE 
    //                 WHEN krs.jadwal_id != 0 THEN l.status = 4
    //                 WHEN krs.jadwal_id = 0 THEN l.status IS null
    //                 END)  
    //                 GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim  
    //                 ORDER BY IFNULL(a.periode, krs.semester) DESC, IFNULL(b.kode_mk, e.kode_mk) ASC
    //             ) a 
    //         left join akm f on f.nim = a.nim AND f.semester = "' . $semester . '"
    //         left join krs_status ks on ks.nim = a.nim AND ks.periode = "' . $semester . '"
    //         LEFT JOIN (
    //             SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
    //             WHERE biaya_history.semester = "' . $semester . '" AND biaya_history.status_bayar = "paid"
    //             GROUP BY biaya_history.nim
    //         ) g on g.nim = a.nim
    //         RIGHT join mahasiswa_histori mh on mh.nim = a.nim
    //         INNER join mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
    //         WHERE NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < "' . $semester . '") and mh.kode_prodi = "' . $kode_prodi . '" and mh.mulai_semester <= "' . $semester . '"
    //         GROUP BY mh.nim'
    //     )->result_array();
    //     return $query;
    // }

    public function akm_n($kode_prodi, $semester)
    {
        $query = $this->db->query(
            "
        SELECT mh.nim, d.nama nama_mhs, IFNULL(a.jenis_pembiayaan, '1') jenis_pembiayaan,
        #IFNULL(f.status_akm, 'N') status_akm, 
        COALESCE(
            NULL,
            CASE 
                WHEN (f.status_akm != 'A' AND f.status_akm != 'N') THEN f.status_akm 
                WHEN (ks.status = 4 AND ht.status_bayar = 'paid') THEN 'A'
                #WHEN f.status_akm IS NULL THEN 'N'
                #ELSE f.status_akm 
                ELSE 'N'
            END
        ) AS status_akm,
        ks.status status_krs,
        IFNULL(g.jumlah_bayar, '0') jumlah_bayar,
        IFNULL(SUM(a.total_sks), '0') total_sks, 
        IFNULL(ROUND(SUM(a.total_mutu) / SUM(a.total_sks), 2), '0') ipk, 
        IFNULL(SUM(CASE WHEN a.periode_maks = '$semester' THEN a.total_sks ELSE 0 END), '0') sks_semester,
        IFNULL( ROUND(
        SUM(CASE WHEN a.periode_maks ='$semester'THEN a.total_mutu ELSE 0 END) / SUM(CASE WHEN a.periode_maks = '$semester' THEN a.total_sks ELSE 0 END) ,2) ,0) AS ips
        FROM
            (
            SELECT krs.krs_id, 
            mh.nim, mh.jenis_pembiayaan,
            IFNULL(b.kode_mk, e.kode_mk) kode_mk,
            (IFNULL(b.sks_tatapmuka, e.sks_tatapmuka) + IFNULL(b.sks_praktek, e.sks_praktek) + IFNULL(b.sks_praktek_lapangan, e.sks_praktek_lapangan) + IFNULL(b.sks_simulasi, e.sks_simulasi)) total_sks, 
            g.nilai_angka, 
            h.semester semester_skala,
            h.nilai_huruf, 
            h.nilai_indeks, 
            ROUND((h.nilai_indeks * (IFNULL((b.sks_tatapmuka + b.sks_praktek + b.sks_praktek_lapangan + b.sks_simulasi), (e.sks_tatapmuka + e.sks_praktek + e.sks_praktek_lapangan + e.sks_simulasi)))) ,2) total_mutu,
            IF(krs.semester IS NULL or krs.semester = '', a.periode, krs.semester) periode,
            g.periode_maks
            FROM krs
            LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
            LEFT JOIN matakuliah b on b.mk_id = a.mk_id
            LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
            LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
            LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
            JOIN (
                SELECT a.kode_mk, b.semester_skala, a.nilai_angka, a.periode_maks, a.nim
                FROM (    
                    SELECT  krs.krs_id, i.nilai_angka, i.periode_maks, IFNULL(b.kode_mk, e.kode_mk) kode_mk, krs.nim
                    FROM krs
                    LEFT JOIN jadwal a on a.jadwal_id = krs.jadwal_id
                    LEFT JOIN matakuliah b on b.mk_id = a.mk_id
                    LEFT JOIN matakuliah e on e.mk_id = krs.mk_id
                    LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                    JOIN (
                        SELECT krs.krs_id, mh.nim, krs.jadwal_id, krs.mk_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk,
                        MAX(krs.nilai_angka) nilai_angka , MAX(IF(krs.semester IS NULL or krs.semester = '', a.periode, krs.semester)) periode_maks
                        FROM `krs` 
                        left join jadwal a on a.jadwal_id = krs.jadwal_id
                        left join matakuliah b on b.mk_id = a.mk_id
                        LEFT JOIN mahasiswa_histori mh on mh.nim = krs.nim
                        left join matakuliah e on e.mk_id = krs.mk_id
                        LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
                        WHERE mh.kode_prodi='$kode_prodi' AND IFNULL(a.periode, krs.semester) <= '$semester' 
                        AND (CASE 
                        WHEN krs.jadwal_id != 0 THEN l.status = 4
                        WHEN krs.jadwal_id = 0 THEN l.status IS null
                        END)
                        AND NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < '$semester')
                        GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim
                    ) i on  i.nilai_angka = krs.nilai_angka AND i.kode_mk = IFNULL(b.kode_mk, e.kode_mk) and i.nim = mh.nim
                    LEFT JOIN krs_status l ON l.nim = mh.nim and l.periode = a.periode
                    WHERE  mh.kode_prodi='$kode_prodi' AND IFNULL(a.periode, krs.semester) <= '$semester' AND
                    (CASE 
                    WHEN krs.jadwal_id != 0 THEN l.status = 4
                    WHEN krs.jadwal_id = 0 THEN l.status IS null
                    END)
                    AND NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < '$semester')
                    GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim
                ) a
                INNER JOIN (
                    SELECT 
                    krs.krs_id, IFNULL(b.kode_mk, e.kode_mk) kode_mk, krs.nim, 
                    (
                        SELECT MAX(g.semester) 
                        FROM skala g 
                        WHERE g.semester <= IFNULL(a.periode, krs.semester)
                    ) AS semester_skala
                    FROM krs
                    LEFT JOIN jadwal a ON a.jadwal_id = krs.jadwal_id
                    LEFT JOIN matakuliah b ON b.mk_id = a.mk_id
                    LEFT JOIN matakuliah e ON e.mk_id = krs.mk_id
                    LEFT JOIN mahasiswa_histori mh ON mh.nim = krs.nim
                    LEFT JOIN krs_status l ON l.nim = mh.nim AND l.periode = a.periode
                    WHERE mh.kode_prodi = '$kode_prodi' 
                        AND IFNULL(a.periode, krs.semester) <= '$semester' 
                        AND (
                            CASE 
                                WHEN krs.jadwal_id != 0 THEN l.status = 4
                                WHEN krs.jadwal_id = 0 THEN l.status IS NULL
                            END
                        )
                        AND NOT EXISTS (
                            SELECT * FROM keluar 
                            WHERE keluar.nim = mh.nim AND keluar.semester_keluar < '$semester'
                        )
                    GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim
                    )b ON b.kode_mk = a.kode_mk AND a.nim=b.nim
            ) g ON g.kode_mk = IFNULL(b.kode_mk, e.kode_mk) AND g.nim=krs.nim AND g.periode_maks= IFNULL(a.periode, krs.semester)
            LEFT JOIN skala h ON g.nilai_angka >= h.bobot_minimum and g.nilai_angka <= h.bobot_maksimum AND h.semester = g.semester_skala
            WHERE 
            mh.kode_prodi='$kode_prodi' AND IFNULL(a.periode, krs.semester) <= '$semester' AND
            NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < '$semester')
            AND
            (CASE 
            WHEN krs.jadwal_id != 0 THEN l.status = 4
            WHEN krs.jadwal_id = 0 THEN l.status IS null
            END)  
            GROUP BY IFNULL(b.kode_mk, e.kode_mk), mh.nim
        ) a 
        left join akm f on f.nim = a.nim AND f.semester = '$semester'
        LEFT JOIN h2h_tagihan ht ON ht.nim = a.nim AND ht.semester = '$semester'
        left join krs_status ks on ks.nim = a.nim AND ks.periode = '$semester'
        LEFT JOIN (
            SELECT nim, SUM(biaya_history.jumlah_bayar) jumlah_bayar FROM biaya_history 
            WHERE biaya_history.semester = '$semester' AND biaya_history.status_bayar = 'paid'
            GROUP BY biaya_history.nim
        ) g on g.nim = a.nim
        RIGHT join mahasiswa_histori mh on mh.nim = a.nim
        INNER join mahasiswa d on d.mahasiswa_id = mh.mahasiswa_id
        WHERE NOT EXISTS (SELECT * FROM keluar WHERE keluar.nim = mh.nim AND keluar.semester_keluar < '$semester') and mh.kode_prodi = '$kode_prodi' and mh.mulai_semester <= '$semester'
        GROUP BY mh.nim
        "
        )->result_array();
        return $query;
    }

    public function aktivitas($kode_prodi = null, $semester = null)
    {
        // $this->db->select('a.periode semester, a.jenis, a.judul, a.lokasi, a.no_sk, a.tgl_sk, a.jenis_anggota, a.uniqid id_aktivitas, a.kode_prodi, a.mbkm, a.start, a.end ');
        // $this->db->where('a.kode_prodi', $kode_prodi);
        // $this->db->where('a.periode', $semester);
        // return $this->db->get('aktivitas a');
        $user = akses();
        $role = $user['role'];
        $fakultas = $user['fakultas'];

        $a = '';
        $c = '';
        if ($kode_prodi != null) {
            $a = "AND a.kode_prodi = $kode_prodi";
            $c = "AND d.homebase = $kode_prodi";
        } elseif ($role == 'fakultas') {
            $a = "AND fakultas.kode = '$fakultas'";
            $c = "AND fakultas.kode = '$fakultas'";
        }


        $query = $this->db->query("
            SELECT a.periode semester, a.jenis, a.judul, a.lokasi, a.no_sk, a.tgl_sk, a.jenis_anggota, a.uniqid id_aktivitas, a.kode_prodi, a.mbkm, IF(a.start = '0000-00-00', p.tgl_awal_kuliah, a.start) mulai, IF(a.end = '0000-00-00', p.tgl_akhir_kuliah, a.end) akhir
            FROM `aktivitas` a
            INNER JOIN prodi ON prodi.kode_prodi=a.kode_prodi
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            CROSS JOIN periode p ON p.semester = '$semester'
            LEFT JOIN 
            (
                SELECT 
                    aktivitas_id, 
                    MAX(id) AS last_id 
                FROM 
                    aktivitas_log 
                GROUP BY 
                    aktivitas_id
            ) AS latest_log ON latest_log.aktivitas_id = a.uniqid AND a.jenis = '22'
            LEFT JOIN aktivitas_log al ON al.id = latest_log.last_id AND a.jenis = '22'
            WHERE 
                (a.jenis = '22' AND 
                    (
                        (al.status != 'finalisasi' AND a.periode <= '$semester') 
                        OR 
                        (al.status = 'finalisasi' AND '$semester' <= al.periode AND '$semester' >= a.periode)
                    )
                )
                OR (a.jenis != '22' AND a.periode = '$semester')
                $a
            UNION ALL
            SELECT $semester semester,'7' jenis, CONCAT('Bimbingan akademik ',d.nama) judul, '' lokasi, '' no_sk, '' tgl_sk, 0 jenis_anggota, CONCAT($semester,pa.nidn) id_aktivitas, d.homebase kode_prodi, 0 mbkm, p.tgl_awal_kuliah mulai, p.tgl_akhir_kuliah akhir FROM `pa`
            INNER JOIN dosen d ON d.nidn=pa.nidn
            INNER JOIN prodi ON prodi.kode_prodi=d.homebase
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            CROSS JOIN periode p ON p.semester = '$semester'
            WHERE NOT EXISTS (
                SELECT * FROM keluar WHERE keluar.semester_keluar < $semester AND keluar.nim=pa.nim
            ) $c
            GROUP BY pa.nidn;
        ");
        return $query;
    }

    public function aktivitas_peserta($kode_prodi = null, $semester = null)
    {
        // $a = '';
        // $c = '';
        // if ($kode_prodi != null) {
        //     $a = "AND a.kode_prodi = $kode_prodi";
        //     $c = "AND d.homebase = $kode_prodi";
        // }

        $user = akses();
        $role = $user['role'];
        $fakultas = $user['fakultas'];

        $a = '';
        $c = '';
        if ($kode_prodi != null) {
            $a = "AND a.kode_prodi = $kode_prodi";
            $c = "AND d.homebase = $kode_prodi";
        } elseif ($role == 'fakultas') {
            $a = "AND fakultas.kode = '$fakultas'";
            $c = "AND fakultas.kode = '$fakultas'";
        }

        $query = $this->db->query("
            SELECT a.periode semester, ap.aktivitas_id, ap.nim, m.nama nama_mhs, ap.jenis_peran, a.kode_prodi kode_prodi_aktivitas, mh.kode_prodi kode_prodi_mhs FROM `aktivitas_peserta` ap
            INNER JOIN aktivitas a ON a.uniqid=ap.aktivitas_id
            INNER JOIN mahasiswa_histori mh ON mh.nim=ap.nim
            INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
            INNER JOIN prodi ON prodi.kode_prodi=a.kode_prodi
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            LEFT JOIN 
            (
                SELECT 
                    aktivitas_id, 
                    MAX(id) AS last_id 
                FROM 
                    aktivitas_log 
                GROUP BY 
                    aktivitas_id
            ) AS latest_log ON latest_log.aktivitas_id = a.uniqid AND a.jenis = '22'
            LEFT JOIN aktivitas_log al ON al.id = latest_log.last_id AND a.jenis = '22'
            WHERE 
                (a.jenis = '22' AND 
                    (
                        (al.status != 'finalisasi' AND a.periode <= '$semester') 
                        OR 
                        (al.status = 'finalisasi' AND '$semester' <= al.periode AND '$semester' >= a.periode)
                    )
                )
                OR (a.jenis != '22' AND a.periode = '$semester')
                $a
            UNION ALL
            SELECT '$semester' semester, CONCAT('$semester',pa.nidn) aktivitas_id, pa.nim, m.nama nama_mhs, '3' jenis_peran, d.homebase kode_prodi_aktivitas, mh.kode_prodi kode_prodi_mhs
            FROM `pa` 
            INNER JOIN mahasiswa_histori mh on mh.nim=pa.nim 
            INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
            INNER JOIN dosen d ON d.nidn=pa.nidn
            INNER JOIN prodi ON prodi.kode_prodi=d.homebase
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            WHERE NOT EXISTS ( SELECT * FROM keluar WHERE keluar.semester_keluar < '$semester' AND keluar.nim=pa.nim ) 
            $c
            GROUP BY pa.nim
        ");
        return $query;
    }

    public function aktivitas_dosen($kode_prodi = null, $semester = null)
    {
        // $a = '';
        // $c = '';
        // if ($kode_prodi != null) {
        //     $a = "AND a.kode_prodi = $kode_prodi";
        //     $c = "AND d.homebase = $kode_prodi";
        // }

        $user = akses();
        $role = $user['role'];
        $fakultas = $user['fakultas'];

        $a = '';
        $c = '';
        if ($kode_prodi != null) {
            $a = "AND a.kode_prodi = $kode_prodi";
            $c = "AND d.homebase = $kode_prodi";
        } elseif ($role == 'fakultas') {
            $a = "AND fakultas.kode = '$fakultas'";
            $c = "AND fakultas.kode = '$fakultas'";
        }

        $query = $this->db->query("
            SELECT a.periode semester, ad.aktivitas_id, ad.nidn, d.nama nama_dosen, ad.jenis_peran, ad.urutan, ad.kategori_kegiatan, a.kode_prodi
            FROM `aktivitas_dosen` ad
            INNER JOIN aktivitas a ON a.uniqid=ad.aktivitas_id
            INNER JOIN dosen d ON d.nidn=ad.nidn
            INNER JOIN prodi ON prodi.kode_prodi=a.kode_prodi
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            LEFT JOIN 
            (
                SELECT 
                    aktivitas_id, 
                    MAX(id) AS last_id 
                FROM 
                    aktivitas_log 
                GROUP BY 
                    aktivitas_id
            ) AS latest_log ON latest_log.aktivitas_id = a.uniqid AND a.jenis = '22'
            LEFT JOIN aktivitas_log al ON al.id = latest_log.last_id AND a.jenis = '22'
            WHERE urutan != 0 AND kategori_kegiatan != 0
            AND 
                (a.jenis = '22' AND 
                    (
                        (al.status != 'finalisasi' AND a.periode <= '$semester') 
                        OR 
                        (al.status = 'finalisasi' AND '$semester' <= al.periode AND '$semester' >= a.periode)
                    )
                )
                OR (a.jenis != '22' AND a.periode = '$semester')
                $a
            UNION ALL
            SELECT '$semester' semester, CONCAT('$semester',pa.nidn) aktivitas_id, pa.nidn, d.nama nama_dosen, '1' jenis_peran, '1' urutan, '110601' kategori_kegiatan, d.homebase kode_prodi 
            FROM `pa`
            INNER JOIN dosen d on d.nidn=pa.nidn
            INNER JOIN prodi ON prodi.kode_prodi=d.homebase
            INNER JOIN fakultas ON fakultas.uniqid=prodi.fakultasId
            WHERE NOT EXISTS (
                SELECT * FROM keluar WHERE keluar.semester_keluar < '$semester' AND keluar.nim=pa.nim
            )
            $c
            GROUP BY pa.nidn;
        ");
        return $query;
    }

    public function nilai_transfer($kode_prodi = null, $semester = null)
    {
        $user = akses();
        $query = $this->db->query("SELECT nt.*, h.nilai_huruf, m.nama nama_mahasiswa, mk.kode_mk kode_mk_diakui, mk.nama_mk nama_mk_diakui, mh.kode_prodi kode_prodi,
        $semester as semester,
        IF(mh.mulai_semester='$semester', 
                IF(mh.jenis_pendaftaran=2, mh.asal_pt, mitra.kode_pt)
            , mitra.kode_pt) asal_pt
            FROM `nilai_transfer` nt
            LEFT JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
            LEFT JOIN aktivitas_mbkm am ON am.aktivitas_id=a.uniqid
            LEFT JOIN mitra ON mitra.uniqid=am.mitra
            INNER JOIN mahasiswa_histori mh ON mh.nim=nt.nim
            INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
            INNER JOIN prodi p ON p.kode_prodi=mh.kode_prodi
            INNER JOIN fakultas f ON f.uniqid=p.fakultasId
            INNER JOIN matakuliah mk ON mk.mk_id=nt.diakui_mk_id
            INNER JOIN (
                SELECT s.* FROM skala s
                INNER JOIN (
                    SELECT semester semester_skala FROM skala
                    WHERE semester <= '$semester' GROUP BY semester ORDER BY semester DESC LIMIT 1
                ) ss ON ss.semester_skala=s.semester
            ) h ON nt.diakui_nilai_angka >= h.bobot_minimum and nt.diakui_nilai_angka <= h.bobot_maksimum
            WHERE nt.asal_nama_mk IS NOT null 
            AND mh.kode_prodi='$kode_prodi' 
            AND IF(mh.mulai_semester='$semester', 
                IF(mh.jenis_pendaftaran=2, mh.mulai_semester, a.periode)
            , a.periode)='$semester'");
        return $query;
    }

    public function nilai_mbkm($kode_prodi = null, $semester = null)
    {
        $query = $this->db->query("SELECT nt.*, h.nilai_huruf,
            a.periode semester, m.nama nama_mahasiswa, mk.kode_mk kode_mk_diakui, mk.nama_mk nama_mk_diakui,
            (mk.sks_tatapmuka + mk.sks_praktek + mk.sks_praktek_lapangan + mk.sks_simulasi) total_sks,
            h.nilai_indeks, mh.kode_prodi
            FROM `nilai_transfer` nt
            INNER JOIN aktivitas a ON a.uniqid=nt.aktivitas_id
            INNER JOIN aktivitas_mbkm am ON am.aktivitas_id=a.uniqid
            INNER JOIN mahasiswa_histori mh ON mh.nim=nt.nim
            INNER JOIN mahasiswa m ON m.mahasiswa_id=mh.mahasiswa_id
            INNER JOIN matakuliah mk ON mk.mk_id=nt.diakui_mk_id
            INNER JOIN (
                SELECT s.* FROM skala s
                INNER JOIN (
                    SELECT semester semester_skala FROM skala
                    WHERE semester <= '$semester' GROUP BY semester ORDER BY semester DESC LIMIT 1
                ) ss ON ss.semester_skala=s.semester
            ) h ON nt.diakui_nilai_angka >= h.bobot_minimum and nt.diakui_nilai_angka <= h.bobot_maksimum
            WHERE nt.asal_nama_mk IS null AND mh.kode_prodi='$kode_prodi' AND a.periode='$semester'");
        return $query;
    }
}
