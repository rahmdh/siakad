<!-- Logo Header -->
<div class="logo-header position-fixed" data-background-color="dark">

    <a href="index.html" class="logo">
        <img src="https://stainkepri.ac.id/assets/home/assets/img/logo.png" alt="navbar brand" class="navbar-brand w-25">
        <span class="text-light">
            NEW SIAKAD
        </span>
    </a>
    <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon">
            <i class="icon-menu"></i>
        </span>
    </button>
    <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
    <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
            <i class="icon-menu"></i>
        </button>
    </div>
</div>
<!-- End Logo Header -->
<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <div class="user">
                <?php if (empty($user['foto'])) :
                    $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                else :
                    $img = base_url('assets/profile/' . $user['foto']);
                endif; ?>
                <div class="avatar-sm float-left mr-2">
                    <img src="<?= $img; ?>" alt="..." class="avatar-img rounded-circle">
                </div>
                <div class="info">
                    <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                        <span>
                            <?= $user['username']; ?>
                            <span class="user-level"><?= $user['role']; ?></span>
                            <span class="caret"></span>
                        </span>
                    </a>
                    <div class="clearfix"></div>

                    <div class="collapse in" id="collapseExample">
                        <ul class="nav">
                            <li>
                                <?php
                                if ($this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'akademik' or $this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'prodi' or $this->session->userdata('role') == 'fakultas' or $this->session->userdata('role') == 'keuangan') : ?>
                                    <a href="<?= base_url('app/profile'); ?>">
                                        <span class="link-collapse">Edit Profile</span>
                                    </a>
                                <?php elseif ($this->session->userdata('role') == 'dosen') : ?>
                                    <a href="<?= base_url('dosen_profil'); ?>">
                                        <span class="link-collapse">Edit Profile</span>
                                    </a>
                                <?php elseif ($this->session->userdata('role') == 'mahasiswa') : ?>
                                    <a href="<?= base_url('mhs_profil'); ?>">
                                        <span class="link-collapse">Edit Profile</span>
                                    </a>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <ul class="nav nav-warning">
                <li class="nav-item <?= ($title == 'Dashboard') ? 'active' : '' ?>">
                    <a href="<?= base_url('app'); ?>">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Data Utama</h4>
                </li>

                <?php if ($user['role'] == 'superadmin' or $user['role'] == 'akademik' or  $user['role'] == 'prodi' or  $user['role'] == 'fakultas') : ?>

                    <li class="nav-item <?= ($title == 'Pengumuman') ? 'active' : '' ?>">
                        <a href="<?= base_url('pengumuman'); ?>">
                            <i class="fas fa-user-graduate"></i>
                            <p>Pengumuman</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Dokumen') ? 'active' : '' ?>">
                        <a href="<?= base_url('dokumen'); ?>">
                            <i class="fas fa-user-graduate"></i>
                            <p>Dokumen</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Mahasiswa') ? 'active' : '' ?>">
                        <a href="<?= base_url('mahasiswa'); ?>">
                            <i class="fas fa-user-graduate"></i>
                            <p>Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Mahasiswa Keluar') ? 'active' : '' ?>">
                        <a href="<?= base_url('keluar'); ?>">
                            <i class="fas fa-suitcase-rolling"></i>
                            <p>Mahasiswa Keluar</p>
                        </a>
                    </li>

                    <?php if ($user['role'] != 'prodi') : ?>
                        <li class="nav-item <?= ($title == 'Dosen') ? 'active' : '' ?>">
                            <a href="<?= base_url('dosen'); ?>">
                                <i class="fas fa-user-tie"></i>
                                <p>Dosen</p>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item <?= ($title == 'Penasehat Akademik') ? 'active' : '' ?>">
                        <a href="<?= base_url('pa'); ?>">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Penasehat Akademik</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Jadwal Kuliah') ? 'active' : '' ?>">
                        <a href="<?= base_url('jadwal'); ?>">
                            <i class="far fa-calendar-alt"></i>
                            <p>Jadwal Kuliah</p>
                        </a>
                    </li>

                    <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                        <li class="nav-item <?= ($title == 'Periode Perkuliahan') ? 'active' : '' ?>">
                            <a href="<?= base_url('periode'); ?>">
                                <i class="fas fa-hourglass-half"></i>
                                <p>Periode Perkuliahan</p>
                            </a>
                        </li>

                    <?php endif; ?>

                    <li class="nav-item <?= ($title == 'Pangkalan Data') ? 'active' : '' ?>">
                        <a href="<?= base_url('data'); ?>">
                            <i class="fas fa-server"></i>
                            <p>Pangkalan Data</p>
                        </a>
                    </li>


                    <li class="nav-item <?= ($title == 'Evaluasi Dosen oleh Mahasiswa') ? 'active submenu' : '' ?>">
                        <a data-toggle="collapse" href="#edom-nav">
                            <i class="fas fa-users"></i>
                            <p>Edom</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse <?= ($title == 'Evaluasi Dosen oleh Mahasiswa') ? 'show' : '' ?>" id="edom-nav">
                            <ul class="nav nav-collapse">
                                <li class="<?= isset($subtitle) && $subtitle == "Hasil Evaluasi" ? 'active' : ''; ?>">
                                    <a href="<?= base_url('edom/index_evaluasi') ?>">
                                        <span class="sub-item <?= isset($subtitle) && $subtitle == "Hasil Evaluasi" ? 'text-warning' : ''; ?>">Hasil Evaluasi</span>
                                    </a>
                                </li>
                                <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                                    <li class="<?= isset($subtitle) && $subtitle == "Kelola Edom" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('edom') ?>">
                                            <span class="sub-item <?= isset($subtitle) && $subtitle == "Kelola Edom" ? 'text-warning' : ''; ?>">Kelola Edom</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item <?= ($title == 'Survei') ? 'active submenu' : '' ?>">
                        <a data-toggle="collapse" href="#survei-nav">
                            <i class="fas fa-users"></i>
                            <p>Survei</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse <?= ($title == 'Survei') ? 'show' : '' ?>" id="survei-nav">
                            <ul class="nav nav-collapse">
                                <li class="<?= isset($subtitle) && $subtitle == "Hasil Survei" ? 'active' : ''; ?>">
                                    <a href="<?= base_url('survei/index_evaluasi') ?>">
                                        <span class="sub-item <?= isset($subtitle) && $subtitle == "Hasil Survei" ? 'text-warning' : ''; ?>">Hasil Survei</span>
                                    </a>
                                </li>
                                <li class="<?= isset($subtitle) && $subtitle == "Kelola Survei" ? 'active' : ''; ?>">
                                    <a href="<?= base_url('survei') ?>">
                                        <span class="sub-item <?= isset($subtitle) && $subtitle == "Kelola Survei" ? 'text-warning' : ''; ?>">Kelola survei</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item <?= ($title == 'Skripsi') ? 'active' : '' ?>">
                        <a href="<?= base_url('skripsi'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Skripsi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Merdeka Belajar Kampus Merdeka') ? 'active submenu' : '' ?>">
                        <a data-toggle="collapse" href="#mbkm-nav">
                            <i class="fas fa-users"></i>
                            <p>MBKM</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse <?= ($title == 'Merdeka Belajar Kampus Merdeka') ? 'show' : '' ?>" id="mbkm-nav">
                            <ul class="nav nav-collapse">
                                <li class="<?= isset($subtitle) && $subtitle == "Daftar Mitra" ? 'active' : ''; ?>">
                                    <a href="<?= base_url('mitra') ?>">
                                        <span class="sub-item <?= isset($subtitle) && $subtitle == "Daftar Mitra" ? 'text-warning' : ''; ?>">Daftar Mitra</span>
                                    </a>
                                </li>
                                <li class="<?= isset($subtitle) && $subtitle == "Pengelolaan Kegiatan" ? 'active' : ''; ?>">
                                    <a href="<?= base_url('mbkm/index_kegiatan') ?>">
                                        <span class="sub-item <?= isset($subtitle) && $subtitle == "Pengelolaan Kegiatan" ? 'text-warning' : ''; ?>">Pengelolaan Kegiatan</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                <?php endif; ?>

                <?php if ($user['role'] == 'keuangan') : ?>
                    <li class="nav-item <?= ($title == 'Mahasiswa') ? 'active' : '' ?>">
                        <a href="<?= base_url('mahasiswa'); ?>">
                            <i class="fas fa-user-graduate"></i>
                            <p>Mahasiswa</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($user['role'] == 'mahasiswa') : ?>
                    <li class="nav-item <?= ($title == 'Dokumen') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_dokumen'); ?>">
                            <i class="fas fa-user-graduate"></i>
                            <p>Dokumen</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Jadwal Perkuliahan') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_jadwal'); ?>">
                            <i class="far fa-calendar-alt"></i>
                            <p>Jadwal Perkuliahan</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Profil Mahasiswa') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_profil'); ?>">
                            <i class="fas fa-id-card-alt"></i>
                            <p>Profil Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Kartu Rencana Studi') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_krs'); ?>">
                            <i class="fab fa-wpforms"></i>
                            <p>Kartu Rencana Studi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Kartu Hasil Studi') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_khs'); ?>">
                            <i class="fas fa-stream"></i>
                            <p>Kartu Hasil Studi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Bayar Uang Kuliah') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_bayar'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Bayar Uang Kuliah</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Skripsi') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_skripsi'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Ajukan Skripsi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Survei') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_survei'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Survei</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Merdeka Belajar Kampus Merdeka') ? 'active' : '' ?>">
                        <a href="<?= base_url('mhs_mbkm'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Kampus Merdeka</p>
                        </a>
                    </li>

                <?php endif; ?>

                <?php if ($user['role'] == 'dosen') : ?>
                    <li class="nav-item <?= ($title == 'Profil Dosen') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_profil'); ?>">
                            <i class="far fa-id-card"></i>
                            <p>Profil Dosen</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Penasehat Akademik') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_pa'); ?>">
                            <i class="fas fa-book-reader"></i>
                            <p>Penasehat Akademik</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Jadwal Mengajar') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_jadwal'); ?>">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Jadwal Mengajar</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Penilaian Mahasiswa') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_nilai/index?mulai_semester=' . $user['semester'] . '&kode_prodi=all'); ?>">
                            <i class="fas fa-marker"></i>
                            <p>Penilaian Mahasiswa</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Evaluasi Dosen oleh Mahasiswa') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_edom/index?mulai_semester=menu&kode_prodi=all'); ?>">
                            <i class="fas fa-marker"></i>
                            <p>Edom</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Daftar Bimbingan Skripsi') ? 'active' : '' ?>">
                        <a href="<?= base_url('skripsi/pembimbing'); ?>">
                            <i class="far fa-id-card"></i>
                            <p>Daftar Bimbingan Skripsi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Jadwal Sidang Skripsi') ? 'active' : '' ?>">
                        <a href="<?= base_url('skripsi/jadwal_uji'); ?>">
                            <i class="far fa-id-card"></i>
                            <p>Jadwal Sidang Skripsi</p>
                        </a>
                    </li>

                    <li class="nav-item <?= ($title == 'Merdeka Belajar Kampus Merdeka') ? 'active' : '' ?>">
                        <a href="<?= base_url('dosen_mbkm'); ?>">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>Kampus Merdeka</p>
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">DATA PENDUKUNG</h4>
                </li>

                <?php if ($user['role'] != 'dosen' and $user['role'] != 'mahasiswa') : ?>

                    <?php if ($user['role'] != 'keuangan') : ?>
                        <li class="nav-item <?= ($title == 'Master Data') ? 'active submenu' : '' ?>">
                            <a data-toggle="collapse" href="#masterdata-app-nav">
                                <i class="far fa-folder"></i>
                                <p>Master Data</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse  <?= ($title == 'Master Data') ? 'show' : '' ?>" id="masterdata-app-nav">
                                <ul class="nav nav-collapse">
                                    <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                                        <li class="<?= isset($subtitle) && $subtitle == "Fakultas" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('fakultas'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Fakultas" ? 'text-warning' : ''; ?>">Fakultas</span>
                                            </a>
                                        </li>
                                        <li class="<?= isset($subtitle) && $subtitle == "Program Studi" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('prodi'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Program Studi" ? 'text-warning' : ''; ?>">Program Studi</span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <li class="<?= isset($subtitle) && $subtitle == "Kurikulum & MK" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('kurikulum'); ?>">
                                            <span class="sub-item  <?= isset($subtitle) && $subtitle == "Kurikulum & MK" ? 'text-warning' : ''; ?>">Kurikulum & MK</span>
                                        </a>
                                    </li>
                                    <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                                        <li class="<?= isset($subtitle) && $subtitle == "Kelas" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('kelas'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Kelas" ? 'text-warning' : ''; ?>">Kelas</span>
                                            </a>
                                        </li>
                                        <li class="<?= isset($subtitle) && $subtitle == "Ruang Kelas" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('ruang'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Ruang Kelas" ? 'text-warning' : ''; ?>">Ruang Kelas</span>
                                            </a>
                                        </li>
                                        <!-- <li class="<?= isset($subtitle) && $subtitle == "Periode Perkuliahan" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('periode'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Periode Perkuliahan" ? 'text-warning' : ''; ?>">Periode Perkuliahan</span>
                                            </a>
                                        </li> -->
                                        <li class="<?= isset($subtitle) && $subtitle == "Batas SKS" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('batas'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Batas SKS" ? 'text-warning' : ''; ?>">Batas SKS</span>
                                            </a>
                                        </li>
                                        <li class="<?= isset($subtitle) && $subtitle == "Skala Nilai" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('skala'); ?>">
                                                <span class="sub-item  <?= isset($subtitle) && $subtitle == "Skala Nilai" ? 'text-warning' : ''; ?>">Skala Nilai</span>
                                            </a>
                                        </li>
                                    <?php endif ?>
                                </ul>
                            </div>
                        </li>

                        <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                            <li class="nav-item <?= ($title == 'Manajemen User') ? 'active submenu' : '' ?>">
                                <a data-toggle="collapse" href="#messages-app-nav">
                                    <i class="fas fa-users"></i>
                                    <p>Manajemen User</p>
                                    <span class="caret"></span>
                                </a>
                                <div class="collapse <?= ($title == 'Manajemen User') ? 'show' : '' ?>" id="messages-app-nav">
                                    <ul class="nav nav-collapse">
                                        <?php if ($user['role'] == 'superadmin') : ?>
                                            <li class="<?= isset($subtitle) && $subtitle == "Admin" ? 'active' : ''; ?>">
                                                <a href="<?= base_url('Account'); ?>">
                                                    <span class="sub-item <?= isset($subtitle) && $subtitle == "Admin" ? 'text-warning' : ''; ?>">Admin</span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        <li class="<?= isset($subtitle) && $subtitle == "Dosen" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('account/index_dosen') ?>">
                                                <span class="sub-item <?= isset($subtitle) && $subtitle == "Dosen" ? 'text-warning' : ''; ?>">Dosen</span>
                                            </a>
                                        </li>
                                        <li class="<?= isset($subtitle) && $subtitle == "Mahasiswa" ? 'active' : ''; ?>">
                                            <a href="<?= base_url('account/index_mahasiswa') ?>">
                                                <span class="sub-item <?= isset($subtitle) && $subtitle == "Mahasiswa" ? 'text-warning' : ''; ?>">Mahasiswa</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($user['role'] == 'keuangan' or $user['role'] == 'superadmin') : ?>
                        <li class="nav-item <?= ($title == 'Keuangan') ? 'active submenu' : '' ?>">
                            <a data-toggle="collapse" href="#keuangan-app-nav">
                                <i class="fas fa-money-bill-wave"></i>
                                <p>Keuangan</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?= ($title == 'Keuangan') ? 'show' : '' ?>" id="keuangan-app-nav">
                                <ul class="nav nav-collapse">
                                    <li class="<?= isset($subtitle) && $subtitle == "UKT Mahasiswa" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('ukt'); ?>">
                                            <span class="sub-item <?= isset($subtitle) && $subtitle == "UKT Mahasiswa" ? 'text-warning' : ''; ?>">UKT Mahasiswa</span>
                                        </a>
                                    </li>
                                    <!-- <li class="<?= isset($subtitle) && $subtitle == "Hutang" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('hutang') ?>">
                                            <span class="sub-item <?= isset($subtitle) && $subtitle == "Hutang" ? 'text-warning' : ''; ?>">Hutang</span>
                                        </a>
                                    </li> -->
                                    <li class="<?= isset($subtitle) && $subtitle == "Tagihan Pembayaran" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('tagihan') ?>">
                                            <span class="sub-item <?= isset($subtitle) && $subtitle == "Tagihan Pembayaran" ? 'text-warning' : ''; ?>">Tagihan Pembayaran</span>
                                        </a>
                                    </li>
                                    <li class="<?= isset($subtitle) && $subtitle == "Riwayat Pembayaran" ? 'active' : ''; ?>">
                                        <a href="<?= base_url('riwayat') ?>">
                                            <span class="sub-item <?= isset($subtitle) && $subtitle == "Riwayat Pembayaran" ? 'text-warning' : ''; ?>">Riwayat Pembayaran</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    <?php endif; ?>

                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?= base_url('auth/logout'); ?>">
                        <i class="fas fa-sign-out-alt"></i>
                        <p>Sign Out</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->