<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?> <br>
                        <small><?= $mk['nama_mk'] . ' (' . $mk['kode_mk'] . ') - ' . $mk['total_sks'] . ' SKS'; ?></small>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <?php if ($user['semester'] == $getsemester and (($now >= $start) and ($now <= $end))) : ?>
                    <form action="<?= base_url($action); ?>" method="post">
                        <input type="hidden" name="tes" value="tes">
                    <?php endif; ?>
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Mahasiswa</th>
                                    <th>Matakuliah</th>
                                    <th>Nilai Angka</th>
                                    <th>Nilai Huruf</th>
                                    <th>Nilai Indeks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = $this->M_Nilai->getnilai($getjadwal_id, $getmk_id, $getnama_kelas, $getprodi, $getsemester, $user['username']);
                                foreach ($data as $row) : ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['nama_mhs'] . ' - ' . $row['nim']; ?></td>
                                        <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                                        <td style="width:130px;">
                                            <?php
                                            if (empty($row['nilai_angka'])) :
                                                $row['nilai_angka'] = 0;
                                            endif;
                                            if ($user['semester'] == $row['semester'] and (($now >= $start) and ($now <= $end))) : ?>
                                                <input type="text" class="form-control" name="nilai_angka[]" id="nilai_angka" value="<?= $row['nilai_angka']; ?>" required>
                                                <input type="hidden" name="krs_id[]" value="<?= $row['krs_id']; ?>" readonly>
                                                <input type="hidden" name="nim[]" value="<?= $row['nim']; ?>" readonly>
                                            <?php else : ?>
                                                <?= $row['nilai_angka']; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $row['nilai_huruf']; ?></td>
                                        <td><?= $row['nilai_indeks']; ?></td>
                                    </tr>
                                <?php
                                    $no++;
                                endforeach; ?>

                                <?php if ($user['semester'] == $getsemester and (($now >= $start) and ($now <= $end))) : ?>
                                    <tr>
                                        <td colspan="8" class="text-right"><button type="submit" class="btn btn-sm btn-primary">Simpan</button></td>
                                    </tr>
                                <?php endif; ?>

                            </tbody>

                        </table>
                    </div>
                    <?php if ($user['semester'] == $getsemester and (($now > $start) and ($now < $end))) : ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?= base_url($excel); ?>" class="btn btn-success">Export Excel</a>
        <a class="btn btn-danger" href="JavaScript:window.close()"> Tutup
        </a>

    </div>
</div>