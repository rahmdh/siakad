<style>
    .sticky-card {
        position: -webkit-sticky;
        /* Untuk browser Safari */
        position: sticky;
        top: 0;
        /* Menempel pada bagian atas layar */
        z-index: 1000;
        /* Atur z-index sesuai kebutuhan */
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>



<div class="container">
    <div class="page-inner">

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">
                        <?= $judul; ?>
                    </h4>
                    <a class="btn btn-primary btn-round ml-auto" href="<?= ($user['role'] != 'mahasiswa') ? base_url($kembali) : 'JavaScript:window.close()'; ?>">
                        <i class="far fa-times-circle"></i>
                        Tutup
                    </a>
                    <?php if ($user['role'] == 'superadmin' || $user['role'] == 'akademik') : ?>
                        <a class="btn btn-primary btn-round ml-2" href="<?= base_url($action_edit); ?>">
                            <i class="far fa-times-circle"></i>
                            Edit
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-12">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Jenis Program</label>
                                            <input type="text" class="form-control" value="<?= $data['jenis_aktivitas'] ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Program Studi</label>
                                            <input type="text" class="form-control" value="<?= $data['nama_prodi'] ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Judul Program</label>
                                    <input type="text" class="form-control" id="judul" name="judul" <?= isset($data['judul']) ? 'value="' . $data['judul'] . '"' : ''; ?> readonly>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Mitra</label>
                                    <?= $data['nama_mitra'] . ' <br> ' . $data['alamat_mitra'] ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Deskripsi Kegiatan Pembelajaran</label>
                                    <?= $data['deskripsi']; ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Kompetensi</label>
                                    <?= $data['kompetensi']; ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Kapasitas</label>
                                    <?= $data['kapasitas']; ?> Peserta
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Mulai Pelaksanaan</label>
                                    <?= date_indo($data['start']) . ' s/d ' . date_indo($data['end']); ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Dosen Pembimbing Lapangan (Pembimbing 1)</label>
                                            <?= $data['nama_dpl1']; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group form-group-default">
                                            <label>Dosen Pembimbing Lapangan (Pembimbing 2)</label>
                                            <?= isset($data['nama_dpl2']) ? $data['nama_dpl2'] : "-"; ?>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <?php if ($data['jenis'] == 21) : ?>
                                    <div class="text-center">
                                        <h6 class="fw-bold">Matakuliah yang ditawarkan</h6>
                                    </div>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode MK</th>
                                                <th>Nama MK</th>
                                                <th>SKS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $tot_sks = 0;
                                            foreach ($list_matakuliah as $row) : ?>
                                                <tr>
                                                    <td><?= $no; ?></td>
                                                    <td><?= $row['asal_kode_mk']; ?></td>
                                                    <td><?= $row['asal_nama_mk']; ?></td>
                                                    <td><?= $row['asal_sks']; ?></td>
                                                </tr>
                                            <?php
                                                $no++;
                                                $tot_sks = $tot_sks + $row['asal_sks'];
                                            endforeach;
                                            ?>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td class="fw-bold">Total SKS</td>
                                                <td class="fw-bold"><?= $data['total_sks']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <hr>
                                <?php endif; ?>
                                <div class="text-center">
                                    <h6 class="fw-bold">Matakuliah Penyetaraan/Konversi</h6>
                                </div>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode MK</th>
                                            <th>Nama MK</th>
                                            <th>Semester</th>
                                            <th>SKS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($list_matakuliah as $row) : ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $row['kode_mk']; ?></td>
                                                <td><?= $row['nama_mk']; ?></td>
                                                <td><?= $row['semester']; ?></td>
                                                <td><?= $row['total_sks']; ?></td>
                                            </tr>
                                        <?php
                                            $no++;
                                        endforeach;
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="fw-bold">Total SKS</td>
                                            <td class="fw-bold"><?= $data['total_sks']; ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>