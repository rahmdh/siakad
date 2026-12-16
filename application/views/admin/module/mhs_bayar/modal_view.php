<!-- Jika Tagihan Ada -->
<p>
	Assalamu'alaikum Warrahmatullahi Wabarakatuh<br>
	Berikut kami sampaikan tagihan Anda pada STAIN SULTAN ABDURRAHMAN:
</p>

<div class="row">
	<!-- Bank BSI -->
	<div class="col-6">
		<h3 class="font-weight-bold">Bank BSI</h3>
		Kode Biller: 9149<br>
		No. Pembayaran (VA): <?= $data['no_bayar'] ?><br>
		Tanggal: <?= date_indo(date('Y-m-d', strtotime($data['start']))) ?>, Pukul <?= date('H:i:s', strtotime($data['start'])); ?> WIB<br>
		Kadaluwarsa: <?= date_indo(date('Y-m-d', strtotime($data['end']))) ?>, Pukul <?= date('H:i:s', strtotime($data['end'])); ?> WIB<br>
		Keterangan: Pembayaran UKT Periode <?= $data['semester']; ?><br>
		Total Yang Harus Dibayarkan: <?= rupiah($data['total_nominal'] + 2000); ?>
	</div>

	<!-- Bank BTN -->
	<div class="col-6">
		<h3 class="font-weight-bold">Bank BTN</h3>
		Kode Biller: 9149<br>
		No. Pembayaran (VA): <?= $data['no_bayar_btn'] ?><br>
		Tanggal: <?= date_indo(date('Y-m-d', strtotime($data['start']))) ?>, Pukul <?= date('H:i:s', strtotime($data['start'])); ?> WIB<br>
		Kadaluwarsa: <?= date_indo(date('Y-m-d', strtotime($data['end']))) ?>, Pukul <?= date('H:i:s', strtotime($data['end'])); ?> WIB<br>
		Keterangan: Pembayaran UKT Periode <?= $data['semester']; ?><br>
		Total Yang Harus Dibayarkan: <?= rupiah($data['total_nominal'] ); ?>
	</div>
</div>

<hr>
<h5>PANDUAN/TATA CARA PEMBAYARAN:</h5>
<p>
	<strong>Via ATM</strong><br>
	1. Pilih Menu Pembayaran<br>
	2. Pilih Akademik<br>
	3. Masukkan kode biller dan nomor pembayaran (VA)<br>
	4. Validasi data tagihan<br>
	5. Tekan Benar<br><br>

	<strong>Via Mobile Banking BSI</strong><br>
	1. Pilih Menu Pembayaran<br>
	2. Pilih Akademik<br>
	3. Pilih Nomor Rekening<br>
	4. Masukkan Kode Akademik: 9149 - STAIN SULTAN ABDURRAHMAN<br>
	5. ID Pelanggan: <?= $data['no_bayar'] ?><br>
	6. Nominal: <?= rupiah($data['total_nominal'] + 2000); ?><br><br>

	<strong>Via ATM Bersama / Bank Lain</strong><br>
	1. Pilih menu Transfer<br>
	2. Tujuan: Bank BSI (Kode: 451)<br>
	3. Rekening Tujuan: 9009149<?= $data['no_bayar'] ?><br>
	4. Nominal: Rp <?= rupiah($data['total_nominal'] + 2000); ?><br><br>

	<strong>Catatan:</strong><br>
	- Simpan bukti bayar Anda<br>
	- Tidak melayani Kliring/LLG/RTGS<br>
	- Tidak mendukung: GoPay, OVO, DANA, dll<br>
	- <a href="https://bit.ly/3vASnmm" target="_blank">Panduan Pembayaran</a><br>
	- <a href="https://youtube.com/playlist?list=PLg7FgJBeJw1KVk0OvSp9_glsiXUk3RKA1" target="_blank">Video Panduan</a>
</p>
