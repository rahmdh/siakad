<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Ukt extends CI_Model
{
    function get_all($kode_prodi, $mulai_semester)
    {
        $this->datatables->select('biaya_ukt.nim, mahasiswa.nama, prodi.nama_prodi, biaya_ukt.ukt_id');
        $this->datatables->from('biaya_ukt');
        $this->datatables->join('mahasiswa_histori mh', 'mh.nim = biaya_ukt.nim');
        $this->datatables->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id');
        $this->datatables->join('prodi', 'prodi.kode_prodi = mahasiswa.kode_prodi');
        if ($kode_prodi != 'all') :
            $this->datatables->where('mh.kode_prodi', $kode_prodi);
        endif;
        if ($mulai_semester != 'all') :
            $this->db->where('mh.mulai_semester', $mulai_semester);
        endif;
        $this->db->group_by('biaya_ukt.nim');
        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("ukt/view/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data">
                <i class="far fa-eye"></i>
            </a>
            <button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                <i class="far fa-trash-alt"></i>
            </button>
        </div>
        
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
                                window.location = "' . base_url("ukt/hapus/") . '$1?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '"
                            }
                        })
                    }
                })
            }
        </script>
        ', 'nim,mahasiswa.nama, prodi.nama_prodi,ukt_id');
        return $this->datatables->generate();
    }

    // public function getAll()
    // {
    //     $this->db->select('biaya_ukt.nim, mahasiswa.nama nama_mhs, prodi.nama_prodi');
    //     $this->db->join('mahasiswa', 'mahasiswa.nim = biaya_ukt.nim');
    //     $this->db->join('prodi', 'prodi.kode_prodi = mahasiswa.kode_prodi');
    //     $this->db->order_by('mahasiswa.nim', 'asc');
    //     $this->db->order_by('mahasiswa.kode_prodi', 'asc');
    //     $this->db->group_by('biaya_ukt.nim');
    //     return $this->db->get('biaya_ukt')->result_array();
    // }

    public function get_total()
    {
        return $this->db->get('biaya_ukt')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('biaya_ukt.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->where('ukt_id', $id);
        $this->db->join('mahasiswa_histori mh', 'mh.nim = biaya_ukt.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        return $this->db->get('biaya_ukt')->row_array();
    }

    public function getByNim($id)
    {
        $this->db->select('biaya_ukt.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = biaya_ukt.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->where('mh.nim', $id);
        $this->db->order_by('biaya_ukt.mulai_semester', 'desc');
        return $this->db->get('biaya_ukt')->result_array();
    }

    public function getByNimDetail($nim, $semester)
    {
        $this->db->select('biaya_ukt.*, mh.kode_prodi, mahasiswa.nama');
        $this->db->join('mahasiswa_histori mh', 'mh.nim = biaya_ukt.nim');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'inner');
        $this->db->where('mh.nim', $nim);
        $this->db->where('biaya_ukt.mulai_semester <=', $semester);
        $this->db->order_by('biaya_ukt.mulai_semester', 'desc');
        return $this->db->get('biaya_ukt', 1)->row_array();
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('biaya_ukt', $data);
    }


    public function update_multiple($data)
    {
        $this->db->update_batch('biaya_ukt', $data, 'nim');
    }
}
