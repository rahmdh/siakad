<?php
class Btn_va_model extends CI_Model {

    public function insert_va($data)
    {
        return $this->db->insert('virtual_accounts', $data);
    }

	public function get_mahasiswa($nim)
    {
        $this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, COUNT(periode.periode_id) total_semester');
        $this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
        $this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
        $this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
        $this->db->join('periode', 'periode.semester >= mh.mulai_semester');
        $this->db->where('mh.nim', $nim);
        return $this->db->get('mahasiswa_histori mh')->row();
    }

	public function get_pending_va_batch($limit, $offset)
	{
		return $this->db
			->where('bank', 'BTN')
			->where('status', 'pending')
			->limit($limit, $offset)
			->get('virtual_accounts')
			->result();
	}

	public function mark_va_paid($id, $paymentDate)
	{
		$this->db->where('id', $id);
		$this->db->update('virtual_accounts', [
			'status' => 'paid',
			'payment_date' => date('Y-m-d H:i:s', strtotime($paymentDate))
		]);
	}

	public function get_by_trx_id($trx_id)
	{
		return $this->db->get_where('virtual_accounts', ['trx_id' => $trx_id, 'bank' => 'BTN'])->row();
	}

	public function update_expired($id, $expiredDate)
	{
		$this->db->where('id', $id);
		$this->db->update('virtual_accounts', [
			'expired_date' => date('Y-m-d H:i:s', strtotime($expiredDate))
		]);
	}

	public function mark_va_deleted($id)
	{
		$this->db->where('id', $id);
		$this->db->update('virtual_accounts', ['status' => 'cancelled']);
	}

	public function get_by_va($va_no)
	{
		return $this->db
			->select('virtual_accounts.id, virtual_accounts.nim, virtual_accounts.customer_no, virtual_accounts.jenis_tagihan, m.nama as virtual_account_name, virtual_accounts.kode_periode, virtual_accounts.status')
			->join('mahasiswa_histori mh','mh.nim = virtual_accounts.nim','inner')
			->join('mahasiswa m','m.mahasiswa_id = mh.mahasiswa_id','inner')
			->where('virtual_accounts.virtual_account_no', $va_no)
			->get('virtual_accounts')
			->row();
	}

	
}
