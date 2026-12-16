<?php defined('BASEPATH') or exit('No direct script access allowed');

class Btnapi
{

	protected $CI;
	protected $cfg;

	public function __construct()
	{
		$this->CI = &get_instance();

		// Bisa juga ambil dari config BTN
		date_default_timezone_set('Asia/Jakarta');
		$this->cfg = [
			// 			"clientKey"     	=> "70294c79-6355-4637-b4d0-6413ef5dd6b0",
			// 			"apikeySecret"  	=> "af19f94e-cdb3-4e37-8df1-657d157e3ee7",
			// 			"partnerId"     	=> "8f46eabf-be92-4729-b209-65f2e19adbf8",
			"clientKey"     	=> "8a314aa0-f665-4c99-8695-7f7d366c4b17",
			"apikeySecret"  	=> "2894874d-7e5d-4345-a935-6c04057bba45",
			"partnerId"     	=> "b2e584e1-b86a-4d65-a54a-7fb6767192a0",
			"partnerServiceId" 	=> "98172",
			"origin"        	=> "stainkepri.ac.id",
			// "btnUrl"        	=> "https://devapi.btn.co.id",
			"btnUrl"        	=> "https://openapi.btn.co.id",
			'privateKeyPath'	=> APPPATH . 'libraries/private_key_stain_sar.pem',
			// 			'publicKeyPath'		=> APPPATH . 'libraries/pair_public_key_devapibtn.pem',
			'publicKeyPath'		=> APPPATH . 'libraries/pair_public_key_prodapibtn.pem',
			"channelId"     	=> "00001",
			"xExternalId"     	=> "VA" . date('YmdHis') . rand(1000, 9999),
			"timestamp"     	=> date('Y-m-d\TH:i:s+07:00'),
			// "tokenFile"     	=> "token_store.json"
		];
	}

	// public function getAccessToken()
	// {
	// 	$file = $this->tokenFilePath();

	// 	// 🔁 Cek apakah token masih valid
	// 	if (file_exists($file)) {
	// 		$data = json_decode(file_get_contents($file), true);
	// 		if ($data && isset($data['access_token'], $data['expires_at']) && time() < $data['expires_at']) {
	// 			return $data['access_token'];
	// 		}
	// 	}

	// 	// 🔐 Ambil token baru
	// 	date_default_timezone_set('Asia/Jakarta');
	// 	$timestamp = date('Y-m-d\TH:i:s+07:00');
	// 	$stringToSign = $this->cfg['clientKey'] . "|" . $timestamp;

	// 	$privateKey = openssl_pkey_get_private(file_get_contents($this->cfg['privateKeyPath']));

	// 	if (!$privateKey) {
	// 		log_message('error', 'Private key tidak valid atau gagal dibuka');
	// 		return false;
	// 	}

	// 	openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
	// 	$xSignature = base64_encode($signature);

	// 	$body = json_encode([
	// 		"grantType" => "client_credentials",
	// 		"additionalInfo" => new stdClass()
	// 	]);

	// 	$headers = [
	// 		"X-CLIENT-KEY: {$this->cfg['clientKey']}",
	// 		"X-TIMESTAMP: $timestamp",
	// 		"X-SIGNATURE: $xSignature",
	// 		"Origin: {$this->cfg['origin']}",
	// 		"Content-Type: application/json"
	// 	];

	// 	$ch = curl_init("https://openapi.btn.co.id/snap/v1/access-token/b2b");
	// 	curl_setopt_array($ch, [
	// 		CURLOPT_RETURNTRANSFER => true,
	// 		CURLOPT_POST => true,
	// 		CURLOPT_POSTFIELDS => $body,
	// 		CURLOPT_HTTPHEADER => $headers
	// 	]);

	// 	$response = curl_exec($ch);
	// 	echo "Token Response:\n$response\n";

	// 	$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
	// 	curl_close($ch);

	// 	$res = json_decode($response, true);

	// 	if ($res === null && json_last_error() !== JSON_ERROR_NONE) {
	// 		log_message('error', 'Gagal decode JSON response BTN: ' . $response);
	// 		return false;
	// 	}

	// 	if (!isset($res['accessToken'])) {
	// 		log_message('error', "Status Code: $http_code | Response: " . json_encode($res));
	// 		log_message('error', 'Gagal ambil token BTN: ' . json_encode($res));
	// 		return false;
	// 	}

	// 	$expiresAt = time() + 840;

	// 	$saved = file_put_contents($file, json_encode([
	// 		'access_token' => $res['accessToken'],
	// 		'expires_at'   => $expiresAt
	// 	]));

	// 	if ($saved === false) {
	// 		log_message('error', 'Gagal menyimpan token ke file: ' . $file);
	// 		return false;
	// 	}

	// 	echo date('Y-m-d H:i:s') . ' - Token BTN disimpan. Expired at: ' . date('Y-m-d H:i:s', $expiresAt) . ".\n";
	// 	log_message('error', 'Token BTN disimpan. Expired at: ' . date('Y-m-d H:i:s', $expiresAt));

	// 	return $res['accessToken'];
	// }

	public function getAccessToken()
	{
		$file     = $this->tokenFilePath();
		$lockFile = $file . '.lock';

		// =====================================================
		// 1️⃣ Cek token cepat (tanpa lock)
		// =====================================================
		if (file_exists($file)) {
			$data = json_decode(@file_get_contents($file), true);
			if ($data && isset($data['access_token'], $data['expires_at']) && time() < $data['expires_at']) {
				return $data['access_token'];
			}
		}

		// =====================================================
		// 2️⃣ Lock file (hindari race condition)
		// =====================================================
		$lock = fopen($lockFile, 'c');
		if (!$lock || !flock($lock, LOCK_EX)) {
			log_message('error', 'Gagal mendapatkan lock token BTN');
			return false;
		}

		try {
			// =================================================
			// 3️⃣ Double check setelah lock
			// =================================================
			if (file_exists($file)) {
				$data = json_decode(@file_get_contents($file), true);
				if ($data && isset($data['access_token'], $data['expires_at']) && time() < $data['expires_at']) {
					return $data['access_token'];
				}
			}

			// =================================================
			// 4️⃣ Request token baru ke BTN
			// =================================================
			date_default_timezone_set('Asia/Jakarta');
			$timestamp    = date('Y-m-d\TH:i:s+07:00');
			$stringToSign = $this->cfg['clientKey'] . "|" . $timestamp;

			$privateKey = openssl_pkey_get_private(
				file_get_contents($this->cfg['privateKeyPath'])
			);

			if (!$privateKey) {
				log_message('error', 'Private key BTN tidak valid');
				return false;
			}

			openssl_sign($stringToSign, $signature, $privateKey, OPENSSL_ALGO_SHA256);
			$xSignature = base64_encode($signature);

			$body = json_encode([
				"grantType"       => "client_credentials",
				"additionalInfo"  => new stdClass()
			], JSON_UNESCAPED_SLASHES);

			$headers = [
				"X-CLIENT-KEY: {$this->cfg['clientKey']}",
				"X-TIMESTAMP: $timestamp",
				"X-SIGNATURE: $xSignature",
				"Origin: {$this->cfg['origin']}",
				"Content-Type: application/json"
			];

			$ch = curl_init("https://openapi.btn.co.id/snap/v1/access-token/b2b");
			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST           => true,
				CURLOPT_POSTFIELDS     => $body,
				CURLOPT_HTTPHEADER     => $headers,
				CURLOPT_TIMEOUT        => 30
			]);

			$response  = curl_exec($ch);
			$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

			if ($response === false) {
				log_message('error', 'cURL error token BTN: ' . curl_error($ch));
				curl_close($ch);
				return false;
			}

			curl_close($ch);

			if ($http_code !== 200) {
				log_message('error', "Token BTN HTTP $http_code → $response");
				return false;
			}

			$res = json_decode($response, true);
			if (!isset($res['accessToken'])) {
				log_message('error', 'Response token BTN tidak valid: ' . json_encode($res));
				return false;
			}

			// =================================================
			// 5️⃣ Simpan token (atomic write)
			// =================================================
			$expiresAt = time() + 840; // buffer aman

			$tmpFile = $file . '.tmp';
			file_put_contents($tmpFile, json_encode([
				'access_token' => $res['accessToken'],
				'expires_at'   => $expiresAt
			], JSON_PRETTY_PRINT));

			rename($tmpFile, $file);

			log_message(
				'info',
				'Token BTN disimpan. Expired at: ' . date('Y-m-d H:i:s', $expiresAt)
			);

			return $res['accessToken'];
		} finally {
			// =================================================
			// 6️⃣ Lepas lock
			// =================================================
			flock($lock, LOCK_UN);
			fclose($lock);
		}
	}


	public function generateSignature($method, $endpoint, $accessToken, $bodyJson, $timestamp)
	{
		$bodyHash = hash('sha256', $bodyJson);
		$stringToSign = "$method:$endpoint:$accessToken:$bodyHash:$timestamp";
		return base64_encode(hash_hmac('sha512', $stringToSign, $this->cfg['apikeySecret'], true));
	}

	public function config()
	{
		return $this->cfg;
	}

	private function tokenFilePath()
	{
		return APPPATH . 'cache/token_store.json'; // Simpan di application/cache/
	}

	public function inquiry_va($customerNo, $vaNumber, $trxId)
	{
		$cfg = $this->config();
		$accessToken = $this->getAccessToken();
		if (!$accessToken) {
			return ['error' => 'Access token tidak tersedia'];
		}

		$timestamp = date('Y-m-d\TH:i:s+07:00');

		$body = json_encode([
			"partnerServiceId"   => $cfg['partnerServiceId'],
			"customerNo"         => $customerNo,
			"virtualAccountNo"   => $vaNumber,
			"trxId"              => $trxId
		], JSON_UNESCAPED_SLASHES);

		$signature = $this->generateSignature("POST", "/snap/v1/transfer-va/inquiry-va", $accessToken, $body, $timestamp);
		$externalId = "VA" . date('YmdHis') . rand(1000, 9999);

		$headers = [
			"Authorization: Bearer $accessToken",
			"X-PARTNER-ID: {$cfg['partnerId']}",
			"X-TIMESTAMP: $timestamp",
			"X-SIGNATURE: $signature",
			"X-EXTERNAL-ID: $externalId",
			"CHANNEL-ID: {$cfg['channelId']}",
			"Origin: {$cfg['origin']}",
			"Content-Type: application/json"
		];

		// $ch = curl_init("https://devapi.btn.co.id/snap/v1/transfer-va/inquiry-va");
		$ch = curl_init("https://openapi.btn.co.id/snap/v1/transfer-va/inquiry-va");
		curl_setopt_array($ch, [
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_POST => true,
			CURLOPT_POSTFIELDS => $body,
			CURLOPT_HTTPHEADER => $headers
		]);
		$response = curl_exec($ch);
		curl_close($ch);

		return json_decode($response, true);
	}
}
