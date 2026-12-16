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

        <div class="card card-with-nav">
            <?php $this->load->view('admin/module/dosen_mbkm/card-header'); ?>

            <form action="<?= base_url($action); ?>" method="POST">
                <div class="card-body">
                    <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                            <div class="row justify-content-end mt-3">
                                <div class="col-md-12">

                                    <table class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIM</th>
                                                <th>Program Studi</th>
                                                <th>Angkatan</th>
                                                <th>Nama</th>
                                                <th>Semester</th>
                                                <th>Status Persetujuan</th>
                                                <th>Diverifikasi Oleh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($daftar_peserta as $row) : ?>
                                                <tr>
                                                    <td><?= $no; ?></td>
                                                    <td>
                                                        <?= $row['nim']; ?>
                                                        <input type="hidden" id="uniqid" name="uniqid[]" value="<?= $row['uniqid']; ?>" readonly>
                                                        <input type="hidden" id="nim" name="nim[]" value="<?= $row['nim']; ?>" readonly>
                                                        <input type="hidden" name="aktivitas_id" value="<?= $row['aktivitas_id']; ?>" readonly>
                                                        <input type="hidden" name="status_old[]" value="<?= $row['status']; ?>" readonly>
                                                    </td>
                                                    <td><?= $row['nama_prodi']; ?></td>
                                                    <td><?= $row['mulai_semester']; ?></td>
                                                    <td><?= $row['nama_mhs']; ?></td>
                                                    <td><?= $row['periode']; ?></td>
                                                    <td>
                                                        <select name="status[]" class="form-control" id="status" required>
                                                            <option <?= option($row['status'], 'ajukan'); ?> value="">Diajukan</option>
                                                            <option <?= option($row['status'], 'tolak'); ?> value="tolak">Ditolak</option>
                                                            <option <?= option($row['status'], 'setuju'); ?> value="setuju">Disetujui</option>
                                                        </select>
                                                    </td>
                                                    <td><?= $row['nama_akun']; ?></td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endforeach;
                                            ?>
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <div class="card-footer text-right">
                    <a class="btn btn-danger" href="<?= base_url($kembali); ?>">&laquo; Kembali</a>
                    <button type="submit" class="btn btn-success" onclick="return confirm('Anda yakin ?')">Simpan</button>
                </div>
            </form>

        </div>

    </div>
</div>