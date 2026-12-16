<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Ekivalensi extends CI_Model
{
    public function get()
    {
        $user = akses();

        $this->db->select("ek.*, kl.nama nama_kl, kb.nama nama_kb, p.nama_prodi");
        $this->db->join('kurikulum kl', 'kl.kurikulum_id = ek.kurikulum_lama', 'inner');
        $this->db->join('kurikulum kb', 'kb.kurikulum_id = ek.kurikulum_baru', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi = ek.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        if ($user['role'] == 'fakultas') :
            $this->db->where('fakultas.kode', $user['fakultas']);
        endif;
		if ($user['role'] == 'prodi') :
            $this->db->where('prodi.kode_prodi', $user['prodi']);
        endif;
        $this->db->order_by('kb.mulai_berlaku', 'desc');
        return $this->db->get('ekivalensi_kurikulum ek')->result_array();
    }

	public function cek($kode_prodi = null, $kl = null, $kb = null, $ek_id = null)
    {
        $this->db->join('prodi p', 'p.kode_prodi = ek.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
		
        $this->db->where('p.kode_prodi',$kode_prodi);
        $this->db->where('ek.kurikulum_lama',$kl);
        $this->db->where('ek.kurikulum_baru',$kb);
		if($ek_id !== null):
			$this->db->where('ek.id !=', $ek_id);
		endif;
        return $this->db->get('ekivalensi_kurikulum ek')->row_array();
    }

    public function getById($id)
    {
        $this->db->select("ek.*, kl.nama nama_kl, kb.nama nama_kb, p.nama_prodi");
        $this->db->join('kurikulum kl', 'kl.kurikulum_id = ek.kurikulum_lama', 'inner');
        $this->db->join('kurikulum kb', 'kb.kurikulum_id = ek.kurikulum_baru', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi = ek.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        $this->db->where('ek.id', $id);
        return $this->db->get('ekivalensi_kurikulum ek')->row_array();
    }

	public function getMK($id)
    {
        $this->db->select("em.*, mk_l.kode_mk kode_mk_l, mk_b.kode_mk kode_mk_b, mk_l.nama_mk nama_mk_l, mk_b.nama_mk nama_mk_b, p.nama_prodi,
		(mk_l.sks_tatapmuka + mk_l.sks_praktek + mk_l.sks_praktek_lapangan + mk_l.sks_simulasi) total_sks_mk_l,
		(mk_b.sks_tatapmuka + mk_b.sks_praktek + mk_b.sks_praktek_lapangan + mk_b.sks_simulasi) total_sks_mk_b
		");
        $this->db->join('matakuliah mk_l', 'mk_l.mk_id = em.mk_lama', 'inner');
        $this->db->join('matakuliah mk_b', 'mk_b.mk_id = em.mk_baru', 'inner');
        $this->db->join('ekivalensi_kurikulum ek', 'ek.id = em.ekivalensik_id', 'inner');
        $this->db->join('kurikulum kl', 'kl.kurikulum_id = ek.kurikulum_lama', 'inner');
        $this->db->join('kurikulum kb', 'kb.kurikulum_id = ek.kurikulum_baru', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi = ek.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        $this->db->where('ek.id', $id);
        return $this->db->get('ekivalensi_mk em')->result_array();
    }

	public function getMKById($id)
    {
        $this->db->select("em.*, mk_l.kode_mk kode_mk_l, mk_b.kode_mk kode_mk_b, mk_l.nama_mk nama_mk_l, mk_b.nama_mk nama_mk_b, p.nama_prodi,
		(mk_l.sks_tatapmuka + mk_l.sks_praktek + mk_l.sks_praktek_lapangan + mk_l.sks_simulasi) total_sks_mk_l,
		(mk_b.sks_tatapmuka + mk_b.sks_praktek + mk_b.sks_praktek_lapangan + mk_b.sks_simulasi) total_sks_mk_b
		");
        $this->db->join('matakuliah mk_l', 'mk_l.mk_id = em.mk_lama', 'inner');
        $this->db->join('matakuliah mk_b', 'mk_b.mk_id = em.mk_baru', 'inner');
        $this->db->join('ekivalensi_kurikulum ek', 'ek.id = em.ekivalensik_id', 'inner');
        $this->db->join('kurikulum kl', 'kl.kurikulum_id = ek.kurikulum_lama', 'inner');
        $this->db->join('kurikulum kb', 'kb.kurikulum_id = ek.kurikulum_baru', 'inner');
        $this->db->join('prodi p', 'p.kode_prodi = ek.kode_prodi', 'inner');
        $this->db->join('fakultas f', 'f.uniqid = p.fakultasId', 'inner');
        $this->db->where('em.id', $id);
        return $this->db->get('ekivalensi_mk em')->row_array();
    }
}
