<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Account extends CI_Model
{
    function get_all_m($id)
    {
        $this->datatables->select('account_id, nama, username, role, status, no');
        $this->datatables->from('account');
        if ($id != 'mahasiswa' and $id != 'dosen') :
            $this->datatables->where('role !=', 'mahasiswa');
            $this->datatables->where('role !=', 'dosen');
            $button = '<button onClick="hapus$1()" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                <i class="far fa-trash-alt"></i>
            </button>';
            $script = '<script>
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
                                    window.location = "' . base_url("account/hapus/") . '$1"
                                }
                            })
                        }
                    })
                }
            </script>';
        else :
            $this->datatables->where('role', $id);
            $button = '';
            $script = '';
        endif;
        $this->datatables->add_column('view', '
        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
            <a href="' . base_url("account/edit/") . '$1" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                <i class="far fa-edit"></i>
            </a>
            <a href="' . base_url("account/reset/") . '$1" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Reset Password" onclick="return confirm(`Anda yakin ingin reset password akun ini?`)">
                <i class="fas fa-power-off"></i>
            </a>
            ' . $button . '
        </div>
        
        ' . $script . '
        ', 'account_id, nama, username, role, status, no');
        return $this->datatables->generate();
    }

    public function get_admin()
    {
        $this->db->where('role !=', 'mahasiswa');
        $this->db->where('role !=', 'dosen');
        return $this->db->get('account')->result_array();
    }

    public function get_mahasiswa()
    {
        $this->db->where('role', 'mahasiswa');
        return $this->db->get('account')->result_array();
    }

    public function get_dosen()
    {
        $this->db->where('role', 'dosen');
        return $this->db->get('account')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('account')->num_rows();
    }

    public function getById($id, $username)
    {
        // $this->db->select('SELECT account.*, periode.semester');
        // $this->db->join('periode');
        // $this->db->where('account.account_id', $id);
        // $this->db->where('periode.status', 'on');
        $query = $this->db->query('SELECT account.*, periode.semester FROM `account`
        CROSS JOIN periode WHERE periode.status = "on" AND account.account_id = "' . $id . '" AND account.username = "' . $username . '"')->row_array();
        return $query;
    }

    public function insert_multiple($data)
    {
        $this->db->insert_batch('account', $data);
    }
}
