<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Pengumuman extends CI_Model
{
    public function get($status = null, $role = null, $account = null)
    {
        $this->db->select('pengumuman.*, ac.role, ac.nama nama_account');
        $this->db->join('account ac', 'ac.account_id = pengumuman.account_created');
        if ($status) {
            $this->db->where('pengumuman.status', $status);
        }
        if ($role) {
            $this->db->where('ac.role =', $role);
        }
        if ($account and $role != 'superadmin') {
            $this->db->where('ac.account_id =', $account);
        }
        $this->db->order_by('pengumuman.tgl', 'desc');
        return $this->db->get('pengumuman')->result_array();
    }

    public function get_mahasiswa($kode_prodi = null, $kode_fakultas = null)
    {
        $this->db->select('pengumuman.*, ac.role, ac.nama nama_account');
        $this->db->join('account ac', 'ac.account_id = pengumuman.account_created', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi=ac.prodi', 'left');
        $this->db->join('fakultas f', 'f.uniqid=p.fakultasId', 'left');
        $this->db->where('pengumuman.status', 'on');
        $this->db->where("
            (
                (ac.role <> 'prodi' OR (ac.role = 'prodi' AND ac.prodi = '$kode_prodi')) 
                AND 
                (ac.role <> 'fakultas' OR (ac.role = 'fakultas' AND ac.fakultas = '$kode_fakultas'))
            )
        ");
        $this->db->order_by('pengumuman.tgl', 'desc');
        return $this->db->get('pengumuman')->result_array();
    }

    public function get_on()
    {
        $this->db->where('status', 'on');
        return $this->db->get('pengumuman')->result_array();
    }

    public function get_total()
    {
        return $this->db->get('pengumuman');
    }

    public function getById($id)
    {
        $this->db->select('pengumuman.*, ac.role, ac.nama nama_account, ac.prodi');
        $this->db->join('account ac', 'ac.account_id = pengumuman.account_created');
        $this->db->where('pengumuman.uniqid', $id);
        return $this->db->get('pengumuman')->row_array();
    }
}
