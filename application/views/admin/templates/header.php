<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Sistem Informasi Akademik (SIAKAD) STAIN Sultan Abdurrahman</title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="https://stainkepri.ac.id/assets/home/assets/img/favicon.ico" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="<?= base_url('assets/admin/'); ?>js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Lato:300,400,700,900"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ['<?= base_url('assets/admin/'); ?>css/fonts.min.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>
    <!-- CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/'); ?>css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin/'); ?>css/atlantis.css">

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/'); ?>css/demo.css">
    <link rel="stylesheet" href="<?= base_url('assets/admin/'); ?>css/rahmdh.css">
</head>

<?php if ($this->uri->segment(1) == 'mahasiswa' or $this->uri->segment(1) == 'jadwal' or $this->uri->segment(1) == 'mhs_jadwal' or $this->uri->segment(1) == 'dosen_pa' or $this->uri->segment(1) == 'edom' or $this->uri->segment(1) == 'survei' or $this->uri->segment(1) == 'mbkm') {
    $sidebar = "sidebar_minimize";
} ?>

<body data-background-color="bg2">
    <div class="wrapper fullheight-side no-box-shadow-style <?= isset($sidebar) ? $sidebar : ''; ?>">