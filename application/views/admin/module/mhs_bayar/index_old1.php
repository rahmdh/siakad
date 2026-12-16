<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>

        <?php if ($cekTagihan > 0) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Informasi dan Tata Cara Pembayaran</h4>
                        <a class="btn btn-primary btn-round ml-auto" href="<?= base_url('mhs_bayar/history'); ?>">
                            <i class="fas fa-eye"></i>
                            Lihat History Pembayaran
                        </a>
                        <a class="btn btn-danger btn-round ml-2" href="#">
                            <?= strtoupper($data['status_bayar']); ?>
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <p>
                        Assalamu'alaikum Warrahmatullahi Wabarakatuh <br>

                        Berikut kami sampaikan tagihan Anda pada STAIN SULTAN ABDURRAHMAN dengan rincian sebagai berikut: <br>
                        <!-- <b> -->
							<div class="row">
								<div class="col-6">
										<h3 class="font-weight-bold">Bank BSI</h3>
										Kode Biller : 9149<br>
										No. Pembayaran (VA) : <?= $data['no_bayar'] ?><br>
										Tanggal: <?= date_indo(date('Y-m-d', strtotime($data['start'])))  . ', Pukul ' . date('H:i:s', strtotime($data['start'])); ?> WIB<br>
										Kadaluwarsa: <?= date_indo(date('Y-m-d', strtotime($data['end'])))  . ', Pukul ' . date('H:i:s', strtotime($data['end'])); ?> WIB<br>
										Keterangan: Pembayaran UKT Periode <?= $data['semester']; ?> <br>
										Total Yang Harus Dibayarkan: <?= rupiah($data['total_nominal'] + 2000); ?><br>

								</div>
								<div class="col-6">
										<h3 class="font-weight-bold">Bank BTN</h3>
										Kode Biller : 9149<br>
										No. Pembayaran (VA) : <?= $data['no_bayar_btn'] ?><br>
										Tanggal: <?= date_indo(date('Y-m-d', strtotime($data['start'])))  . ', Pukul ' . date('H:i:s', strtotime($data['start'])); ?> WIB<br>
										Kadaluwarsa: <?= date_indo(date('Y-m-d', strtotime($data['end'])))  . ', Pukul ' . date('H:i:s', strtotime($data['end'])); ?> WIB<br>
										Keterangan: Pembayaran UKT Periode <?= $data['semester']; ?> <br>
										Total Yang Harus Dibayarkan: <?= rupiah($data['total_nominal'] + 2000); ?><br>
								</div>
							</div>

                        <!-- </b> -->
                    </p>
                    <hr>

                    <h5>PANDUAN/TATA CARA PEMBAYARAN :</h5>
                    <p>
                        Via ATM <br>
                        1. Pilih Menu Pembayaran <br>
                        2. Pilih Akademik <br>
                        4. Masukkan kode biller dan nomor pembayaran (VA)<br>
                        5. Validasi data tagihan<br>
                        6. Tekan benar
                        <br>
                        <br>

                        Via Mobile Banking BSI<br>
                        1. Pilih Menu Pembayaran<br>
                        2. Pilih Akademik<br>
                        3. Pilih Nomor Rekening<br>
                        4. Masukkan Kode/Nama Akademik : 9149 - STAIN SULTAN ABDURRAHMAN<br>
                        5. Masukan ID Pelanggan/Kode Bayar : <?= $data['no_bayar'] ?><br>
                        7. Masukan nominal yg dibayarkan <?= rupiah($data['total_nominal'] + 2000); ?> ( Total Tagihan + Biaya admin Rp 2.000 )<br>
                        8. Tekan tombol Selanjutnya<br>
                        9. Masukan PIN<br>
                        10. Tekan tombol Submit
                        <br>
                        <br>

                        Via Jaringan ATM Bersama, ATM Prima, dan Bank Lain (Pembayaran melalui bank selain BSI baik ATM, m-banking, dan netbanking)
                        <br>
                        1. Pilih menu Transfer<br>
                        2. Pilih tujuan BSI atau kode bank : 451<br>
                        3. Rekening tujuan : 900 9149 <?= $data['no_bayar'] ?><br>
                        4. Masukkan nominal tagihan Rp <?= rupiah($data['total_nominal'] + 2000); ?>
                        <br>
                        <br>
                        <b>
                            Note : <br>
                            • Selalu simpan bukti bayar anda sebagai bukti apabila di sistem tidak terekap pembayaran anda <br>
                            • Tidak melayani jenis transfer atau layanan transfer seperti Kliring/LLG/RTGS/SKN<br>
                            • Saat ini belum mendukung : GoPay, OVO, DANA, Flip, PayTren, FastPay, LinkAja, OctoClick/Mobile, Maybank Mobile & Netbanking<br>
                            • Panduan Pembayaran -> <a href="https://bit.ly/3vASnmm" target="_blank">https://bit.ly/3vASnmm</a> <br>
                            • Video Panduan Pembayaran -> <a href="https://youtube.com/playlist?list=PLg7FgJBeJw1KVk0OvSp9_glsiXUk3RKA1" target="_blank">https://youtube.com/playlist?list=PLg7FgJBeJw1KVk0OvSp9_glsiXUk3RKA1</a> <br>
                        </b>
                    </p>
                </div>
            </div>


        <?php else : ?>

            <?php if ($cekSemesterIni > 0) : ?>

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">Status Pembayaran</h4>
                            <a class="btn btn-primary btn-round ml-auto" href="<?= base_url('mhs_bayar/history'); ?>">
                                <i class="fas fa-eye"></i>
                                Lihat History Pembayaran
                            </a>
                            <a class="btn btn-danger btn-round ml-2" href="#">
                                <?= strtoupper($cekSemesterIni['status_bayar']); ?>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>
                            Halo <?= $user['nama']; ?>, <br>

                            Pembayaran terverifikasi dan sekarang anda sudah bisa untuk melanjutkan proses input KRS dan pembelajaran di semester ini
                            Terima kasih, ya!
                        </p>
                    </div>
                </div>

            <?php else : ?>

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title"><?= $table; ?>
                                <br>
                                <small>*Apabila ada pertanyaan atau keluhan terkait nominal pembayaran bisa langsung menghubungi ke pihak keuangan (Bu Arina Manasikana)</small>
                            </h4>
                            <a class="btn btn-primary btn-round ml-auto" href="<?= base_url('mhs_bayar/history'); ?>">
                                <i class="fas fa-eye"></i>
                                Lihat History Pembayaran
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
						<div class="card card-stats card-round card-danger">
							<div class="card-body">
								<p>Saat ini anda belum membuat tagihan.<br>
									Silahkan buat tagihan dulu pada informasi dibawah ini, jika ada kendala silahkan hubungi bagian keuangan.
								</p>
							</div>
						</div>

						<form action="<?= base_url('va/create'); ?>" method="post">
							<!-- Info Mahasiswa -->
							<div class="row mb-3">
								<div class="col-md-12">
									<strong>NIM:</strong> <span id="nim"><?= $user['username'].' - '.$user['nama'] ?></span>
									<br>
									<strong>Jenis Tagihan:</strong> UKT Semester Genap 2024
									<br>
									<strong>Jumlah Tagihan:</strong> <span class="text-primary font-weight-bold">Rp3.000.000</span>
								</div>
							</div>

							<!-- Pilih Bank -->
							<div class="form-group p-0">
								<label><strong>Pilih Bank untuk Pembayaran:</strong></label>
								<div class="bank-option d-flex align-items-center mb-2">
									<input type="radio" name="bank" id="bank_bsi" value="bsi" checked class="mr-2">
									<label for="bank_bsi" class="mb-0">
										<img src='<?= base_url("assets/admin/img/bank/bsi.png"); ?>' height="15px" alt="">
									</label>
								</div>
								<div class="bank-option d-flex align-items-center">
									<input type="radio" name="bank" id="bank_btn" value="btn" class="mr-2">
									<label for="bank_btn" class="mb-0">
										<img src='<?= base_url("assets/admin/img/bank/btn.png"); ?>' height="15px" alt="">
									</label>
								</div>
							</div>

							<!-- Tombol Submit -->
							<div class="text-right">
								<button class="btn btn-primary">Proses Tagihan</button>
							</div>
							
						</form>

                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
