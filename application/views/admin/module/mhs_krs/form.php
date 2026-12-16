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
                    <h4 class="card-title">
                        <?= $table; ?>
                        <br>
                        <small>- Untuk MK Bersyarat, Wajib sebelumnya telah mengambil matakuliah yang tertera dan mendapatkan nilai minimal C+</small><br>
                        <small>- Apabila gagal input MK, maka silahkan pilih kembali MK yang ingin diajukan</small>
                    </h4>
                </div>
            </div>
            <div class="card-body px-0">
                <form action="<?= base_url($action); ?>" method="post">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-right" style="width: 2%;"></th>
                                    <th>Kelas</th>
                                    <th>MK Bersyarat</th>
                                    <th>Dosen Pengampu</th>
                                    <th>SKS</th>
                                    <th style="width: 20%;">Jadwal</th>
                                    <th>Kuota</th>
                                    <th>Terisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $semester = 0;
                                foreach ($jadwal as $row) : ?>
                                    <?php if ($row['semester'] != $semester) :
                                        $semester = $row['semester'];  ?>
                                        <tr class="bg-warning p-1">
                                            <td colspan="10" style="height: 40px;">Semester <?= $row['semester']; ?></td>
                                        </tr>
                                    <?php endif; ?>

                                    <?php if ($row['kode_prodi'] != $mahasiswa['kode_prodi']) : ?>
                                        <tr class="bg-primary text-light">
                                        <?php else : ?>
                                        <tr>
                                        <?php endif; ?>
                                        <td class="bg-light text-dark">
                                            <?php
                                            // $row['jadwal_terisi'] = 20;
                                            if ($row['kapasitas'] > $row['jadwal_terisi']) : ?>
                                                <div class="form-check">
                                                    <label class="form-check-label mr-0">
                                                        <input name="jadwal_id[]" class="form-check-input" type="checkbox" value="<?= $row['jadwal_id'] ?>">
                                                        <span class="form-check-sign"></span>
                                                    </label>
                                                    <input type="hidden" name="nim" id="" value="<?= $user['username']; ?>">
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <?php
                                        if ($row['wajib'] == 1) :
                                            $a = "MK Wajib";
                                        else :
                                            $a = "MK Tidak Wajib";
                                        endif; ?>

                                        <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ') (' . $a . ')'; ?></td>
                                        <td><?= $row['nama_mk_bersyarat']; ?></td>
                                        <td><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                                        <td><?= $row['total_sks']; ?></td>
                                        <td><?= $row['nama_ruang'] . '<br>' . hari($row['hari']) . ', ' . substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3); ?></td>
                                        <td><?= $row['kapasitas']; ?></td>
                                        <td><?= $row['jadwal_terisi']; ?></td>
                                        </tr>
                                    <?php
                                endforeach; ?>
                            </tbody>
                        </table>
                        *Kolom berwarna biru merupakan kelas MBKM
                    </div>

                    <div class="text-right">
                        <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-sm btn-secondary mt-1" data-dismiss="modal">Kembali</a>
                        <button type="submit" class="btn btn-sm btn-primary mr-3 mt-1" onclick="return confirm('Anda yakin dengan jadwal yang anda input ini?')">Simpan KRS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>