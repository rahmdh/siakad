<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<script>
    function newWindow(url) {
        popupWindow = window.open(
            url,
            'popUpWindow', 'height=600,width=1200,left=30,top=50,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
    }
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Matakuliah</th>
                                <th>Program Studi</th>
                                <th>Semester</th>
                                <th>Jumlah Mahasiswa</th>
                                <th>Jadwal</th>
                                <th>E-Learning</th>
                                <th>RPS</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                                    <td><?= $row['nama_prodi']; ?></td>
                                    <td><?= $row['semester']; ?></td>
                                    <?php
                                    $terisi = $this->db->query("
                                        SELECT COUNT(*) terisi FROM krs WHERE jadwal_id = '" . $row['jadwal_id'] . "'
                                        ")->row_array();
                                    ?>
                                    <td><?= $terisi['terisi']; ?></td>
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
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <a href="<?= base_url('dosen_jadwal/cetak_mhs?jadwal_id=' . $row['jadwal_id'] . '&mk_id=' . $row['mk_id'] . '&nama_kelas=' . $row['nama_kelas'] . '&kode_prodi=' . $row['kode_prodi'] . '&semester=' . $row['periode']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Absen Mahasiswa">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <a href="<?= base_url('dosen_jadwal/cetak_dosen?jadwal_id=' . $row['jadwal_id'] . '&mk_id=' . $row['mk_id'] . '&nama_kelas=' . $row['nama_kelas'] . '&kode_prodi=' . $row['kode_prodi'] . '&semester=' . $row['periode']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Absen Dosen">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            <a href="<?= base_url("dosen_jadwal/form_lms?jadwal_id=$row[jadwal_id]"); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Form E-Learning">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                            <a href="<?= base_url("dosen_jadwal/form_rps?jadwal_id=$row[jadwal_id]"); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Form RPS">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>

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