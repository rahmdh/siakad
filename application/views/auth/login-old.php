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
    <link rel="stylesheet" href="<?= base_url('assets/admin'); ?>/css/atlantis.css">
</head>

<body class="login">
    <div class="wrapper wrapper-login wrapper-login-full p-0">
        <div class="login-aside w-50 d-flex flex-column align-items-center justify-content-center text-center bg-success-gradient">
            <img src="https://stainkepri.ac.id/assets/home/assets/img/logo.png" alt="" class="w-50">
            <h1 class="title fw-bold text-white mb-3">SIAKAD</h1>
            <h1 class="title fw-bold text-white mb-3">STAIN SULTAN ABDURRAHMAN</h1>
            <!-- <p class="subtitle text-white op-7">Sistem Informasi Akademik</p> -->
        </div>
        <div class="login-aside w-50 d-flex align-items-center justify-content-center bg-white">
            <div class="container container-login container-transparent animated fadeIn">
                <h3 class="text-center">Sign In To Login</h3>
                <form action="<?= base_url($action); ?>" method="post">
                    <?= $this->session->flashdata('message'); ?>
                    <div class="login-form">
                        <div class="form-group">
                            <label for="username" class="placeholder"><b>Username</b></label>
                            <input id="username" name="username" type="text" class="form-control" placeholder="nim/nidn/nidk/noreg" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password" class="placeholder"><b>Password</b></label>
                            <a href="#" class="link float-right">Forget Password ?</a>
                            <div class="position-relative">
                                <input id="password" name="password" type="password" class="form-control" required>
                                <div class="show-password">
                                    <i class="icon-eye"></i>
                                </div>
                            </div>
                        </div>
                        <div class="form-group form-action-d-flex mb-3">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="rememberme">
                                <label class="custom-control-label m-0" for="rememberme">Remember Me</label>
                            </div>
                            <button type="submit" class="btn btn-success col-md-5 float-right mt-3 mt-sm-0 fw-bold">Sign In</button>
                        </div>
                        <div class="login-account">
                            <span class="msg">Don't have an account yet ?</span>
                            <a href="#" id="show-signup" class="link">Sign Up</a>
                        </div>
                    </div>
                </form>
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