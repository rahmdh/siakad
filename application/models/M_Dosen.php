<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Dosen extends CI_Model
{
    public function get($status = null)
    {
        $this->db->select('dosen.*, prodi.nama_prodi');
        $this->db->join('prodi', 'prodi.kode_prodi = dosen.homebase', 'left');
        if ($status != null) :
            $this->db->where('dosen.status', $status);
        endif;
        $this->db->order_by('dosen.nama', 'asc');
        return $this->db->get('dosen')->result_array();
    }

    function get_all()
    {
        $this->datatables->select('dosen.dosen_id, dosen.nama, dosen.nidn, dosen.jk, prodi.nama_prodi, dosen.status, dosen.id');
        $this->datatables->from('dosen');
        $this->datatables->join('prodi', 'prodi.kode_prodi = dosen.homebase', 'left');
        if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') :
            $hapus = '
        <button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
            <i class="far fa-trash-alt"></i>
        </button>';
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
                                window.location = "' . base_url("dosen/hapus/") . '$1"
                            }
                        })
                    }
                })
            }
        </script>';
        else :
            $hapus = '';
            $script_hapus = '';
        endif;

        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("dosen/edit/") . '$1" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                <i class="far fa-edit"></i>
            </a>
            ' . $hapus . '
        </div>
        ' . $script_hapus . '
        
        ', 'dosen_id,nama,nidn,jk,prodi.nama_prodi,status,id');
        return $this->datatables->generate();
    }

    public function get_total()
    {
        return $this->db->get('dosen')->num_rows();
    }

    public function getById($id)
    {
        $this->db->select('dosen.*, account.email, account.foto, prodi.nama_prodi');
        $this->db->join('account', 'account.account_id = dosen.dosen_id');
        $this->db->join('prodi', 'prodi.kode_prodi = dosen.homebase', 'left');
        $this->db->where('dosen.dosen_id', $id);
        return $this->db->get('dosen')->row_array();
    }

    public function getByNidn($id)
    {
        $this->db->select('dosen.*, prodi.nama_prodi');
        $this->db->where("nidn = '$id'");
        $this->db->join('prodi', 'prodi.kode_prodi = dosen.homebase', 'left');
        return $this->db->get('dosen')->row_array();
    }
}
