<!-- Navbar Header -->
<nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">

    <div class="container-fluid">
        <nav class="navbar navbar-line navbar-header-left navbar-expand-lg p-0  d-none d-lg-flex">
            <ul class="navbar-nav page-navigation page-navigation-info">
                <li class="nav-item active">
                    <a class="nav-link" href="#">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
                        Sign Out
                    </a>
                </li>
            </ul>
        </nav>
        <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">

            <li class="nav-item hidden-caret">
                <a href="#" class="btn btn-sm btn-danger">Periode aktif: <?= $user['semester']; ?></a>
            </li>



            <li class="nav-item dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm">
                        <?php if (empty($user['foto'])) :
                            $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                        else :
                            $img = base_url('assets/profile/' . $user['foto']);
                        endif; ?>
                        <img src="<?= $img; ?>" alt="..." class="avatar-img rounded-circle">
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg"><img src="<?= $img; ?>" alt="image profile" class="avatar-img rounded"></div>
                                <div class="u-text">
                                    <h4><?= $user['nama']; ?></h4>
                                    <p class="text-muted"><?= $user['email']; ?></p>
                                    <?php
                                    if ($this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'akademik' or $this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'prodi') : ?>
                                        <a href="<?= base_url('app/profile'); ?>" class="btn btn-xs btn-secondary btn-sm">View Profile</a>
                                    <?php elseif ($this->session->userdata('role') == 'dosen') : ?>
                                        <a class="btn btn-xs btn-secondary btn-sm" href="<?= base_url('dosen_profil'); ?>">Edit Profile</a>
                                    <?php elseif ($this->session->userdata('role') == 'mahasiswa') : ?>
                                        <a class="btn btn-xs btn-secondary btn-sm" href="<?= base_url('mhs_profil'); ?>">Edit Profile</a>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </li>
                        <li>

                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= base_url('auth/logout'); ?>">Logout</a>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- End Navbar -->

<div class="main-panel full-height">