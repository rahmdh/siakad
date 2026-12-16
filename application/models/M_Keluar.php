<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Keluar extends CI_Model
{
    function get_all($kode_prodi, $mulai_semester)
    {
        $data['user'] = akses();
        $semester = $data['user']['semester'];
        $role = $data['user']['role'];
        $fakultas = $data['user']['fakultas'];

        $this->datatables->select('keluar.keluar_id, keluar.nim, mahasiswa.nama as nama_mhs, jenis_keluar.nama, keluar.tgl_keluar, keluar.semester_keluar, prodi.nama_prodi');
        $this->datatables->from('keluar');
        $this->datatables->join('mahasiswa_histori mh', 'mh.nim = keluar.nim');
        $this->datatables->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->datatables->join('prodi', 'prodi.kode_prodi = mh.kode_prodi', 'inner');
        $this->datatables->join('fakultas', 'fakultas.uniqid = prodi.fakultasId', 'inner');
        $this->datatables->join('jenis_keluar', 'jenis_keluar.id = keluar.jenis_keluar');
        if ($role == 'fakultas' and $kode_prodi == 'all') :
            $this->datatables->where('fakultas.kode', $fakultas);
        elseif ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;

        if ($mulai_semester != 'all') :
            $this->db->where('mh.mulai_semester', $mulai_semester);
        endif;

        if ($this->session->userdata('role') != 'prodi') :
            $hapus = '
            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                <a href="' . base_url("keluar/edit/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                <i class="far fa-edit"></i>
                </a>
                <button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                    <i class="far fa-trash-alt"></i>
                </button>
            </div>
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
                                    window.location = "' . base_url("keluar/hapus/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '"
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
            ' . $hapus . '
            ' . $script_hapus . '
        ', 'keluar_id, nim, mahasiswa.nama as nama_mhs, jenis_keluar.nama, keluar.tgl_keluar, keluar.semester_keluar, prodi.nama_prodi');
        return $this->datatables->generate();
    }

    public function get_total($semester = null, $prodi = null)
    {
        $this->db->join('mahasiswa_histori mh', 'mh.nim = keluar.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        if ($semester != null) {
            $this->db->where('semester_keluar', $semester);
        }
        if ($prodi != null) :
            $this->db->where("mh.kode_prodi", $prodi);
        endif;
        return $this->db->get('keluar');
    }

    public function getById($id)
    {
        $this->db->select('keluar.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->where('keluar_id', $id);
        $this->db->join('mahasiswa_histori mh', 'mh.nim = keluar.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        return $this->db->get('keluar')->row_array();
    }

    public function getByNim($nim)
    {
        $this->db->select('keluar.*, jenis_keluar.nama jkeluar');
        $this->db->join('jenis_keluar', 'jenis_keluar.id = keluar.jenis_keluar');
        $this->db->where('keluar.nim', $nim);
        return $this->db->get('keluar')->row_array();
    }

    public function getByNimDetail($nim, $semester)
    {
        $this->db->select('keluar.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = keluar.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        $this->db->where('mh.nim', $nim);
        $this->db->where('keluar.mulai_semester <=', $semester);
        $this->db->order_by('keluar.mulai_semester', 'desc');
        return $this->db->get('keluar', 1)->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('keluar', $data);
    }


    public function update_multiple($data)
    {
        $this->db->update_batch('keluar', $data, 'nim');
    }
}
