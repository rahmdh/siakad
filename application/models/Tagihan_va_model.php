<?php
class Tagihan_va_model extends CI_Model
{

	public function insert_va($data)
	{
		return $this->db->insert('h2h_tagihan', $data);
	}

	public function get_mahasiswa($nim)
	{
		$this->db->select('mahasiswa.*, mh.nim, mh.jalur_pendaftaran, mh.jenis_pendaftaran, mh.tgl_masuk_kuliah, mh.mulai_semester, mh.kode_prodi, mh.jenis_pembiayaan, mh.jumlah_biaya_masuk, mh.sks_diakui, mh.asal_pt, mh.asal_prodi, data_wilayah.nm_wil, prodi.nama_prodi, COUNT(periode.periode_id) total_semester,
		bu.ukt');
		$this->db->join('mahasiswa', 'mahasiswa.mahasiswa_id = mh.mahasiswa_id', 'left');
		$this->db->join('mahasiswa_sekolah ms', 'ms.mahasiswa_id = mh.mahasiswa_id', 'left');
		$this->db->join('data_wilayah', 'data_wilayah.id_wil = mahasiswa.kecamatan', 'left');
		$this->db->join('prodi', 'prodi.kode_prodi = mh.kode_prodi');
		$this->db->join('periode', 'periode.semester >= mh.mulai_semester');
		$this->db->join("
			(select * from biaya_ukt bu
			where bu.nim = '$nim'
			order by mulai_semester desc
			LIMIT 1) bu
		", 'bu.nim = mh.nim');
		$this->db->where('mh.nim', $nim);
		return $this->db->get('mahasiswa_histori mh')->row();
	}

	public function get_jenis_bayar($id)
	{
		return $this->db->get_where('jenis_bayar', ['id' => $id])->row();
	}

	public function get_unpaid_va_batch($limit, $offset)
	{
		return $this->db
			->where('bank', 'btn')
			->where('status_bayar', 'unpaid')
			->limit($limit, $offset)
			->get('h2h_tagihan')
			->result();
	}

	public function mark_va_paid($id, $paymentDate)
	{
		$this->db->where('id', $id);
		$this->db->update('h2h_tagihan', [
			'status_bayar' => 'paid',
			'payment_date' => date('Y-m-d H:i:s', strtotime($paymentDate))
		]);
	}

	public function get_by_tagihan_id($tagihan_id)
	{
		return $this->db->get_where('h2h_tagihan', ['tagihan_id' => $tagihan_id])->row();
	}

	public function update_expired($id, $expiredDate)
	{
		$this->db->where('id', $id);
		$this->db->update('h2h_tagihan', [
			'end' => date('Y-m-d H:i:s', strtotime($expiredDate))
		]);
	}

	public function mark_va_deleted($id)
	{
		$this->db->where('id', $id);
		$this->db->update('h2h_tagihan', ['status_bayar' => 'cancelled']);
	}

	public function get_by_va($va_no)
	{
		return $this->db
			->select('h2h_tagihan.id, h2h_tagihan.nim, h2h_tagihan.customer_no, h2h_tagihan.jenis_tagihan, m.nama as virtual_account_name, h2h_tagihan.semester, h2h_tagihan.status_bayar')
			->join('mahasiswa_histori mh', 'mh.nim = h2h_tagihan.nim', 'inner')
			->join('mahasiswa m', 'm.mahasiswa_id = mh.mahasiswa_id', 'inner')
			->where('h2h_tagihan.no_bayar', $va_no)
			->get('h2h_tagihan')
			->row();
	}
}
