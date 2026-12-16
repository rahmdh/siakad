<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Tagihan extends CI_Model
{
    function get($kode_prodi = null, $periode_buat = null, $status_mhs = null)
    {
        $this->datatables->select('tagihan_id, h2h_tagihan.nim, mahasiswa.nama, no_bayar, start, end, total_nominal, date_created, semester, status_bayar, h2h_tagihan.id');
        $this->datatables->from('h2h_tagihan');
        $this->datatables->join('mahasiswa_histori mh', 'mh.nim = h2h_tagihan.nim');
        $this->datatables->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        if ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($periode_buat != 'all') :
            $this->datatables->where('h2h_tagihan.periode_buat', $periode_buat);
        endif;
        if ($status_mhs != 'all') :
            $this->datatables->where('h2h_tagihan.status_bayar', $status_mhs);
        endif;
        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <?php if ($10 != "paid"): ?>
            <a href="' . base_url("tagihan/edit?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs") . '$1" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data" target="_blank">
                <i class="far fa-edit"></i>
            </a>
            <?php endif; ?>
            <button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                <i class="far fa-trash-alt"></i>
            </button>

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
                                    window.location = "' . base_url("tagihan/hapus/$1?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs") . '"
                                }
                            })
                        }
                    })
                }
            </script>
        </div>
        ', 'tagihan_id, h2h_tagihan.nim, mahasiswa.nama, no_bayar, start, end, total_nominal, date_created, semester, status_bayar, h2h_tagihan.id');
        return $this->datatables->generate();
    }

    public function getById($id)
    {
        $this->db->select('h2h_tagihan.*');
        $this->db->where('h2h_tagihan.tagihan_id', $id);
        return $this->db->get('h2h_tagihan')->row_array();
    }
    public function getByNim($id, $semester = null)
    {
        $this->db->select('h2h_tagihan.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = h2h_tagihan.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        // $this->db->join('h2h_tagihan', 'h2h_tagihan.tagihan_id = h2h_tagihan.tagihan_id', 'left');
        $this->db->where('h2h_tagihan.nim', $id);
        if ($semester !== null) {
            $this->db->where('h2h_tagihan.semester', $semester);
        }
        $this->db->order_by('h2h_tagihan.date_created', 'desc');
        $this->db->order_by('h2h_tagihan.semester', 'desc');
        if ($semester !== null) {
            return $this->db->get('h2h_tagihan')->row_array();
        } else {
            return $this->db->get('h2h_tagihan')->result_array();
        }
    }
    public function insert_multiple($data)
    {
        $this->db->insert_batch('h2h_tagihan', $data);
    }

    public function update_multiple($data)
    {
        $this->db->update_batch('h2h_tagihan', $data, 'nim');
    }

    public function report($start, $end)
    {
        $periode = $this->session->userdata('periode');
        $this->db->select("h2h_tagihan.*, prodi.nama_prodi, mahasiswa.nama, 
        IF((ks.status = 4),'A', IF( (akm.status_akm IS NULL OR akm.status_akm = 'A'), 'N', akm.status_akm) ) AS status_akm,
        IF(jenis_keluar.nama IS NULL, '-', jenis_keluar.nama) AS jk_nama");
        $this->db->join('mahasiswa_histori mh', 'mh.nim = h2h_tagihan.nim', 'inner');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->db->join('akm', "akm.nim = h2h_tagihan.nim AND akm.semester=$periode", 'left');
        // $this->db->join('biaya_history bh', "bh.nim = mh.nim AND bh.semester=akm.semester AND bh.jenis = 'UKT'", 'left');
        $this->db->join('krs_status ks', "ks.nim = mh.nim AND ks.periode=h2h_tagihan.semester", 'left');
        $this->db->join('keluar', "keluar.nim = h2h_tagihan.nim", 'left');
        $this->db->join('jenis_keluar', "jenis_keluar.id = keluar.jenis_keluar", 'left');
        $this->db->where('h2h_tagihan.date_created >=', $start);
        $this->db->where('h2h_tagihan.date_created <=', $end);
        $this->db->order_by('h2h_tagihan.status_bayar', 'asc');
        $this->db->order_by('prodi.kode_prodi', 'desc');
        $this->db->order_by('h2h_tagihan.nim', 'asc');
        $this->db->order_by('h2h_tagihan.semester', 'desc');
        return $this->db->get('h2h_tagihan')->result_array();
    }

    public function get_total($semester)
    {
        $this->db->select("SUM(total_nominal) total_uang");
        $this->db->where('h2h_tagihan.periode_buat', $semester);
        $this->db->where('h2h_tagihan.status_bayar', 'paid');
        $this->db->where('h2h_tagihan.jenis', 'UKT');
        return $this->db->get('h2h_tagihan')->row_array();
    }
}
