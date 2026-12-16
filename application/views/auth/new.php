<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<title>Login || SIAKAD STAIN Sultan Abdurrahman</title>
	<meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
	<link rel="icon" href="https://stainkepri.ac.id/assets/home/assets/img/favicon.ico" type="image/x-icon" />

	<!-- Fonts and icons -->
	<script src="<?= base_url('assets/admin'); ?>/js/plugin/webfont/webfont.min.js"></script>
	<script>
		WebFont.load({
			google: {
				"families": ["Lato:300,400,700,900"]
			},
			custom: {
				"families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
				urls: ['<?= base_url('assets/admin'); ?>/css/fonts.min.css']
			},
			active: function() {
				sessionStorage.fonts = true;
			}
		});
	</script>

	<meta name="robots" content="index, follow">
	<meta name="keywords" content="SIAKAD, STAIN, Sekolah Tinggi Agama Islam Negeri, Sultan Abdurrahman, Kepri, Kepulauan Riau, Indonesia, Bintan, Kampus, Melayu, Agama, Syariah, Tadris" />

	<meta name="title" content="Sistem Informasi Akademik STAIN Sultan Abdurrahman">
	<meta name="description" content="Bersendikan Wahyu, Berteraskan Ilmu">
	<link itemprop="thumbnailUrl" href="https://stainkepri.ac.id/assets/home/assets/img/gedung/gedung-min.png"> <span itemprop="thumbnail" itemscope itemtype="http://schema.org/ImageObject">
		<link itemprop="url" href="https://stainkepri.ac.id/assets/home/assets/img/gedung/gedung-min.png">
	</span>

	<!-- Google / Search Engine Tags -->
	<meta itemprop="name" content="Sistem Informasi Akademik STAIN Sultan Abdurrahman">
	<meta itemprop="description" content="Bersendikan Wahyu, Berteraskan Ilmu">
	<meta itemprop="image" content="https://stainkepri.ac.id/assets/home/assets/img/gedung/gedung-min.png">

	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://stainkepri.ac.id/">
	<meta property="og:title" content="Sistem Informasi Akademik STAIN Sultan Abdurrahman">
	<meta property="og:description" content="Bersendikan Wahyu, Berteraskan Ilmu">
	<meta property="og:image" content="https://stainkepri.ac.id/assets/home/assets/img/gedung/gedung-min.png">

	<!-- Twitter -->
	<meta property="twitter:card" content="summary_large_image">
	<meta property="twitter:url" content="https://stainkepri.ac.id/">
	<meta property="twitter:title" content="Sistem Informasi Akademik STAIN Sultan Abdurrahman">
	<meta property="twitter:description" content="Bersendikan Wahyu, Berteraskan Ilmu">
	<meta property="twitter:image" content="https://stainkepri.ac.id/assets/home/assets/img/gedung/gedung-min.png">


	<!-- CSS Files -->
	<link rel="stylesheet" href="<?= base_url('assets/admin'); ?>/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://preview.colorlib.com/theme/bootstrap/login-form-06/css/style.css">
</head>

<body class="login">


	<div class="d-lg-flex half">
		<div class="bg order-2 order-md-2" style="background-image: url('https://pmb.stainkepri.ac.id/assets/home/img/kpi.jpeg');"></div>
		<div class="contents order-1 order-md-1">

			<div class="container">
				<div class="row align-items-center justify-content-center">
					<div class="col-md-7 py-5">
						<div class="mb-4">
							<h3>Sign In</h3>
						</div>
						<form action="#" method="post">
							<div class="form-group first">
								<label for="username">Username</label>
								<input type="text" class="form-control" id="username">

							</div>
							<div class="form-group last mb-3">
								<label for="password">Password</label>
								<input type="password" class="form-control" id="password">

							</div>

							<div class="d-flex mb-5 align-items-center">
								<label class="control control--checkbox mb-0"><span class="caption">Remember me</span>
									<input type="checkbox" checked="checked" />
									<div class="control__indicator"></div>
								</label>
								<span class="ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span>
							</div>

							<input type="submit" value="Log In" class="btn btn-block btn-primary">

							<span class="d-block text-center my-2 text-muted">&mdash; or &mdash;</span>

							<div class="social-login">
								<a href="#" class="facebook btn d-flex justify-content-center align-items-center">
									<span class="icon-facebook mr-3"></span> Login with Facebook
								</a>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>


	</div>

	<script src="<?= base_url('assets/admin'); ?>/js/core/jquery.3.2.1.min.js"></script>
	<script src="<?= base_url('assets/admin'); ?>/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
	<script src="<?= base_url('assets/admin'); ?>/js/core/popper.min.js"></script>
	<script src="<?= base_url('assets/admin'); ?>/js/core/bootstrap.min.js"></script>
	<!-- <script src="<?= base_url('assets/admin'); ?>/js/atlantis.min.js"></script> -->
</body>

</html>