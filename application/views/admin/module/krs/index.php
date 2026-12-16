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


        <?php
        foreach ($khssemester as $row) : ?>
            <div id="accordion">
                <div class="card mb-2">
                    <div class="card-header" id="heading<?= $row['semester']; ?>">
                        <h5 class="mb-0">
                            <button class="btn btn-link" data-toggle="collapse" data-target="#collapse<?= $row['semester']; ?>" aria-expanded="true" aria-controls="collapse<?= $row['semester']; ?>">
                                Kartu Hasil Studi (<?= $row['keterangan']; ?>)
                            </button>
                        </h5>
                    </div>

                    <div id="collapse<?= $row['semester']; ?>" class="collapse" aria-labelledby="heading<?= $row['semester']; ?>" data-parent="#accordion">
                        <div class="card-body">

                            <table class="table table-bordered datadiri">
                                <tbody>
                                    <tr class="bg-light p-1 text-center">
                                        <td colspan="4" style="height: 60px;"><b>KHS Periode </b></td>
                                    </tr>

                                    <tr>
                                        <th style="width:20%;"><b>Nama Mahasiswa</b></th>
                                        <td style="width:30%;"><?= $mahasiswa['nama'] . ' - ' . $mahasiswa['nim']; ?></td>
                                        <td><b>Periode</b></td>
                                        <td><?= $this->session->userdata('periode'); ?></td>
                                    </tr>
                                    <tr>
                                        <th><b>Program Studi</b></th>
                                        <td><?= $mahasiswa['nama_prodi']; ?></td>
                                        <th><b>IPS Lalu</b></th>
                                        <td>Larry the Bird</td>
                                    </tr>
                                    <tr>
                                        <th><b>Semester</b></th>
                                        <td><?= $mahasiswa['total_semester']; ?></td>
                                        <td><b>Batas SKS</b></td>
                                        <td>@twitter</td>
                                    </tr>
                                </tbody>
                            </table>

                            <hr>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kelas</th>
                                            <th>Dosen Pengampu</th>
                                            <th>SKS</th>
                                            <th style="width: 25%;">Jadwal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $khs = $this->M_Khs->get($row['nim'], $row['semester']);
                                        $no = 1;
                                        foreach ($khs as $row1) : ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $row1['kode_mk'] . ' - ' . $row1['nama_mk'] . ' (Kelas ' . $row1['nama_kelas'] . ')'; ?></td>
                                                <td><?= $row1['nama_dosen'] . ' (' . $row1['nidn'] . ')'; ?></td>
                                                <td><?= $row1['total_sks']; ?></td>
                                                <td><?= hari($row1['hari']) . ', ' . substr($row1['start'], 0, -3) . ' - ' . substr($row1['end'], 0, -3); ?></td>
                                            </tr>
                                        <?php
                                            $no++;
                                        endforeach; ?>
                                        <!-- <tr class="bg-light p-1 text-center">
                                        <td colspan="6"><b>Total SKS yang diajukan adalah <?= $total_sks['total_sks']; ?> SKS</b></td>
                                    </tr> -->
                                    </tbody>
                                </table>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>