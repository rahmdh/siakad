<?php defined('BASEPATH') or exit('No direct script access allowed');

class Recaptcha
{

	protected $CI;
	private $secretKey;

	public function __construct()
	{
		$this->CI = &get_instance();
		$this->CI->load->config('recaptcha');
		$this->secretKey = $this->CI->config->item('recaptcha_secret_key');
	}

	public function verify()
	{
		$captcha = $this->CI->input->post('g-recaptcha-response');

		if (empty($captcha)) {
			return [
				'success' => false,
				'message' => '❌ Harap selesaikan verifikasi CAPTCHA terlebih dahulu.'
			];
		}

		$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$this->secretKey}&response={$captcha}");
		$result = json_decode($response);

		if (!$result->success) {
			return [
				'success' => false,
				'message' => '❌ Verifikasi CAPTCHA gagal. Silakan coba lagi.'
			];
		}

		return [
			'success' => true
		];
	}
}
