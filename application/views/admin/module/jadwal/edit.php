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
                    <h4 class="card-title"><?= $form; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="mk_id">Matakuliah *</label>
                        <div class="select2-input">
                            <select id="mk_id" name="mk_id" class="form-control basic" required>
                                <option <?= option($jadwal['mk_id'], ''); ?> value="">Pilih matakuliah dibawah ini</option>
                                <?php
                                foreach ($mk as $row) : ?>
                                    <option <?= option($jadwal['mk_id'], $row['mk_id']); ?> value="<?= $row['mk_id']; ?>"><?= $row['kode_mk'] . ' - ' . $row['nama_mk']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="nidn">Dosen *</label>
                        <div class="select2-input">
                            <select id="nidn" name="nidn" class="form-control basic" required>
                                <option <?= option($jadwal['nidn'], ''); ?> value="">Pilih Dosen Pengampu dibawah ini</option>
                                <?php
                                foreach ($dosen as $row) : ?>
                                    <option <?= option($jadwal['nidn'], $row['nidn']); ?> value="<?= $row['nidn']; ?>"><?= $row['nama'] . ' - ' . $row['nidn']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_kelas">Kelas *</label>
                        <div class="select2-input">
                            <select id="nama_kelas" name="nama_kelas" class="form-control basic" required>
                                <option <?= option($jadwal['nama_kelas'], ''); ?> value="">Pilih Kelas dibawah ini</option>
                                <?php
                                foreach ($kelas as $row) : ?>
                                    <option <?= option($jadwal['nama_kelas'], $row['nama_kelas']); ?> value="<?= $row['nama_kelas']; ?>"><?= $row['nama_kelas']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="ruang_id">Ruangan *</label>
                        <div class="select2-input">
                            <select id="ruang_id" name="ruang_id" class="form-control basic" required>
                                <option value="">Pilih ruangan dibawah ini</option>
                                <?php
                                foreach ($ruang as $row) : ?>
                                    <option <?= option($jadwal['ruang_id'], $row['ruang_id']); ?> value="<?= $row['ruang_id']; ?>"><?= $row['nama_ruang']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="hari">Hari *</label>
                                <div class="select2-input">
                                    <select id="hari" name="hari" class="form-control basic" required>
                                        <option <?= option($jadwal['hari'], ''); ?> value="">Pilih hari dibawah ini</option>
                                        <option <?= option($jadwal['hari'], '1'); ?> value="1">Senin</option>
                                        <option <?= option($jadwal['hari'], '2'); ?> value="2">Selasa</option>
                                        <option <?= option($jadwal['hari'], '3'); ?> value="3">Rabu</option>
                                        <option <?= option($jadwal['hari'], '4'); ?> value="4">Kamis</option>
                                        <option <?= option($jadwal['hari'], '5'); ?> value="5">Jumat</option>
                                        <option <?= option($jadwal['hari'], '6'); ?> value="6">Sabtu</option>
                                        <option <?= option($jadwal['hari'], '7'); ?> value="7">Minggu</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="start">Mulai jam *</label>
                                <input value="<?= $jadwal['start']; ?>" name="start" type="time" class="form-control" id="start" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end">Sampai dengan jam *</label>
                                <input value="<?= $jadwal['end']; ?>" name="end" type="time" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <div class="select2-input">
                            <select id="semester" name="semester" class="form-control basic" required>
                                <option <?= option($jadwal['semester'], ''); ?> value="">Pilih Semester dibawah ini</option>
                                <option <?= option($jadwal['semester'], '1'); ?> value="1">1</option>
                                <option <?= option($jadwal['semester'], '2'); ?> value="2">2</option>
                                <option <?= option($jadwal['semester'], '3'); ?> value="3">3</option>
                                <option <?= option($jadwal['semester'], '4'); ?> value="4">4</option>
                                <option <?= option($jadwal['semester'], '5'); ?> value="5">5</option>
                                <option <?= option($jadwal['semester'], '6'); ?> value="6">6</option>
                                <option <?= option($jadwal['semester'], '7'); ?> value="7">7</option>
                                <option <?= option($jadwal['semester'], '8'); ?> value="8">8</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="kapasitas">Kapasitas Kelas *</label>
                        <input value="<?= $jadwal['kapasitas']; ?>" name="kapasitas" type="number" class="form-control" id="kapasitas" placeholder="Isikan dengan kapasitas Kelas" required>
                    </div>

                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="mbkm" class="form-check-input" type="checkbox" <?= check_mbkm($jadwal['mbkm']); ?>>
                            <span class="form-check-sign">Apakah kelas MBKM ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1) . '/index?kode_prodi=' . $jadwal['kode_prodi']); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>