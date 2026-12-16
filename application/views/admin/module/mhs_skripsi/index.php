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
                    <?php if ($data == null) : ?>
                        <a href="<?= base_url($action); ?>" class="btn btn-primary btn-round ml-auto"><i class="fa fa-plus"></i>
                            Tambahkan Data</a>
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
                    <?php elseif (isset($data) and $data['status_log'] == 'tolak') : ?>
                        <a href="<?= base_url($action); ?>" class="btn btn-warning btn-round ml-auto"><i class="fa fa-plus"></i>
                            Perbaiki Data</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">
                        <ul class="list-group list-group-bordered">
                            <li class="list-group-item active">Detail Skripsi</li>
                            <li class="list-group-item">Jadwal Ujian</li>
                        </ul>
                    </div>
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
                                </tbody>
                            </table>
                            <h4 class="text-success fw-bold">Dosen Pembimbing</h4>
                            <hr>
                            <h6>Dosen Pembimbing 1: </h6>
                            <h6>Dosen Pembimbing 2: </h6>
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