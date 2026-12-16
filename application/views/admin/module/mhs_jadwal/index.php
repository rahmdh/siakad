<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<style>
    .datadiri td,
    .datadiri th {
        height: 40px;
    }
</style>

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
                    <h4 class="card-title"><?= $table; ?> </h4>

                    <!-- <a href="<?= base_url('krs/cetak'); ?>" class="btn btn-primary btn-round ml-auto" target="_blank">
                        <i class="fas fa-print"></i>
                        Cetak Jadwal Perkuliahan
                    </a> -->
                </div>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Dosen Pengampu</th>
                                <th>SKS</th>
                                <th style="width: 25%;">Jadwal</th>
                                <th>E-Learning</th>
                                <th>RPS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($krs as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                                    <td><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                                    <td><?= $row['total_sks']; ?></td>
                                    <td><?= hari($row['hari']) . ', ' . substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3); ?></td>
                                    <td>
                                        <?php if ($row['link'] !== null) : ?>
                                            <a href="<?= $row['link']; ?>" class="btn btn-primary btn-link pl-0" target="_blank">
                                                Link</a>
                                            <br>
                                            <small>Token: <?= $row['token']; ?></small>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($row['rps'] !== null) : ?>
                                            <a href="<?= base_url('assets/rps/' . $row['rps']) ?>" class="btn btn-primary btn-sm btn-round ml-auto" target="_blank"><i class="fa fa-download"></i>
                                                Unduh Data</a>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>