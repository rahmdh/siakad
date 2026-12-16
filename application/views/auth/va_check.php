<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Cek Virtual Account</title>

	<!-- Bootstrap 5 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Arvo:wght@400;700&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

	<style>
		#bgVideo {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			object-fit: cover;
			z-index: -1;
			opacity: 0.1;
		}


		body {
			background: #1f1f1f;
			letter-spacing: 2px;
			min-height: 100vh;
			font-family: 'Montserrat', sans-serif;
			color: #fff;
		}

		h1 {
			font-family: 'Arvo', serif;
			color: #ffffff;
			margin-bottom: 30px;
			font-weight: 600;
		}

		#searchBox {
			padding-top: 25vh;
			position: relative;
			z-index: 1;
		}

		.input-group {
			border: 2px solid rgba(255, 255, 255, 0.4);
			border-radius: 8px;
			background-color: rgba(255, 255, 255, 0.05);
			backdrop-filter: blur(2px);
		}

		.bar {
			font-weight: 700;
			font-size: 22px;
			vertical-align: super;
			color: #E35865;
		}

		input::placeholder {
			color: #bbb !important;
		}

		input:focus {
			box-shadow: none !important;
			outline: none;
		}

		#overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: rgba(0, 0, 0, 0.3);
			z-index: 0;
		}

		.input-group:hover {
			border-color: #ffffff;
			transition: border-color 0.3s ease-in-out;
		}

		#results {
			margin-top: 30px;
			padding: 20px;
			background-color: rgba(255, 255, 255, 0.05);
			border-radius: 8px;
			backdrop-filter: blur(3px);
			box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
		}
	</style>
</head>

<body>
	<video autoplay muted loop playsinline id="bgVideo">
		<source src="<?= base_url('assets/stain.mp4'); ?>" type="video/mp4">
		Browser Anda tidak mendukung HTML5 video.
	</video>

	<div id="overlay"></div>

	<header class="container-fluid">
		<div class="container text-center" id="searchBox">
			<img src="https://pmb.stainkepri.ac.id/assets/home/img/logo-stainkepri.png" style="height:95px">
			<h1>Cek Status Virtual Account Anda di sini.</h1>

			<!-- ✅ Form akan dikirim ke controller -->
			<div class="input-group">
				<input name="virtualAccountNo" id="virtualAccountNo" type="text" class="form-control border-0 shadow-none bg-transparent text-light" placeholder="Masukkan Nomor VA" required>
				<button id="searchBtn" class="btn btn-outline-light" type="button" data-bs-toggle="tooltip" title="Cari VA">
					<i class="bi bi-search"></i>
				</button>
			</div>

			<!-- ✅ CAPTCHA diletakkan DI LUAR input-group -->
			<!-- <div class="my-3 d-flex justify-content-center">
				<div class="g-recaptcha" data-sitekey="<?= $this->config->item('recaptcha_site_key') ?>" data-theme="dark"></div>
			</div> -->

			<div id="mainBody" class="container text-start mt-4">
				<div id="results"></div>
			</div>

		</div>
	</header>

	<!-- Bootstrap 5 JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
	<script>
		// Bootstrap tooltip init
		var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
		var tooltipList = tooltipTriggerList.map(function(el) {
			return new bootstrap.Tooltip(el);
		});
	</script>

	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

	<script>
		$(document).ready(function() {
			$("#searchBtn").on("click", function() {
				var vaNumber = $("#virtualAccountNo").val().trim();
				if (vaNumber === "") return;

				$("#results").html('<p class="text-light">🔎 Memproses pencarian...</p>');

				$.ajax({
					url: "<?= base_url('va_check/inquiry_va_fix') ?>",
					method: "POST",
					data: {
						virtualAccountNo: vaNumber
					},
					success: function(response) {
						$("#results").html(response);

						// ✅ Efek animasi seperti versi Wikipedia viewer
						$("#searchBox").animate({
							'padding-top': "65"
						}, 600);
						$(".container-fluid").animate({
							height: "50vh"
						}, 600);
					},
					error: function() {
						$("#results").html("<p class='text-danger'>❌ Terjadi kesalahan saat memproses data VA.</p>");
					}
				});
			});

			$("#virtualAccountNo").keypress(function(e) {
				if (e.which == 13) {
					$("#searchBtn").click();
				}
			});

			// Bootstrap Tooltip
			var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle=\"tooltip\"]'));
			tooltipTriggerList.map(function(tooltipTriggerEl) {
				return new bootstrap.Tooltip(tooltipTriggerEl);
			});
		});
	</script>

	<script src="https://www.google.com/recaptcha/api.js" async defer></script>

</body>

</html>