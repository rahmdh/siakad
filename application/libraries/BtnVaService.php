<?php defined('BASEPATH') or exit('No direct script access allowed');

class BtnVaService
{

	protected $CI;
	protected $cfg;

	public function __construct()
	{
		$this->CI = &get_instance();
		$this->CI->load->library('btnapi');
		$this->CI->load->model(['M_Mahasiswa', 'M_Jenis_bayar']);
		$this->cfg = $this->CI->btnapi->config();
	}

	public function createVA($tagihan)
	{
		$cfg = $this->CI->btnapi->config();
		$accessToken = $this->CI->btnapi->getAccessToken();

		if (!$accessToken) {
			log_message('error', 'CREATE VA BTN: Gagal ambil access token');
			return false;
		}

		date_default_timezone_set('Asia/Jakarta');
		$timestamp = date('Y-m-d\TH:i:s+07:00');
		$expired   = date('Y-m-d\T23:59:59+07:00', strtotime('+30 days'));

		// ===============================
		// DATA DASAR
		// ===============================
		$customerNo       = $tagihan->customer_no;
		$virtualAccountNo = $tagihan->no_bayar_btn;
		$trxId            = $tagihan->tagihan_id;

		$mahasiswa   = $this->CI->M_Mahasiswa->getByNim($tagihan->nim);
		$jenis_bayar = $this->CI->M_Jenis_bayar->getById($tagihan->jenis_tagihan);

		// OPTIONAL (jika ada relasi)
		$namaMahasiswa = $mahasiswa['nama'] ?? 'MAHASISWA';
		$namaSingkat   = shorten_name($namaMahasiswa, 25);
		$totalNominal  = number_format($tagihan->total_nominal, 2, '.', '');

		// ===============================
		// BUILD REQUEST BODY (BTN FORMAT)
		// ===============================
		$body = [
			"partnerServiceId"      => $cfg['partnerServiceId'],
			"customerNo"            => $customerNo,
			"virtualAccountNo"      => $virtualAccountNo,
			"virtualAccountName"    => strtoupper($namaSingkat),
			"trxId"                 => $trxId,
			"totalAmount" => [
				"value"    => $totalNominal,
				"currency" => "IDR"
			],
			"virtualAccountTrxType" => "F",
			"expiredDate"           => $expired,
			"additionalInfo" => [
				"description"        => $tagihan->keterangan ?? 'TAGIHAN',
				"payment"            => $jenis_bayar['nama'] ?? '',
				"paymentCode"        => $tagihan->jenis_tagihan ?? '',
				"currentAccountNo"   => ""
			]
		];

		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

		// ===============================
		// SIGNATURE
		// ===============================
		$signature = $this->CI->btnapi->generateSignature(
			"POST",
			"/snap/v1/transfer-va/create-va",
			$accessToken,
			$bodyJson,
			$timestamp
		);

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

		// ===============================
		// CURL CREATE VA
		// ===============================
		$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/create-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $bodyJson,
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_TIMEOUT        => 30
		]);

		$response  = curl_exec($ch);
		$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$res = json_decode($response, true);

		// ===============================
		// VALIDASI RESPONSE BTN
		// ===============================
		if (
			!is_array($res) ||
			!isset($res['responseCode']) ||
			$res['responseCode'] !== '2002700'
		) {
			log_message(
				'error',
				"CREATE VA BTN GAGAL | Tagihan $trxId | HTTP $http_code | Respon: $response"
			);
			return false;
		}

		log_message('info', "CREATE VA BTN SUKSES | Tagihan $trxId | VA $virtualAccountNo");

		return true;
	}

	public function updateVA($tagihan)
	{
		$cfg = $this->CI->btnapi->config();
		$accessToken = $this->CI->btnapi->getAccessToken();

		if (!$accessToken) {
			log_message('error', 'UPDATE VA BTN: Gagal ambil access token');
			return false;
		}

		date_default_timezone_set('Asia/Jakarta');
		$timestamp   = date('Y-m-d\TH:i:s+07:00');
		$expiredDate = date(
			'Y-m-d\T23:59:59+07:00',
			strtotime($tagihan->end ?? '+30 days')
		);

		// ===============================
		// DATA DASAR TAGIHAN
		// ===============================
		$customerNo       = $tagihan->customer_no;
		$virtualAccountNo = $tagihan->no_bayar_btn;
		$trxId            = $tagihan->tagihan_id;
		$totalNominal     = number_format($tagihan->total_tagihan, 2, '.', '');

		$mahasiswa   = $this->CI->M_Mahasiswa->getByNim($tagihan->nim);
		$jenis_bayar = $this->CI->M_Jenis_bayar->getById($tagihan->jenis_tagihan);
		$namaMahasiswa = $mahasiswa['nama'] ?? 'MAHASISWA';
		$namaSingkat   = shorten_name($namaMahasiswa, 25);

		// ===============================
		// BUILD BODY UPDATE VA (BTN)
		// ===============================
		$body = [
			"partnerServiceId"      => $cfg['partnerServiceId'],
			"customerNo"            => $customerNo,
			"virtualAccountNo"      => $virtualAccountNo,
			"virtualAccountName"    => strtoupper($namaSingkat),
			"trxId"                 => $trxId,
			"totalAmount" => [
				"value"    => $totalNominal,
				"currency" => "IDR"
			],
			"virtualAccountTrxType" => "F",
			"expiredDate"           => $expiredDate,
			"additionalInfo" => [
				"description"       => $tagihan->keterangan ?? 'TAGIHAN',
				"payment"           => $jenis_bayar['nama'] ?? '',
				"paymentCode"       => $tagihan->jenis_tagihan ?? '',
				"currentAccountNo"  => ""
			]
		];

		$bodyJson = json_encode($body, JSON_UNESCAPED_SLASHES);

		// ===============================
		// SIGNATURE
		// ===============================
		$signature = $this->CI->btnapi->generateSignature(
			"POST",
			"/snap/v1/transfer-va/update-va",
			$accessToken,
			$bodyJson,
			$timestamp
		);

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

		// ===============================
		// CURL UPDATE VA
		// ===============================
		$ch = curl_init("{$cfg['btnUrl']}/snap/v1/transfer-va/update-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST           => true,
			CURLOPT_POSTFIELDS     => $bodyJson,
			CURLOPT_HTTPHEADER     => $headers,
			CURLOPT_TIMEOUT        => 30
		]);

		$response  = curl_exec($ch);
		$httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$res = json_decode($response, true);

		// ===============================
		// VALIDASI RESPONSE
		// ===============================
		if ($httpCode === 200 || $httpCode === 204) {
			log_message(
				'info',
				"UPDATE VA BTN SUKSES | Tagihan $trxId | VA $virtualAccountNo"
			);
			return true;
		}

		// VA tidak valid → trigger CREATE di level cron
		if (
			isset($res['responseCode']) &&
			$res['responseCode'] === '4043011'
		) {
			log_message(
				'info',
				"UPDATE VA BTN: VA invalid | Tagihan $trxId"
			);
			return false;
		}

		// Error lain
		log_message(
			'error',
			"UPDATE VA BTN GAGAL | Tagihan $trxId | HTTP $httpCode | Respon: $response"
		);

		return false;
	}
}
