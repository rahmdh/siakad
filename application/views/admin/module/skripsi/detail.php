<style>
    span.select2.select2-container.select2-container--bootstrap {
        width: 100% !important;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>
                    <?php if ($this->session->userdata('role') != 'mahasiswa') : ?>
                        <a href="<?= $kembali; ?>" class="btn btn-danger btn-round ml-auto">
                            Kembali</a>
                    <?php endif; ?>
                    <?php if ($this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'akademik') : ?>
                        <?php if ($data == null) : ?>
                            <a href="<?= base_url($action); ?>" class="btn btn-primary btn-round ml-2"><i class="fa fa-plus"></i>
                                Tambahkan Data</a>
                        <?php elseif (isset($data) and $data['status_log'] == 'ajukan') : ?>
                            <button onClick='konfirmasi()' class="btn btn-secondary btn-round ml-2">
                                <i class="far fa-trash-alt"></i> Konfirmasi
                            </button>
                            <button onClick='tolak()' class="btn btn-warning btn-round ml-2">
                                <i class="far fa-trash-alt"></i> Tolak
                            </button>
                            <?php
                            $url = base_url("skripsi/konfirmasi?kode_prodi=$kode_prodi&periode=$periode&id=$data[aktivitas_id]&aksi=");
                            ?>
                            <script>
                                function konfirmasi() {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Ya, konfirmasi!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            if (result.value == true) {
                                                window.location = '<?= $url . 'konfirmasi'; ?>'
                                            }
                                        }
                                    })
                                }
                            </script>
                            <script>
                                function tolak() {
                                    Swal.fire({
                                        title: "Alasan Penolakan Ajuan",
                                        html: '<form action="<?= $url; ?>tolak" method="POST"><textarea name="keterangan" class="form-control" placeholder="Tuliskan alasan penolakan anda disini"></textarea><button type="submit" class="btn btn-primary mt-3">Simpan Data</button>',
                                        showConfirmButton: false,
                                        showCancelButton: true
                                    })
                                }
                            </script>
                        <?php elseif (isset($data) and $data['status_log'] == 'ok') :
                            $url = base_url("skripsi/konfirmasi?kode_prodi=$kode_prodi&periode=$periode&id=$data[aktivitas_id]&aksi=");
                        ?>
                            <button onClick='batal()' class="btn btn-warning btn-round ml-2">
                                Batalkan persetujuan
                            </button>
                            <script>
                                function batal() {
                                    Swal.fire({
                                        title: "Alasan Penolakan Ajuan",
                                        html: '<form action="<?= $url; ?>batal" method="POST"><textarea name="keterangan" class="form-control" placeholder="Tuliskan alasan penolakan anda disini"></textarea><button type="submit" class="btn btn-primary mt-3">Simpan Data</button>',
                                        showConfirmButton: false,
                                        showCancelButton: true
                                    })
                                }
                            </script>
                        <?php elseif (isset($data) and $data['status_log'] == 'batal') : ?>
                            <button onClick='batal()' class="btn btn-danger btn-round ml-2">
                                <i class="far fa-trash-alt"></i> Hapus ajuan
                            </button>
                            <script>
                                function batal() {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, delete it!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            Swal.fire({
                                                title: 'Apakah anda yakin?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, saya yakin!'
                                            }).then((result) => {
                                                if (result.value == true) {
                                                    window.location = '<?= base_url("mhs_skripsi/hapus?id=$data[aktivitas_id]"); ?>'
                                                }
                                            })
                                        }
                                    })
                                }
                            </script>
                        <?php endif; ?>

                    <?php elseif ($this->session->userdata('role') == 'mahasiswa') : ?>
                        <?php if ($data == null) : ?>
                            <a href="<?= base_url($action); ?>" class="btn btn-primary btn-round ml-auto"><i class="fa fa-plus"></i>
                                Tambahkan Data</a>
                        <?php elseif (isset($data) and $data['status_log'] == 'ajukan') : ?>
                            <button onClick='batal()' class="btn btn-danger btn-round ml-auto">
                                <i class="far fa-trash-alt"></i> Batalkan ajuan
                            </button>
                            <script>
                                function batal() {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Ya, batalkan!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            Swal.fire({
                                                title: 'Apakah anda yakin?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, saya yakin!'
                                            }).then((result) => {
                                                if (result.value == true) {
                                                    window.location = '<?= base_url("mhs_skripsi/hapus?id=$data[aktivitas_id]"); ?>'
                                                }
                                            })
                                        }
                                    })
                                }
                            </script>
                        <?php elseif (isset($data) and $data['status_log'] == 'proses') : ?>
                            <button onClick='batal()' class="btn btn-danger btn-round ml-auto">
                                <i class="far fa-trash-alt"></i> Batalkan ajuan
                            </button>
                            <script>
                                function batal() {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, delete it!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            Swal.fire({
                                                title: 'Apakah anda yakin?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, saya yakin!'
                                            }).then((result) => {
                                                if (result.value == true) {
                                                    window.location = '<?= base_url("mhs_skripsi/hapus?aksi=batal&id=$data[aktivitas_id]"); ?>'
                                                }
                                            })
                                        }
                                    })
                                }
                            </script>
                        <?php elseif (isset($data) and ($data['status_log'] == 'tolak' or $data['status_log'] == 'batal')) : ?>
                            <button onClick='batal()' class="btn btn-danger btn-round ml-auto">
                                <i class="far fa-trash-alt"></i> Hapus ajuan
                            </button>
                            <script>
                                function batal() {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Yes, delete it!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            Swal.fire({
                                                title: 'Apakah anda yakin?',
                                                icon: 'warning',
                                                showCancelButton: true,
                                                confirmButtonColor: '#3085d6',
                                                cancelButtonColor: '#d33',
                                                confirmButtonText: 'Ya, saya yakin!'
                                            }).then((result) => {
                                                if (result.value == true) {
                                                    window.location = '<?= base_url("mhs_skripsi/hapus?aksi=batal&id=$data[aktivitas_id]"); ?>'
                                                }
                                            })
                                        }
                                    })
                                }
                            </script>
                            <a href="<?= base_url($action_edit); ?>" class="btn btn-warning btn-round ml-2">
                                Perbaiki Ajuan</a>
                        <?php endif; ?>
                    <?php endif; ?>

                </div>
            </div>
            <div class="card-body">

                <div class="row">
                    <?php $this->load->view('admin/module/skripsi/sidebar', $data); ?>
                    <div class="col-md-9 my-auto">
                        <?php if ($data) : ?>
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th style="padding-left: 0px !important;">Mahasiswa</th>
                                        <th style="padding-left: 0px !important;">: <?= $data['nama_mhs'] . ' - ' . $data['nim'] ?></th>
                                    </tr>
                                    <tr>
                                        <th style="padding-left: 0px !important;">Judul Skripsi</th>
                                        <th style="padding-left: 0px !important;">: <?= $data['judul']; ?></th>
                                    </tr>
                                    <tr>
                                        <th style="padding-left: 0px !important;">Tanggal Pengajuan</th>
                                        <th style="padding-left: 0px !important;">: <?= date_indo($data['tgl_pengajuan']); ?></th>
                                    </tr>
                                    <tr>
                                        <th style="padding-left: 0px !important;">Tanggal Mulai</th>
                                        <th style="padding-left: 0px !important;">: <?= date_indo($data['start']) . ' - ' . $data['periode']; ?></th>
                                    </tr>
                                    <tr>
                                        <th style="padding-left: 0px !important;">Status Pengajuan</th>
                                        <th style="padding-left: 0px !important;">: <span class="badge badge-secondary"><?= $data['status_log']; ?></span></th>
                                    </tr>
                                    <?php if (!empty($data['keterangan'])) : ?>
                                        <tr>
                                            <th style="padding-left: 0px !important;">Keterangan</th>
                                            <th style="padding-left: 0px !important;">: <?= $data['keterangan']; ?></th>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <h4 class="text-success fw-bold">Dosen Pembimbing</h4>
                            <hr>
                            <h6>Dosen Pembimbing 1: <?= isset($dosbing1) ? $dosbing1['nama_dosen'] . '(' . $dosbing1['nidn'] . ')' : ''; ?></h6>
                            <?php if ($data['status_log'] == 'ok' and $user['role'] != 'mahasiswa') : ?>
                                <form action="<?= base_url($aksi_dosbing); ?>" method="post">
                                    <div class="form-group p-0 mb-3">
                                        <select name="dosbing1" class="form-control basic" required>
                                            <option value="">Pilih salah satu dosen dibawah ini</option>
                                            <?php
                                            $option1 = '';
                                            foreach ($dosen as $row) {
                                                if (!empty($dosbing1['nidn'])) :
                                                    $option1 = option($dosbing1['nidn'], $row['nidn']);
                                                endif;
                                            ?>
                                                <option <?= $option1; ?> value="<?= $row['nidn'] ?>"><?= $row['nidn'] . ' - ' . $row['nama']; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <h6>Dosen Pembimbing 2: <?= isset($dosbing2) ? $dosbing2['nama_dosen'] . '(' . $dosbing2['nidn'] . ')' : ''; ?></h6>
                                <div class="form-group p-0 mb-3">
                                    <?php if ($data['status_log'] == 'ok' and $user['role'] != 'mahasiswa') :
                                    ?>
                                        <select name="dosbing2" class="form-control basic">
                                            <option value="">Pilih salah satu dosen dibawah ini</option>
                                            <?php
                                            $option2 = '';
                                            foreach ($dosen as $row) {
                                                if (!empty($dosbing2['nidn'])) :
                                                    $option2 = option($dosbing2['nidn'], $row['nidn']);
                                                endif;
                                            ?>
                                                <option <?= $option2; ?> value="<?= $row['nidn'] ?>"><?= $row['nidn'] . ' - ' . $row['nama']; ?></option>
                                            <?php } ?>
                                        </select>
                                </div>
                                <button class="btn btn-block btn-primary">Simpan Data</button>
                                <?php if (isset($dosbing1)) : ?>
                                    <a href="<?= $aksi_jadwal ?>" class="btn btn-block btn-warning mt-3">Lanjut Input Jadwal Ujian</a>
                                <?php endif; ?>
                            <?php endif; ?>
                                </form>
                            <?php else : ?>
                                <div class="text-center">
                                    <h4>Belum ada riwayat pengajuan judul skripsi</h4>
                                </div>
                            <?php endif; ?>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>