<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Dokumen extends CI_Model
{
    public function get($status = null, $role = null, $account = null, $kode_prodi = null, $kode_fakultas = null)
    {
        $this->db->select('dokumen.*, ac.role, ac.nama nama_account');
        $this->db->join('account ac', 'ac.account_id = dokumen.account_created');
        if ($status) {
            $this->db->where('dokumen.status', $status);
        }
        if ($role) {
            $this->db->where('ac.role =', $role);
        }
        if ($account and $role != 'superadmin') {
            $this->db->where('ac.account_id =', $account);
        }
        if ($kode_prodi !== null) :
            $this->db->where("
            (
                (ac.role <> 'prodi' OR (ac.role = 'prodi' AND ac.prodi = '$kode_prodi')) 
                AND 
                (ac.role <> 'fakultas' OR (ac.role = 'fakultas' AND ac.fakultas = '$kode_fakultas'))
            )
        ");
        endif;
        $this->db->order_by('dokumen.tgl', 'desc');
        return $this->db->get('dokumen')->result_array();
    }

    public function getById($id)
    {
        $this->db->select('dokumen.*, ac.role, ac.nama nama_account, ac.prodi');
        $this->db->join('account ac', 'ac.account_id = dokumen.account_created');
        $this->db->where('dokumen.uniqid', $id);
        return $this->db->get('dokumen')->row_array();
    }

    public function get_mahasiswa($kode_prodi)
    {
        $this->db->select('dokumen.*, ac.role, ac.nama nama_account');
        $this->db->join('account ac', 'ac.account_id = dokumen.account_created');
        $this->db->where('dokumen.status', 'on');
        $this->db->where("
            ac.role <> 'prodi' OR (ac.role = 'prodi' AND ac.prodi = $kode_prodi)
        ");
        $this->db->order_by('dokumen.tgl', 'desc');
        return $this->db->get('dokumen')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        return $this->db->get('dokumen')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('dokumen');
    }
}
