<?php
class Va_check extends CI_Controller
{

	protected $expectedPartnerId = 'st41n23t-34d4-4729-b209-4w4238429d3j'; // Sesuaikan dengan credential dari BTN

	public function __construct()
	{
		parent::__construct();
		$this->load->library('Btnapi');
		$this->load->model('Tagihan_va_model');
		$this->load->model('M_Tagihan');
		$this->load->model('M_Mahasiswa');
		$this->load->model('M_Jenis_bayar');
		$this->load->library('BtnVaService');
		date_default_timezone_set('Asia/Jakarta');
	}

	public function inquiry()
	{
		$this->load->view('auth/va_check');
	}


	// public function inquiry_va()
	// {
	// 	$this->load->model('Tagihan_va_model');
	// 	$cfg = $this->btnapi->config();
	// 	$accessToken = $this->btnapi->getAccessToken();

	// 	$customerNo       	= $this->input->post('customerNo');
	// 	$virtualAccountNo 	= $this->input->post('virtualAccountNo');
	// 	$tagihan_id			= $this->input->post('tagihan_id');

	// 	$body = [
	// 		"partnerServiceId"   => $cfg['partnerServiceId'],
	// 		"customerNo"         => $customerNo,
	// 		"virtualAccountNo"   => $virtualAccountNo,
	// 		"trxId"              => $tagihan_id
	// 	];
	// 	$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
	// 	$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $cfg['timestamp']);

	// 	$headers = [
	// 		"Authorization: Bearer $accessToken",
	// 		"X-PARTNER-ID: {$cfg['partnerId']}",
	// 		"X-TIMESTAMP: {$cfg['timestamp']}",
	// 		"X-SIGNATURE: $signature",
	// 	    "X-EXTERNAL-ID: VA" . date('YmdHis') . rand(1000, 9999),
	// 		"CHANNEL-ID: {$cfg['channelId']}",
	// 		"Origin: {$cfg['origin']}",
	// 		"Content-Type: application/json"
	// 	];

	// 	$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/inquiry-va");
	// 	curl_setopt_array($ch, [
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_POST => true,
	// 		CURLOPT_POSTFIELDS => $bodyJson,
	// 		CURLOPT_HTTPHEADER => $headers
	// 	]);

	// 	$response = curl_exec($ch);
	// 	curl_close($ch);

	// 	$res = json_decode($response, true);

	// 	if (!isset($res['virtualAccountData'])) {
	// 		// Data tidak ditemukan di BTN
	// 		$va_local = $this->Tagihan_va_model->get_by_tagihan_id($tagihan_id);
	// 		if ($va_local) {
	// 			echo "❌ VA ditemukan di database lokal, tapi TIDAK tersedia di BTN.";
	// 		} else {
	// 			echo "❌ Data VA tidak ditemukan di BTN maupun database lokal.";
	// 		}
	// 		return;
	// 	}

	// 	// ✅ Data ditemukan di BTN
	// 	$dataBTN = $res['virtualAccountData'];
	// 	$va_local = $this->Tagihan_va_model->get_by_tagihan_id($tagihan_id);

	// 	if (!$va_local) {
	// 		if ($dataBTN['additionalInfo']['paymentDate'] != null and $dataBTN['additionalInfo']['paidBill'] != null):
	// 			$status = 'paid';
	// 		else:
	// 			$status = 'unpaid';
	// 		endif;

	// 		$this->Tagihan_va_model->insert_va([
	// 			'tagihan_id' 	=> $tagihan_id,
	// 			'no_bayar_btn'	=> $virtualAccountNo,
	// 			'nim' 			=> trim(explode('-', $dataBTN['virtualAccountName'])[0]),
	// 			'semester' 		=> substr($dataBTN['customerNo'], 1, 5),
	// 			'start'			=> date('Y-m-d H:i:s'),
	// 			'end' 			=> date('Y-m-d H:i:s', strtotime($dataBTN['expiredDate'])),
	// 			'urutan'		=> 1,
	// 			'jenis_tagihan' => $dataBTN['additionalInfo']['paymentCode'],
	// 			'total_nominal' => $dataBTN['totalAmount']['value'],
	// 			'jenis' 		=> '',
	// 			'status_bayar'	=> $status,
	// 			'periode_buat' 	=> substr($dataBTN['trxId'], -5),
	// 			'bank' 			=> 'btn',
	// 		]);

	// 		echo "<p>✅ VA berhasil disinkronkan dari BTN dan disimpan ke database lokal.</p>";
	// 	} else {
	// 		echo "<p>✅ VA sudah tersedia di database lokal dan juga ditemukan di BTN.</p>";
	// 	}

	// 	// Tampilkan hasil lengkap
	// 	echo "<h3>Hasil Inquiry VA</h3>";
	// 	echo "<pre>" . json_encode($res, JSON_PRETTY_PRINT) . "</pre>";
	// }


	public function inquiry_va_fix()
	{
		// $captcha = $this->recaptcha->verify();
		// if (!$captcha['success']) {
		// 	echo "<div class='alert alert-danger'>{$captcha['message']}</div>";
		// 	return;
		// }

		// Ambil inputan nomor VA
		$virtualAccountNo = $this->input->post('virtualAccountNo');
		if (!preg_match('/^\d{10,}$/', $virtualAccountNo)) {
			echo "<div class='alert alert-warning'>Format nomor VA tidak valid.</div>";
			return;
		}

		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();


		// Cek data VA di database lokal berdasarkan no_bayar_btn
		$va_locals = $this->M_Tagihan->get_by_va_number($virtualAccountNo);

		// Jika tidak ada data di database lokal, tampilkan pesan error
		if (empty($va_locals)) {
			echo "<div class='alert alert-danger'>❌ Data VA tidak ditemukan di database lokal.</div>";
			return;
		}

		// Menampilkan data VA yang ada di database lokal
		// echo "<h3>Data VA yang ditemukan di database lokal:</h3>";
		// echo "<pre>" . json_encode($va_locals, JSON_PRETTY_PRINT) . "</pre>";

		$totalData = count($va_locals);
		echo "<div class='alert alert-info'>🔎 Total VA ditemukan: <strong>$totalData</strong></div>";


		foreach ($va_locals as $row) {
			// Request untuk inquiry VA di BTN
			$body = [
				"partnerServiceId"   => $cfg['partnerServiceId'],
				"customerNo"         => $row['customer_no'],
				"virtualAccountNo"   => $row['no_bayar_btn'] ?? 0,
				"trxId"              => $row['tagihan_id']
			];

			$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);
			$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $cfg['timestamp']);

			$headers = [
				"Authorization: Bearer $accessToken",
				"X-PARTNER-ID: {$cfg['partnerId']}",
				"X-TIMESTAMP: {$cfg['timestamp']}",
				"X-SIGNATURE: $signature",
				"X-EXTERNAL-ID: VA" . date('YmdHis') . rand(1000, 9999),
				"CHANNEL-ID: {$cfg['channelId']}",
				"Origin: {$cfg['origin']}",
				"Content-Type: application/json"
			];

			$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/inquiry-va");
			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST => true,
				CURLOPT_POSTFIELDS => $bodyJson,
				CURLOPT_HTTPHEADER => $headers
			]);
			$response = curl_exec($ch);
			curl_close($ch);

			$res = json_decode($response, true);


			echo "<div class='card text-light bg-dark border-secondary mb-4'>";
			echo "<div class='card-body'>";

			echo "<h5 class='card-title'>Nomor VA BSI: <strong>{$row['no_bayar']}</strong></h5>";
			echo "<h5 class='card-title'>Nomor VA BTN: <strong>{$row['no_bayar_btn']}</strong></h5>";
			echo "<p class='mb-1'>Nama: <strong>{$row['virtual_account_name']}</strong></p>";
			echo "<p class='mb-1'>Jenis Tagihan: <strong>{$row['jenis_bayar']}</strong></p>";
			echo "<p class='mb-1'>Periode: <strong>{$row['semester']}</strong></p>";
			echo "<p class='mb-1'>Berlaku Hingga (Expired): {$row['end']}</p>";

			if ($row['status_bayar'] == 'paid' and $row['payment_bank'] == 'bsi') {
				$status_bayar = 'Paid';
				$paymentDate = date('Y-m-d H:i:s', strtotime(($row['payment_date'] ?? '')));
				$bank = 'Bank BSI';
			} else {
				if (!isset($res['virtualAccountData'])) {
					echo "<div class='alert alert-warning mt-2'>❌ VA tidak ditemukan di Bank BTN. Silakan hubungi bagian keuangan.</div>";
					echo "</div></div>";
					continue;
				}

				$dataBTN = $res['virtualAccountData'];
				if (!empty($dataBTN['additionalInfo']['paymentDate'])) {
					$status_bayar = 'Paid';
					$paymentDate = date('Y-m-d H:i:s', strtotime($dataBTN['additionalInfo']['paymentDate']));
					$bank = 'Bank BTN';

					$updateData = [
						'status_bayar' => 'paid',
						'payment_date' => $paymentDate,
						'amount_paid' => $dataBTN['paidAmount']['value'] ?? 0,
						'payment_bank' => 'btn',
					];
					$this->M_Tagihan->update_by_id($row['tagihan_id'], $updateData);
				} else {
					$status_bayar = $row['status_bayar'];
					$paymentDate = '-';
					$bank = '-';
				}
			}

			echo "<p class='mb-1'>Status Pembayaran: <span class='badge bg-" . ($status_bayar == 'Paid' ? "success" : "secondary") . "'>$status_bayar</span> || $paymentDate via $bank</p>";

			echo "<hr class='bg-secondary'>";

			echo "</div></div>";
		}
	}


	// public function cron_inquiry_va()
	// {
	// 	$secret_key = $this->config->item('cron_va_secret_key');

	// 	if (is_cli()) {
	// 		$key = $this->input->server('argv')[3] ?? ''; // argumen ke-3 = secret_key
	// 	} else {
	// 		$key = $this->input->get('key');
	// 	}

	// 	if ($key != $secret_key) {
	// 		show_404();
	// 		return;
	// 	}

	// 	echo date('Y-m-d H:i:s') . " - CRON Inquiry VA istirahat sementara.\n";
	// 	exit();

	// 	$cfg = $this->btnapi->config();
	// 	$accessToken = $this->btnapi->getAccessToken();

	// 	if (!$accessToken) {
	// 		log_message('error', 'CRON Inquiry VA: Gagal mendapatkan Access Token dari BTN.');
	// 		echo "ERROR: Gagal mendapatkan Access Token.\n";
	// 		return; // stop cron
	// 	}

	// 	// Ambil semua tagihan unpaid yg sudah punya VA
	// 	$tagihan_list = $this->db->where('status_bayar', 'unpaid')
	// 		->where('no_bayar_btn IS NOT NULL')
	// 		->get('h2h_tagihan')
	// 		->result();

	// 	if (empty($tagihan_list)) {
	// 		log_message('info', 'CRON Inquiry VA: Tidak ada tagihan unpaid untuk diproses.');
	// 		echo "Tidak ada tagihan unpaid.\n";
	// 		return;
	// 	}

	// 	foreach ($tagihan_list as $tagihan) {
	// 		// echo "$tagihan->no_bayar_btn.\n";

	// 		$customerNo       = $tagihan->customer_no;
	// 		$virtualAccountNo = $tagihan->no_bayar_btn;
	// 		$trxId            = $tagihan->tagihan_id;

	// 		// Build request body
	// 		$timestamp = date('Y-m-d\TH:i:s+07:00');
	// 		$body = [
	// 			"partnerServiceId"    => $cfg['partnerServiceId'],
	// 			"customerNo"          => $customerNo,
	// 			"virtualAccountNo"    => $virtualAccountNo,
	// 			"trxId"               => $trxId
	// 		];
	// 		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

	// 		$signature = $this->btnapi->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $bodyJson, $timestamp);
	// 		// $xid = 'VA' . substr(md5($trxId . microtime()), 0, 14);

	// 		$headers = [
	// 			"Authorization: Bearer $accessToken",
	// 			"X-PARTNER-ID: {$cfg['partnerId']}",
	// 			"X-TIMESTAMP: $timestamp",
	// 			"X-SIGNATURE: $signature",
	// 			"X-EXTERNAL-ID: VA" . date('YmdHis') . rand(1000, 9999),
	// 			// "X-EXTERNAL-ID: VA{$trxId}_" . date('YmdHis') . rand(100, 999),
	// 			// "X-EXTERNAL-ID: VA{$trxId}" . uniqid(),
	// 			// "X-EXTERNAL-ID: $xid",
	// 			"CHANNEL-ID: {$cfg['channelId']}",
	// 			"Origin: {$cfg['origin']}",
	// 			"Content-Type: application/json"
	// 		];

	// 		// CURL Inquiry VA
	// 		$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/inquiry-va");
	// 		curl_setopt_array($ch, [
	// 			CURLOPT_RETURNTRANSFER => true,
	// 			CURLOPT_POST => true,
	// 			CURLOPT_POSTFIELDS => $bodyJson,
	// 			CURLOPT_HTTPHEADER => $headers
	// 		]);

	// 		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false); // biar kita tahu kalau kena 302

	// 		$response = curl_exec($ch);

	// 		if ($response === false) {
	// 			$err = curl_error($ch);
	// 			log_message('error', "CRON Inquiry VA: cURL error untuk tagihan ID $trxId → $err");
	// 			curl_close($ch);
	// 			continue;
	// 		}

	// 		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	// 		curl_close($ch);

	// 		$res = json_decode($response, true);

	// 		if (!is_array($res)) {

	// 			if ($http_code == 302) {
	// 				log_message('error', "tagihan ID $trxId: BTN API mengembalikan 302 Redirect. Kemungkinan besar Access Token invalid atau expired. : $response");
	// 				continue;
	// 			} else {
	// 				log_message('error', "CRON Inquiry VA: Response tidak valid untuk tagihan ID $trxId → HTTP $http_code: $response");
	// 			}

	// 			continue;
	// 		}

	// 		// Log response (optional, supaya ada trace)
	// 		// 			log_message('error', 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → Response: ' . json_encode($res));
	// 		// log_message('error', "CRON Inquiry VA: Tagihan ID $trxId\nHeaders:\n" . implode("\n", $headers));
	// 		// log_message('error', 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → Headers: ' . implode(', ', $headers));


	// 		// echo 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → Response: ' . json_encode($res) . "\n";

	// 		// Cek apakah data VA ditemukan
	// 		if (!isset($res['virtualAccountData']) || empty($res['virtualAccountData'])) {
	// 			log_message('error', 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → VA tidak ditemukan di BTN.');
	// 			continue; // Skip ke tagihan berikutnya
	// 		}

	// 		$dataBTN = $res['virtualAccountData'];
	// 		$paidBill = floatval($dataBTN['additionalInfo']['paidBill'] ?? 0);
	// 		$paymentDateRaw = $dataBTN['additionalInfo']['paymentDate'] ?? '';

	// 		if ($paidBill > 0 && !empty($paymentDateRaw)) {
	// 			$tanggalBayar = date('Y-m-d H:i:s', strtotime($paymentDateRaw));
	// 			$updateData = [
	// 				'status_bayar'  => 'paid',
	// 				'payment_bank'  => 'btn',
	// 				'payment_date'  => $tanggalBayar,
	// 				'amount_paid'   => number_format($paidBill, 2, '.', '')
	// 			];

	// 			$this->M_Tagihan->update_by_id($tagihan->tagihan_id, $updateData);

	// 			log_message('info', 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → Status updated to PAID at ' . $tanggalBayar);
	// 		} else {
	// 			log_message('info', 'CRON Inquiry VA: Tagihan ID ' . $trxId . ' → Belum dibayar.');
	// 		}

	// 		// Sleep sejenak untuk jaga-jaga rate limit (optional)
	// 		// 			usleep(400000); // 200ms
	// 		sleep(3);
	// 	}

	// 	echo date('Y-m-d H:i:s') . " - CRON Inquiry VA selesai.\n";
	// }

	public function cron_inquiry_va()
	{
		// 			echo date('Y-m-d H:i:s') . " - CRON Inquiry VA istirahat sementara.\n";
		// 			exit();

		// =====================================================
		// 1️⃣ VALIDASI SECRET KEY (TIDAK DIUBAH)
		// =====================================================
		$secret_key = $this->config->item('cron_va_secret_key');

		if (is_cli()) {
			$key = $this->input->server('argv')[3] ?? '';
		} else {
			$key = $this->input->get('key');
		}

		if ($key != $secret_key) {
			show_404();
			return;
		}

		// =====================================================
		// ⏸️ BTN API COOLDOWN CHECK
		// =====================================================
		$cooldownFile = '/tmp/btn_api_cooldown.json';

		if (file_exists($cooldownFile)) {
			$data = json_decode(file_get_contents($cooldownFile), true);

			if (isset($data['until']) && time() < $data['until']) {
				log_message(
					'warning',
					'CRON Inquiry VA: BTN API cooldown aktif sampai ' .
						date('Y-m-d H:i:s', $data['until'])
				);
				return; // ⛔ STOP CRON
			}
		}


		// =====================================================
		// 2️⃣ CRON LOCK (ANTI OVERLAP)
		// =====================================================
		// $lockFile = '/tmp/cron_inquiry_va.lock';
		// if (file_exists($lockFile)) {
		// 	log_message('info', 'CRON Inquiry VA: Masih berjalan, skip.');
		// 	return;
		// }
		// file_put_contents($lockFile, getmypid());

		$lockFile = '/tmp/cron_inquiry_va.lock';
		// ===============================
		// AUTO RELEASE LOCK JIKA STUCK
		// ===============================
		if (file_exists($lockFile) && (time() - filemtime($lockFile)) > 900) {
			unlink($lockFile); // lock lebih dari 15 menit
			log_message('warning', 'CRON Inquiry VA: Lock lama dilepas (TTL exceeded)');
		}
		// ===============================
		// NORMAL LOCK CHECK
		// ===============================
		if (file_exists($lockFile)) {
			log_message('info', 'CRON Inquiry VA: Masih berjalan, skip.');
			return;
		}
		// ===============================
		// CREATE LOCK
		// ===============================
		// 		file_put_contents($lockFile, getmypid());
		file_put_contents($lockFile, getmypid(), LOCK_EX);


		try {

			// =================================================
			// 3️⃣ CONFIG & TOKEN
			// =================================================
			$cfg = $this->btnapi->config();
			$accessToken = $this->btnapi->getAccessToken();

			// 			if (!$accessToken) {
			// 				log_message('error', 'CRON Inquiry VA: Gagal mendapatkan Access Token dari BTN.');
			// 				return;
			// 			}

			if (!$accessToken) {
				// ⏸️ Aktifkan cooldown 20 menit
				file_put_contents(
					'/tmp/btn_api_cooldown.json',
					json_encode([
						'until' => time() + (21 * 60) // 20 menit
					])
				);

				log_message(
					'error',
					'CRON Inquiry VA: Gagal mendapatkan Access Token dari BTN. ' .
						'Cron diistirahatkan 20 menit.'
				);

				return; // ⛔ STOP CRON
			}


			// =================================================
			// 4️⃣ AMBIL DATA (DIBATASI + LAST_INQUIRY)
			// =================================================
			$limit = 10; // ⬅️ AMAN UNTUK BANK

			$tagihan_list = $this->db
				->where('status_bayar', 'unpaid')
				->where('no_bayar_btn IS NOT NULL')
				->where('(need_va_sync = 1 OR last_inquiry_at IS NULL OR last_inquiry_at < NOW() - INTERVAL 30 MINUTE)', null, false)
				->order_by('last_inquiry_at IS NULL DESC, last_inquiry_at ASC', '', false)
				->limit($limit)
				->get('h2h_tagihan')
				->result();

			// $id = 14922; // ⬅️ ganti dengan 1 tagihan valid

			// $tagihan_list = $this->db
			// 	->where('id', $id)
			// 	->get('h2h_tagihan')
			// 	->result();

			if (empty($tagihan_list)) {
				log_message('info', 'CRON Inquiry VA: Tidak ada tagihan unpaid.');
				return;
			}

			// =================================================
			// 5️⃣ LOOP INQUIRY VA (RATE LIMITED)
			// =================================================
			foreach ($tagihan_list as $i => $tagihan) {

				$customerNo       = $tagihan->customer_no;
				$virtualAccountNo = $tagihan->no_bayar_btn;
				$trxId            = $tagihan->tagihan_id;

				$timestamp = date('Y-m-d\TH:i:s+07:00');
				$body = [
					"partnerServiceId" => $cfg['partnerServiceId'],
					"customerNo"       => $customerNo,
					"virtualAccountNo" => $virtualAccountNo,
					"trxId"            => $trxId
				];
				$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

				$signature = $this->btnapi->generateSignature(
					"POST",
					"/snap/v1/transfer-va/inquiry-va",
					$accessToken,
					$bodyJson,
					$timestamp
				);

				$headers = [
					"Authorization: Bearer $accessToken",
					"X-PARTNER-ID: {$cfg['partnerId']}",
					"X-TIMESTAMP: $timestamp",
					"X-SIGNATURE: $signature",
					"X-EXTERNAL-ID: VA" . date('YmdHis') . rand(1000, 9999),
					"CHANNEL-ID: {$cfg['channelId']}",
					"Origin: {$cfg['origin']}",
					"Content-Type: application/json"
				];

				$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/inquiry-va");
				curl_setopt_array($ch, [
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_POST           => true,
					CURLOPT_POSTFIELDS     => $bodyJson,
					CURLOPT_HTTPHEADER     => $headers,
					CURLOPT_FOLLOWLOCATION => false,
					CURLOPT_TIMEOUT        => 30
				]);

				$response  = curl_exec($ch);
				$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
				curl_close($ch);

				// ===============================
				// ERROR CURL
				// ===============================
				if ($response === false) {
					log_message('error', "CRON Inquiry VA: cURL error tagihan $trxId");
					continue;
				}

				$res = json_decode($response, true);

				if (!is_array($res)) {
					log_message('error', "CRON Inquiry VA: HTTP $http_code tagihan $trxId → $response");

					file_put_contents(
						'/tmp/btn_api_cooldown.json',
						json_encode([
							'until' => time() + (21 * 60) // 10 menit
						])
					);

					log_message(
						'error',
						'CRON Inquiry VA: Gagal mendapatkan response dari BTN. ' .
							'Cron diistirahatkan 10 menit.'
					);

					continue;
				}

				// ============================================
				// 🟢 TOKEN BERHASIL → BERSIHKAN COOLDOWN
				// ============================================
				$cooldownFile = '/tmp/btn_api_cooldown.json';
				if (file_exists($cooldownFile)) {
					unlink($cooldownFile);
				}

				// ===============================
				// JIKA SYNC BUTUH UPDATE
				// ===============================
				if ($tagihan->need_va_sync == 1) {

					// 1️⃣ Coba UPDATE VA (expired date, amount, dll)
					$updated = $this->btnvaservice->updateVA($tagihan);

					if (!$updated) {
						// 2️⃣ Jika gagal & invalid VA → CREATE
						$this->btnvaservice->createVA($tagihan);
					}

					// 3️⃣ Tandai sudah sinkron
					$this->db->where('tagihan_id', $trxId)
						->update('h2h_tagihan', [
							'last_inquiry_at' => date('Y-m-d H:i:s'),
							'need_va_sync' => 0,
							'va_status'    => 'registered'
						]);

					continue; // jangan lanjut ke inquiry bayar
				}

				// ===============================
				// HANDLE VA BELUM TERDAFTAR
				// ===============================
				if (
					isset($res['responseCode']) &&
					$res['responseCode'] === '4043011'
				) {
					log_message(
						'info',
						"CRON Inquiry VA: VA belum terdaftar untuk tagihan $trxId, trigger CREATE VA"
					);

					// Panggil fungsi create VA
					$created = $this->btnvaservice->createVA($tagihan);

					$this->db->where('tagihan_id', $trxId)
						->update('h2h_tagihan', [
							'last_inquiry_at' => date('Y-m-d H:i:s'),
							'va_status' => $created ? 'registered' : 'failed'
						]);

					continue; // jangan lanjut ke paid logic
				}

				// echo "====== DEBUG TAGIHAN ======\n";
				// echo "Tagihan ID     : $trxId\n";
				// echo "Customer No    : $customerNo\n";
				// echo "VA Number      : $virtualAccountNo\n";
				// echo "HTTP Code      : $http_code\n";
				// echo "Response BTN   : $response\n";
				// echo "===========================\n";

				// echo "REQUEST BODY:\n$bodyJson\n";
				// echo "TIMESTAMP   : $timestamp\n";
				// echo "SIGNATURE   : $signature\n";

				// ===============================
				// PROSES RESPONSE
				// ===============================
				if (!isset($res['virtualAccountData'])) {
					log_message('info', "CRON Inquiry VA: Tagihan $trxId belum dibayar.");
					continue;
				}

				$dataBTN = $res['virtualAccountData'];
				$paidBill = floatval($dataBTN['additionalInfo']['paidBill'] ?? 0);
				$paymentDateRaw = $dataBTN['additionalInfo']['paymentDate'] ?? '';

				if ($paidBill > 0 && !empty($paymentDateRaw)) {
					$tanggalBayar = date('Y-m-d H:i:s', strtotime($paymentDateRaw));

					$this->M_Tagihan->update_by_id($trxId, [
						'status_bayar' => 'paid',
						'payment_bank' => 'btn',
						'payment_date' => $tanggalBayar,
						'amount_paid'  => number_format($paidBill, 2, '.', '')
					]);

					log_message('info', "CRON Inquiry VA: Tagihan $trxId PAID.");
				}

				// ===============================
				// UPDATE LAST INQUIRY (WAJIB)
				// ===============================
				$this->db->where('tagihan_id', $trxId)
					->update('h2h_tagihan', [
						'last_inquiry_at' => date('Y-m-d H:i:s')
					]);

				// ===============================
				// RATE LIMIT SEHAT
				// ===============================
				usleep(500000); // 300ms antar request
				if (($i + 1) % 5 === 0) {
					sleep(5); // jeda batch
				}
			}

			log_message('info', 'CRON Inquiry VA selesai.');
		} finally {
			// =================================================
			// 6️⃣ LEPAS LOCK
			// =================================================
			if (file_exists($lockFile)) {
				unlink($lockFile);
			}
		}

		echo date('Y-m-d H:i:s') . " - CRON Inquiry VA selesai.\n";
	}

	// private function create_va_btn($tagihan)
	// {
	// 	$cfg = $this->btnapi->config();
	// 	$accessToken = $this->btnapi->getAccessToken();

	// 	if (!$accessToken) {
	// 		log_message('error', 'CREATE VA BTN: Gagal ambil access token');
	// 		return false;
	// 	}

	// 	date_default_timezone_set('Asia/Jakarta');
	// 	$timestamp = date('Y-m-d\TH:i:s+07:00');
	// 	$expired   = date('Y-m-d\T23:59:59+07:00', strtotime('+30 days'));

	// 	// ===============================
	// 	// DATA DASAR
	// 	// ===============================
	// 	$customerNo       = $tagihan->customer_no;
	// 	$virtualAccountNo = $tagihan->no_bayar_btn;
	// 	$trxId            = $tagihan->tagihan_id;

	// 	$mahasiswa   = $this->M_Mahasiswa->getByNim($tagihan->nim);
	// 	$jenis_bayar = $this->M_Jenis_bayar->getById($tagihan->jenis_tagihan);

	// 	// OPTIONAL (jika ada relasi)
	// 	$namaMahasiswa = $mahasiswa['nama'] ?? 'MAHASISWA';
	// 	$totalNominal  = number_format($tagihan->total_nominal, 2, '.', '');

	// 	// ===============================
	// 	// BUILD REQUEST BODY (BTN FORMAT)
	// 	// ===============================
	// 	$body = [
	// 		"partnerServiceId"      => $cfg['partnerServiceId'],
	// 		"customerNo"            => $customerNo,
	// 		"virtualAccountNo"      => $virtualAccountNo,
	// 		"virtualAccountName"    => $customerNo . ' - ' . strtoupper($namaMahasiswa),
	// 		"trxId"                 => $trxId,
	// 		"totalAmount" => [
	// 			"value"    => $totalNominal,
	// 			"currency" => "IDR"
	// 		],
	// 		"virtualAccountTrxType" => "F",
	// 		"expiredDate"           => $expired,
	// 		"additionalInfo" => [
	// 			"description"        => $tagihan->keterangan ?? 'TAGIHAN',
	// 			"payment"            => $jenis_bayar['nama'] ?? '',
	// 			"paymentCode"        => $tagihan->jenis_tagihan ?? '',
	// 			"currentAccountNo"   => ""
	// 		]
	// 	];

	// 	$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

	// 	// ===============================
	// 	// SIGNATURE
	// 	// ===============================
	// 	$signature = $this->btnapi->generateSignature(
	// 		"POST",
	// 		"/snap/v1/transfer-va/create-va",
	// 		$accessToken,
	// 		$bodyJson,
	// 		$timestamp
	// 	);

	// 	$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);

	// 	$headers = [
	// 		"Authorization: Bearer $accessToken",
	// 		"X-PARTNER-ID: {$cfg['partnerId']}",
	// 		"X-TIMESTAMP: $timestamp",
	// 		"X-SIGNATURE: $signature",
	// 		"X-EXTERNAL-ID: $xExternalId",
	// 		"CHANNEL-ID: {$cfg['channelId']}",
	// 		"Origin: {$cfg['origin']}",
	// 		"Content-Type: application/json"
	// 	];

	// 	// ===============================
	// 	// CURL CREATE VA
	// 	// ===============================
	// 	$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/create-va");
	// 	curl_setopt_array($ch, [
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_POST           => true,
	// 		CURLOPT_POSTFIELDS     => $bodyJson,
	// 		CURLOPT_HTTPHEADER     => $headers,
	// 		CURLOPT_TIMEOUT        => 30
	// 	]);

	// 	$response  = curl_exec($ch);
	// 	$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	// 	curl_close($ch);

	// 	$res = json_decode($response, true);

	// 	// ===============================
	// 	// VALIDASI RESPONSE BTN
	// 	// ===============================
	// 	if (
	// 		!is_array($res) ||
	// 		!isset($res['responseCode']) ||
	// 		$res['responseCode'] !== '2002700'
	// 	) {
	// 		log_message(
	// 			'error',
	// 			"CREATE VA BTN GAGAL | Tagihan $trxId | HTTP $http_code | Respon: $response"
	// 		);
	// 		return false;
	// 	}

	// 	log_message('info', "CREATE VA BTN SUKSES | Tagihan $trxId | VA $virtualAccountNo");

	// 	return true;
	// }

	// private function update_va_btn($tagihan)
	// {
	// 	$cfg = $this->btnapi->config();
	// 	$accessToken = $this->btnapi->getAccessToken();

	// 	if (!$accessToken) {
	// 		log_message('error', 'UPDATE VA BTN: Gagal ambil access token');
	// 		return false;
	// 	}

	// 	date_default_timezone_set('Asia/Jakarta');
	// 	$timestamp   = date('Y-m-d\TH:i:s+07:00');
	// 	$expiredDate = date(
	// 		'Y-m-d\T23:59:59+07:00',
	// 		strtotime($tagihan->end ?? '+30 days')
	// 	);

	// 	// ===============================
	// 	// DATA DASAR TAGIHAN
	// 	// ===============================
	// 	$customerNo       = $tagihan->customer_no;
	// 	$virtualAccountNo = $tagihan->no_bayar_btn;
	// 	$trxId            = $tagihan->tagihan_id;
	// 	$totalNominal     = number_format($tagihan->total_tagihan, 2, '.', '');

	// 	$mahasiswa   = $this->M_Mahasiswa->getByNim($tagihan->nim);
	// 	$jenis_bayar = $this->M_Jenis_bayar->getById($tagihan->jenis_tagihan);
	// 	$namaMahasiswa = $mahasiswa['nama'] ?? 'MAHASISWA';

	// 	// ===============================
	// 	// BUILD BODY UPDATE VA (BTN)
	// 	// ===============================
	// 	$body = [
	// 		"partnerServiceId"      => $cfg['partnerServiceId'],
	// 		"customerNo"            => $customerNo,
	// 		"virtualAccountNo"      => $virtualAccountNo,
	// 		"virtualAccountName"    => $customerNo . ' - ' . strtoupper($namaMahasiswa),
	// 		"trxId"                 => $trxId,
	// 		"totalAmount" => [
	// 			"value"    => $totalNominal,
	// 			"currency" => "IDR"
	// 		],
	// 		"virtualAccountTrxType" => "F",
	// 		"expiredDate"           => $expiredDate,
	// 		"additionalInfo" => [
	// 			"description"       => $tagihan->keterangan ?? 'TAGIHAN',
	// 			"payment"           => $jenis_bayar['nama'] ?? '',
	// 			"paymentCode"       => $tagihan->jenis_tagihan ?? '',
	// 			"currentAccountNo"  => ""
	// 		]
	// 	];

	// 	$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

	// 	// ===============================
	// 	// SIGNATURE
	// 	// ===============================
	// 	$signature = $this->btnapi->generateSignature(
	// 		"POST",
	// 		"/snap/v1/transfer-va/update-va",
	// 		$accessToken,
	// 		$bodyJson,
	// 		$timestamp
	// 	);

	// 	$xExternalId = "VA" . date('YmdHis') . rand(1000, 9999);

	// 	$headers = [
	// 		"Authorization: Bearer $accessToken",
	// 		"X-PARTNER-ID: {$cfg['partnerId']}",
	// 		"X-TIMESTAMP: $timestamp",
	// 		"X-SIGNATURE: $signature",
	// 		"X-EXTERNAL-ID: $xExternalId",
	// 		"CHANNEL-ID: {$cfg['channelId']}",
	// 		"Origin: {$cfg['origin']}",
	// 		"Content-Type: application/json"
	// 	];

	// 	// ===============================
	// 	// CURL UPDATE VA
	// 	// ===============================
	// 	$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/update-va");
	// 	curl_setopt_array($ch, [
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_POST           => true,
	// 		CURLOPT_POSTFIELDS     => $bodyJson,
	// 		CURLOPT_HTTPHEADER     => $headers,
	// 		CURLOPT_TIMEOUT        => 30
	// 	]);

	// 	$response  = curl_exec($ch);
	// 	$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	// 	curl_close($ch);

	// 	$res = json_decode($response, true);

	// 	// ===============================
	// 	// VALIDASI RESPONSE
	// 	// ===============================
	// 	if ($httpCode === 200 || $httpCode === 204) {
	// 		log_message(
	// 			'info',
	// 			"UPDATE VA BTN SUKSES | Tagihan $trxId | VA $virtualAccountNo"
	// 		);
	// 		return true;
	// 	}

	// 	// VA tidak valid → trigger CREATE di level cron
	// 	if (
	// 		isset($res['responseCode']) &&
	// 		$res['responseCode'] === '4043011'
	// 	) {
	// 		log_message(
	// 			'info',
	// 			"UPDATE VA BTN: VA invalid | Tagihan $trxId"
	// 		);
	// 		return false;
	// 	}

	// 	// Error lain
	// 	log_message(
	// 		'error',
	// 		"UPDATE VA BTN GAGAL | Tagihan $trxId | HTTP $httpCode | Respon: $response"
	// 	);

	// 	return false;
	// }


	public function test_inquiry_va_batch()
	{
		// Ambil secret key dari config
		$secret_key = $this->config->item('cron_va_secret_key');

		// Ambil key dari parameter (CLI atau HTTP GET)
		if (is_cli()) {
			$key = $this->input->server('argv')[3] ?? '';
		} else {
			$key = $this->input->get('key');
		}

		// Validasi key
		if ($key != $secret_key) {
			show_404();
			return;
		}

		echo date('Y-m-d H:i:s') . " - Test inquiry VA batch dijalankan...\n";

		$cfg = $this->btnapi->config();
		$accessToken = $this->btnapi->getAccessToken();

		if (!$accessToken) {
			echo "ERROR: Gagal mendapatkan Access Token.\n";
			return;
		}

		// Ambil max 5 tagihan untuk test
		$tagihan_list = $this->db->where('status_bayar', 'unpaid')
			->where('no_bayar_btn IS NOT NULL')
			->limit(5)
			->get('h2h_tagihan')
			->result();

		// print_r($tagihan_list);
		// die();

		if (empty($tagihan_list)) {
			echo "Tidak ada tagihan unpaid untuk uji coba.\n";
			return;
		}

		$inquiryList = [];
		foreach ($tagihan_list as $tagihan) {
			$inquiryList[] = [
				"customerNo"       => $tagihan->customer_no,
				"virtualAccountNo" => $tagihan->no_bayar_btn,
				"trxId"            => $tagihan->tagihan_id
			];
		}

		$timestamp = date('Y-m-d\TH:i:s+07:00');

		$body = [
			"partnerServiceId" => $cfg['partnerServiceId'],
			"inquiryList"      => $inquiryList
		];

		print_r($body);
		die();
		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

		$signature = $this->btnapi->generateSignature(
			"POST",
			"/snap/v1/transfer-va/inquiry-va",
			$accessToken,
			$bodyJson,
			$timestamp
		);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: VA" . uniqid(),
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/inquiry-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $bodyJson,
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_FOLLOWLOCATION => false
		]);

		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		echo "HTTP CODE: $httpCode\n\n";

		if ($response === false) {
			echo "CURL error: " . curl_error($ch);
			return;
		}

		echo "RESPONSE:\n$response\n";
	}
}
