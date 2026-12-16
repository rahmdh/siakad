<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Aktivitas extends CI_Model
{
    public function get($jenis = null, $nim = null, $status = null, $aktivitas_id = null, $periode = null, $pembimbing = null, $penguji = null)
    {
        $this->db->select('
        aktivitas.*, aktivitas.uniqid aktivitas_id,
        ap.nim, ap.jenis_peran peran_mhs,
        m.nama nama_mhs,
        IFNULL(al.status, "proses") status_log, al.keterangan,
        dp1.nama nama_dp1, dp2.nama nama_dp2, du1.nama nama_du1, du2.nama nama_du2, dk1.nama nama_ketua, dk2.nama nama_sekretaris, prodi.nama_prodi nama_prodi,
        js.tanggal, js.start mulai, js.end selesai,
        keluar.jenis_keluar
        ');
        $this->db->join(' 
        (
            SELECT 
                aktivitas_id, 
                MAX(id) AS last_id 
            FROM 
                aktivitas_log 
            GROUP BY 
                aktivitas_id
        ) AS latest_log', 'latest_log.aktivitas_id = aktivitas.uniqid', 'left');
        $this->db->join('aktivitas_log al', 'al.id = latest_log.last_id', 'left');
        $this->db->join('aktivitas_peserta ap', 'ap.aktivitas_id = aktivitas.uniqid', 'left');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = ap.nim', 'inner');
        $this->db->join('mahasiswa m', 'm.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('jenis_aktivitas ja', 'ja.id = aktivitas.jenis', 'inner');
        $this->db->join('jenis_anggota jenis_anggota', 'jenis_anggota.id = aktivitas.jenis_anggota', 'inner');
        $this->db->join('jenis_peran_mhs jpm', 'jpm.id = ap.jenis_peran', 'inner');

        $this->db->join('aktivitas_dosen pembimbing1', 'pembimbing1.aktivitas_id = aktivitas.uniqid AND pembimbing1.jenis_peran = 1 AND pembimbing1.urutan = 1 AND pembimbing1.kategori_kegiatan = "110403"', 'left');
        $this->db->join('dosen dp1', 'dp1.nidn = pembimbing1.nidn', 'left');
        $this->db->join('aktivitas_dosen pembimbing2', 'pembimbing2.aktivitas_id = aktivitas.uniqid AND pembimbing2.jenis_peran = 1 AND pembimbing2.urutan = 2 AND pembimbing2.kategori_kegiatan = "110407"', 'left');
        $this->db->join('dosen dp2', 'dp2.nidn = pembimbing2.nidn', 'left');
        $this->db->join('aktivitas_dosen penguji1', 'penguji1.aktivitas_id = aktivitas.uniqid AND penguji1.jenis_peran = 2 AND penguji1.urutan = 1 AND penguji1.kategori_kegiatan = "110501"', 'left');
        $this->db->join('dosen du1', 'du1.nidn = penguji1.nidn', 'left');
        $this->db->join('aktivitas_dosen penguji2', 'penguji2.aktivitas_id = aktivitas.uniqid AND penguji2.jenis_peran = 2 AND penguji2.urutan = 2 AND penguji2.kategori_kegiatan = "110502"', 'left');
        $this->db->join('dosen du2', 'du2.nidn = penguji2.nidn', 'left');
        $this->db->join('aktivitas_dosen ketua', 'ketua.aktivitas_id = aktivitas.uniqid AND ketua.jenis_peran = 3 AND ketua.urutan = 0', 'left');
        $this->db->join('dosen dk1', 'dk1.nidn = ketua.nidn', 'left');
        $this->db->join('aktivitas_dosen sekretaris', 'sekretaris.aktivitas_id = aktivitas.uniqid AND sekretaris.jenis_peran = 4 AND sekretaris.urutan = 0', 'left');
        $this->db->join('dosen dk2', 'dk2.nidn = sekretaris.nidn', 'left');

        $this->db->join('jadwal_skripsi js', 'js.aktivitas_id = aktivitas.uniqid', 'left');
        $this->db->join('keluar', 'keluar.nim = ap.nim', 'left');

        if ($jenis) {
            $this->db->where('aktivitas.jenis', $jenis);
        }
        if ($nim) {
            $this->db->where('ap.nim', $nim);
        }
        if ($status) {
            if ($status = 'pembimbing') {
                $this->db->where("(al.status = 'ok' OR al.status = 'finalisasi')");
            } else if ($status = 'penguji') {
                $this->db->where("(al.status = 'finalisasi')");
            } else {
                $this->db->where('al.status', $status);
            }
        }
        if ($aktivitas_id !== null) {
            $this->db->where('aktivitas.uniqid', $aktivitas_id);
        }
        if ($periode) {
            $this->db->where('aktivitas.periode <=', $periode);
        }
        if ($pembimbing) {
            $this->db->where("(pembimbing1.nidn = $pembimbing OR pembimbing2.nidn = $pembimbing)");
        }
        if ($penguji) {
            $this->db->where("(pembimbing1.nidn = $pembimbing OR pembimbing2.nidn = $pembimbing) OR (penguji1.nidn = $penguji OR penguji2.nidn = $penguji OR ketua.nidn = $penguji OR sekretaris.nidn = $penguji)");
        }
        $this->db->order_by('aktivitas.date_modified', 'desc');
        $this->db->order_by('keluar.jenis_keluar', 'asc');
        return $this->db->get('aktivitas');
    }

    public function getPeriode($jenis = null)
    {
        $this->db->select('aktivitas.periode, periode.keterangan');
        $this->db->join('periode', 'periode.semester = aktivitas.periode', 'inner');
        if ($jenis) {
            $this->db->where('aktivitas.jenis', $jenis);
        }
        $this->db->group_by('aktivitas.periode');
        $this->db->order_by('aktivitas.periode', 'desc');
        return $this->db->get('aktivitas');
    }

    public function getdatatable($jenis = null, $status = null, $prodi = null, $periode = null, $status_log = null, $fakultas = null)
    {
        $this->datatables->select('
        aktivitas.uniqid, aktivitas.judul, aktivitas.tgl_pengajuan, aktivitas.start, aktivitas.periode,
        m.nama nama_mhs, ap.nim,
        al.status, mh.kode_prodi
        ');
        $this->datatables->from('aktivitas');
        $this->datatables->join(' 
        (
            SELECT 
                aktivitas_id, 
                MAX(id) AS last_id 
            FROM 
                aktivitas_log 
            GROUP BY 
                aktivitas_id
        ) AS latest_log', 'latest_log.aktivitas_id = aktivitas.uniqid', 'left');
        $this->datatables->join('aktivitas_log al', 'al.id = latest_log.last_id', 'left');
        $this->datatables->join('aktivitas_peserta ap', 'ap.aktivitas_id = aktivitas.uniqid', 'left');
        $this->datatables->join('mahasiswa_histori mh', 'mh.nim = ap.nim', 'inner');
        $this->datatables->join('mahasiswa m', 'm.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->datatables->join('prodi p', 'p.kode_prodi = mh.kode_prodi', 'inner');
        $this->datatables->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        $this->datatables->join('jenis_aktivitas ja', 'ja.id = aktivitas.jenis', 'inner');
        $this->datatables->join('jenis_anggota jenis_anggota', 'jenis_anggota.id = aktivitas.jenis_anggota', 'inner');
        $this->datatables->join('jenis_peran_mhs jpm', 'jpm.id = ap.jenis_peran', 'inner');
        if ($jenis) {
            $this->datatables->where('aktivitas.jenis', $jenis);
        }
        if ($status) {
            $this->datatables->where('al.status', $status);
        }
        if ($prodi != 'all' and $prodi !== null) :
            $this->datatables->where('mh.kode_prodi', $prodi);
        endif;
        if ($periode != 'all') :
            $this->datatables->where('aktivitas.periode', $periode);
        endif;
        if ($status_log != 'all') :
            $this->datatables->where('al.status', $status_log);
        endif;
        if ($fakultas !== null) :
            $this->datatables->where('f.kode', $fakultas);
        endif;

        $hapus = '
        <button onClick="setujui$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Setujui ajuan">
            <i class="far fa-trash-alt"></i>
        </button>

        <script>
            function setujui$1() {
                Swal.fire({
                    title: "Apakah anda yakin?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, Konfirmasi!"
                }).then((result) => {
                    if (result.value == true) {
                        window.location = "' . base_url("skripsi/konfirmasi?") . 'kode_prodi=$9&periode=$5&id=$1"
                    }
                })
            }
        </script>
        ';

        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("skripsi/detail?") . 'kode_prodi=' . $prodi . '&periode=' . $periode . '&status_log=' . $status_log . '&id=$1" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data" >
                <i class="far fa-eye"></i>
            </a>
        </div>
        ', ' uniqid, judul, tgl_pengajuan, start, periode,
        m.nama nama_mhs, ap.nim,
        status');
        return $this->datatables->generate();
    }

    function getdatatable1($kode_prodi, $mulai_semester)
    {
        $this->datatables->select('mahasiswa.mahasiswa_id, mahasiswa.nama, mh.nim, mahasiswa.jenis_kelamin, prodi.nama_prodi, mh.mulai_semester, mahasiswa.id');
        $this->datatables->from('mahasiswa_histori mh');
        $this->datatables->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->datatables->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        if ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($mulai_semester != 'all') :
            $this->datatables->where('mh.mulai_semester', $mulai_semester);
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
                                    window.location = "' . base_url("mahasiswa/hapus/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '"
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
            <a href="' . base_url("mahasiswa/view/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '&nim=$3" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data" >
                <i class="far fa-eye"></i>
            </a>
            ' . $hapus . '
        </div>
        ' . $script_hapus . '
        ', 'mahasiswa_id,mahasiswa.nama,nim,jenis_kelamin, prodi.nama_prodi,mulai_semester,id');
        return $this->datatables->generate();
    }


    public function get_dosen($aktivitas_id = null, $jenis_peran = null, $urutan = null, $kategori_kegiatan = null)
    {
        $this->db->select('ad.*, jp.nama nama_peran, kk.nama nama_kategori, dosen.nama nama_dosen');
        $this->db->join('jenis_peran_dosen jp', 'jp.id = ad.jenis_peran', 'left');
        $this->db->join('kategori_kegiatan kk', 'kk.id = ad.kategori_kegiatan', 'left');
        $this->db->join('dosen', 'dosen.nidn = ad.nidn', 'inner');
        $this->db->where('ad.aktivitas_id', $aktivitas_id);
        if ($jenis_peran !== null) :
            $this->db->where('ad.jenis_peran', $jenis_peran);
        endif;
        if ($urutan !== null) :
            $this->db->where('ad.urutan', $urutan);
        endif;
        if ($kategori_kegiatan !== null) :
            $this->db->where('ad.kategori_kegiatan', $kategori_kegiatan);
        endif;
        $this->db->order_by('ad.jenis_peran', 'asc');
        $this->db->order_by('ad.urutan', 'asc');
        return $this->db->get('aktivitas_dosen ad');
    }

    public function get_jadwal($aktivitas_id = null)
    {
        $this->db->select('js.*');
        $this->db->where('js.aktivitas_id', $aktivitas_id);
        return $this->db->get('jadwal_skripsi js');
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        return $this->db->get('aktivitas')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('aktivitas')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('aktivitas.*, ac.role, ac.nama nama_account, ac.prodi');
        $this->db->join('account ac', 'ac.account_id = aktivitas.account_created');
        $this->db->where('aktivitas.uniqid', $id);
        return $this->db->get('aktivitas')->row_array();
    }
}
