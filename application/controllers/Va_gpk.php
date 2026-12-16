<?php
class Va_gpk extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		is_logged_in();
		$this->load->library('Btnapi');
		$this->load->model('Tagihan_va_model');
	}

	public function create_ukt()
	{
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		$data['user'] = akses();
		$nim = $data['user']['username'];
		$mahasiswa = $this->Tagihan_va_model->get_mahasiswa($nim);
		if (!$mahasiswa) {
			show_error("NIM tidak ditemukan di tabel mahasiswa.");
		}

		$jenis_id = $this->input->post('jenis_id');
		$jenis_bayar = $this->Tagihan_va_model->get_jenis_bayar($jenis_id);
		if (!$jenis_bayar) {
			show_error("Jenis bayar tidak ditemukan di tabel jenis_bayar.");
		}

		if ($jenis_bayar->id == 1) {
			$amount = number_format($mahasiswa->ukt, 2, '.', '');
		} else {
			show_error("Belum di set.");
		}

		$periode = $this->input->post('kode_periode');
		$periodeBuat = $this->input->post('periode_buat');

		$tahunMasuk = substr($nim, 0, 2); // ambil 2 digit awal NIM
		$customerNo = '0' . $periode . $tahunMasuk . substr($nim, -4);
		$vaNumber   = $cfg['partnerServiceId'] . substr($customerNo, -14);
		$trxId      = substr($nim, -4) . uniqid() . $periodeBuat;
		$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);
		$expiredDate = date('Y-m-d\T23:59:59+07:00', strtotime('+1 days'));
		$desc   = $this->input->post('description');

		$body = [
			"partnerServiceId" => $cfg['partnerServiceId'],
			"customerNo" => $customerNo,
			"virtualAccountNo" => $vaNumber,
			"virtualAccountName" => $nim . '-' . strtoupper($mahasiswa->nama),
			"trxId" => $trxId,
			"totalAmount" => ["value" => $amount, "currency" => "IDR"],
			"virtualAccountTrxType" => "F",
			"expiredDate" => $expiredDate,
			"additionalInfo" => [
				"description" => $desc,
				"payment" => $jenis_bayar->nama,
				"paymentCode" => $jenis_id,
				"currentAccountNo" => ""
			]
		];

		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
		date_default_timezone_set('Asia/Jakarta');
		$timestamp = date('Y-m-d\TH:i:s+07:00');
		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/create-va", $accessToken, $bodyJson, $timestamp);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $xExternalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/create-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$res = json_decode($response, true);

		if ($res && $res['responseCode'] === "2002700") {
			// Simpan ke DB
			$this->Tagihan_va_model->insert_va([
				'tagihan_id' 	=> $trxId,
				'no_bayar' 		=> $vaNumber,
				'nim' 			=> $nim,
				'semester' 		=> $periode,
				'start'			=> date('Y-m-d H:i:s'),
				'end' 			=> date('Y-m-d H:i:s', strtotime($expiredDate)),
				'urutan'		=> 1,
				'jenis_tagihan' => $jenis_id,
				'total_nominal' => $amount,
				'jenis' 		=> '',
				'status_bayar'	=> 'unpaid',
				'periode_buat' 	=> $periodeBuat,
				'bank' 			=> 'btn',
			]);
			echo "<h3>VA berhasil dibuat</h3>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
		} else {
			echo "<h3>Gagal Create VA</h3><pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
		}
	}

	public function inquiry_va()
	{
		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		$customerNo       	= $this->input->post('customerNo');
		$virtualAccountNo 	= $this->input->post('virtualAccountNo');
		$tagihan_id			= $this->input->post('tagihan_id');

		$body = [
			"partnerServiceId"   => $cfg['partnerServiceId'],
			"customerNo"         => $customerNo,
			"virtualAccountNo"   => $virtualAccountNo,
			"trxId"              => $tagihan_id
		];
		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $cfg['timestamp']);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: {$cfg['timestamp']}",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: {$cfg['xExternalId']}",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/inquiry-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($response, true);

		if (!isset($res['virtualAccountData'])) {
			// Data tidak ditemukan di BTN
			$va_local = $this->Tagihan_va_model->get_by_tagihan_id($tagihan_id);
			if ($va_local) {
				echo "❌ VA ditemukan di database lokal, tapi TIDAK tersedia di BTN.";
			} else {
				echo "❌ Data VA tidak ditemukan di BTN maupun database lokal.";
			}
			return;
		}

		// ✅ Data ditemukan di BTN
		$dataBTN = $res['virtualAccountData'];
		$va_local = $this->Tagihan_va_model->get_by_tagihan_id($tagihan_id);

		if (!$va_local) {
			if ($dataBTN['additionalInfo']['paymentDate'] != null and $dataBTN['additionalInfo']['paidBill'] != null):
				$status = 'paid';
			else:
				$status = 'unpaid';
			endif;

			$this->Tagihan_va_model->insert_va([
				'tagihan_id' 	=> $tagihan_id,
				'no_bayar' 		=> $virtualAccountNo,
				'nim' 			=> trim(explode('-', $dataBTN['virtualAccountName'])[0]),
				'semester' 		=> substr($dataBTN['customerNo'], 1, 5),
				'start'			=> date('Y-m-d H:i:s'),
				'end' 			=> date('Y-m-d H:i:s', strtotime($dataBTN['expiredDate'])),
				'urutan'		=> 1,
				'jenis_tagihan' => $dataBTN['additionalInfo']['paymentCode'],
				'total_nominal' => $dataBTN['totalAmount']['value'],
				'jenis' 		=> '',
				'status_bayar'	=> $status,
				'periode_buat' 	=> substr($dataBTN['trxId'], -5),
				'bank' 			=> 'btn',
			]);

			echo "<p>✅ VA berhasil disinkronkan dari BTN dan disimpan ke database lokal.</p>";
		} else {
			echo "<p>✅ VA sudah tersedia di database lokal dan juga ditemukan di BTN.</p>";
		}

		// Tampilkan hasil lengkap
		echo "<h3>Hasil Inquiry VA</h3>";
		echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
	}


	public function inquiry()
	{
		$this->load->view('admin/module/btn/va_inquiry');
	}

	public function cron_update_va()
	{
		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		if (!$accessToken) {
			log_message('error', '[CRON-VA] Gagal ambil access token');
			return;
		}

		log_message('info', '[CRON-VA] Mulai sinkronisasi inquiry VA (auto-paging)');

		$batch = 100;
		$page = 0;

		while (true) {
			$offset = $page * $batch;
			$pendingVAs = $this->Tagihan_va_model->get_pending_va_batch($batch, $offset);

			if (empty($pendingVAs)) {
				log_message('info', "[CRON-VA] Tidak ada VA pending di page $page, selesai.");
				break;
			}

			log_message('info', "[CRON-VA] Page: $page | Jumlah VA: " . count($pendingVAs));

			foreach ($pendingVAs as $va) {
				try {
					$timestamp = date('Y-m-d\TH:i:s+07:00');
					$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);

					$body = [
						"partnerServiceId"   => $cfg['partnerServiceId'],
						"customerNo"         => $va->customer_no,
						"virtualAccountNo"   => $va->virtual_account_no,
						"trxId"              => $va->trx_id
					];
					$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
					$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $timestamp);

					$headers = [
						"Authorization: Bearer $accessToken",
						"X-PARTNER-ID: {$cfg['partnerId']}",
						"X-TIMESTAMP: $timestamp",
						"X-SIGNATURE: $signature",
						"X-EXTERNAL-ID: $xExternalId",
						"CHANNEL-ID: {$cfg['channelId']}",
						"Origin: {$cfg['origin']}",
						"Content-Type: application/json"
					];

					$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/inquiry-va");
					curl_setopt_array($ch, [
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_POSTFIELDS => $bodyJson,
						CURLOPT_HTTPHEADER => $headers
					]);

					$response = curl_exec($ch);
					curl_close($ch);

					$res = json_decode($response, true);

					if (isset($res['virtualAccountData']['paymentDate']) && $res['virtualAccountData']['paymentDate']) {
						$this->Tagihan_va_model->mark_va_paid($va->id, $res['virtualAccountData']['paymentDate']);
						log_message('info', "[CRON-VA] VA {$va->virtual_account_no} DIBAYAR pada {$res['virtualAccountData']['paymentDate']}");
					} else {
						log_message('debug', "[CRON-VA] VA {$va->virtual_account_no} belum dibayar");
					}
				} catch (Exception $e) {
					log_message('error', "[CRON-VA] ERROR VA {$va->virtual_account_no}: " . $e->getMessage());
				}
			}

			$page++;
		}

		log_message('info', '[CRON-VA] Sinkronisasi VA selesai.');
	}


	public function sync_va($trx_id = null)
	{
		if (!$trx_id) {
			echo "Masukkan trx_id sebagai parameter.";
			return;
		}

		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		$va = $this->Tagihan_va_model->get_by_trx_id($trx_id);
		if (!$va) {
			echo "VA tidak ditemukan di DB lokal.";
			return;
		}

		$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);
		$timestamp = date('Y-m-d\TH:i:s+07:00');
		$body = [
			"partnerServiceId"   => $cfg['partnerServiceId'],
			"customerNo"         => $va->customer_no,
			"virtualAccountNo"   => $va->virtual_account_no,
			"trxId"              => $va->trx_id
		];
		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $timestamp);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $xExternalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/inquiry-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($response, true);

		if (isset($res['virtualAccountData']['paymentDate']) && $res['virtualAccountData']['paymentDate']) {
			$this->Tagihan_va_model->mark_va_paid($va->id, $res['virtualAccountData']['paymentDate']);
			echo "VA berhasil diupdate sebagai DIBAYAR.";
		} else {
			echo "VA belum dibayar atau tidak valid.";
		}
	}

	public function perpanjang_va($trx_id)
	{
		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		if (!$accessToken) {
			echo "Gagal mendapatkan access token.";
			return;
		}

		$va = $this->Tagihan_va_model->get_by_trx_id($trx_id);
		if (!$va) {
			echo "Data VA tidak ditemukan di database lokal.";
			return;
		}

		// Validasi status_bayar dan expired_date
		if ($va->status_bayar != 'pending') {
			echo "VA tidak dapat diperpanjang karena status_bayar-nya bukan 'pending'.";
			return;
		}

		if (strtotime($va->expired_date) > time()) {
			echo "VA masih aktif sampai " . date('d-m-Y H:i', strtotime($va->expired_date)) . ". Belum bisa diperpanjang.";
			return;
		}

		// Siapkan expired baru: hari ini + 1
		$newExpired = date('Y-m-d\T23:59:59+07:00', strtotime('+1 day'));
		$timestamp = date('Y-m-d\TH:i:s+07:00');

		$body = [
			"partnerServiceId" => $cfg['partnerServiceId'],
			"customerNo"       => $va->customer_no,
			"virtualAccountNo" => $va->virtual_account_no,
			"virtualAccountName" => strtoupper($va->virtual_account_name),
			"trxId"            => $va->trx_id,
			"totalAmount" => [
				"value" => number_format($va->amount, 2, '.', ''),
				"currency" => "IDR"
			],
			"virtualAccountTrxType" => "F",
			"expiredDate" => $newExpired,
			"additionalInfo" => [
				"description" => "Perpanjangan VA otomatis",
				"payment" => "TAGIHAN",
				"paymentCode" => "TG" . substr($va->customer_no, -4),
				"currentAccountNo" => "1234567890" // ← Ganti dengan yang valid
			]
		];

		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/update-va", $accessToken, $bodyJson, $timestamp);

		$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);
		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $xExternalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/update-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($response, true);

		if (isset($res['responseCode']) && $res['responseCode'] === "2002800") {
			// Update expired di DB lokal
			$this->Tagihan_va_model->update_expired($va->id, $newExpired);

			echo "<h4>VA berhasil diperpanjang sampai " . date('d-m-Y', strtotime($newExpired)) . "</h4>";
		} else {
			echo "<h4>Gagal perpanjang VA</h4>";
			echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
		}
	}

	public function delete_va($trx_id)
	{
		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		if (!$accessToken) {
			echo "Token BTN gagal didapatkan.";
			return;
		}

		$va = $this->Tagihan_va_model->get_by_trx_id($trx_id);
		if (!$va) {
			echo "Data VA tidak ditemukan.";
			return;
		}

		// Validasi status_bayar dulu
		if ($va->status_bayar != 'pending') {
			echo "VA tidak bisa dihapus karena status_bayar-nya bukan pending.";
			return;
		}

		$timestamp = date('Y-m-d\TH:i:s+07:00');
		$body = [
			"partnerServiceId"   => $cfg['partnerServiceId'],
			"customerNo"         => $va->customer_no,
			"virtualAccountNo"   => $va->virtual_account_no,
			"trxId"              => $va->trx_id
		];
		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/delete-va", $accessToken, $bodyJson, $timestamp);

		$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);
		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $xExternalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/delete-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($response, true);

		if (isset($res['responseCode']) && $res['responseCode'] === "2003100") {
			$this->Tagihan_va_model->mark_va_deleted($va->id);
			echo "<h4>VA berhasil dihapus (dibatalkan)</h4>";
		} else {
			echo "<h4>Gagal menghapus VA</h4>";
			echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
		}
	}


	// REPORT
	public function report_form()
	{
		$this->load->view('admin/module/btn/va_report');
	}


	public function report_va()
	{
		$this->load->model('Tagihan_va_model');
		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		if (!$accessToken) {
			echo "Gagal mendapatkan access token";
			return;
		}

		$startDate = $this->input->post('startDate');
		$endDate   = $this->input->post('endDate');

		date_default_timezone_set('Asia/Jakarta');
		$timestamp = date('Y-m-d\TH:i:s+07:00');
		$body = [
			"partnerServiceId" => $cfg['partnerServiceId'],
			"startDate" => $startDate,
			"endDate"   => $endDate
		];
		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/report", $accessToken, $bodyJson, $timestamp);
		$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $xExternalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/report");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $bodyJson,
			CURLOPT_HTTPHEADER => $headers
		]);

		$response = curl_exec($ch);
		curl_close($ch);

		$res = json_decode($response, true);

		echo "<h3>Laporan Pembayaran VA dari BTN</h3>";

		if (!isset($res['virtualAccountData'])) {
			echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
			return;
		}

		echo "<table border='1' cellpadding='6'>
			<tr>
				<th>VA No</th>
				<th>Customer No</th>
				<th>NIM</th>
				<th>Nama</th>
				<th>Jenis</th>
				<th>Periode</th>
				<th>Payment Date</th>
				<th>Amount</th>
				<th>Status_bayar Lokal</th>
			</tr>";

		foreach ($res['virtualAccountData'] as $row) {
			$va_local = $this->Tagihan_va_model->get_by_va($row['virtualAccountNo']);

			$customerNo = $va_local->customer_no ?? '-';
			$nim        = $va_local->nim ?? '-';
			$jenis      = $va_local->jenis_tagihan ?? '-';
			$periode    = $va_local->kode_periode ?? '-';
			$status_bayar     = $va_local->status_bayar ?? '-';

			// Opsional: auto-update status_bayar paid jika masih pending
			if ($va_local && $va_local->status_bayar === 'pending') {
				$this->Tagihan_va_model->mark_va_paid($va_local->id, $row['paymentDate']);
				$status_bayar = 'paid (auto)';
			}

			echo "<tr>
				<td>{$row['virtualAccountNo']}</td>
				<td>{$customerNo}</td>
				<td>{$nim}</td>
				<td>" . strtoupper($va_local->virtual_account_name ?? '-') . "</td>
				<td>{$jenis}</td>
				<td>{$periode}</td>
				<td>{$row['paymentDate']}</td>
				<td>{$row['amount']}</td>
				<td>{$status_bayar}</td>
			</tr>";
		}

		echo "</table>";
	}
}
