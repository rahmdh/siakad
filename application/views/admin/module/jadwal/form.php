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
                                <option value="">Pilih matakuliah dibawah ini</option>
                                <?php
                                foreach ($mk as $row) : ?>
                                    <option value="<?= $row['mk_id']; ?>"><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' - ' . $row['semester'] . ' - ' . $row['nama_jenis_mk']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="nidn">Dosen *</label>
                        <div class="select2-input">
                            <select id="nidn" name="nidn" class="form-control basic" required>
                                <option value="">Pilih Dosen Pengampu dibawah ini</option>
                                <?php
                                foreach ($dosen as $row) : ?>
                                    <option value="<?= $row['nidn']; ?>"><?= $row['nama'] . ' - ' . $row['nidn']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nama_kelas">Kelas *</label>
                        <div class="select2-input">
                            <select id="nama_kelas" name="nama_kelas" class="form-control basic" required>
                                <option value="">Pilih Kelas dibawah ini</option>
                                <?php
                                foreach ($kelas as $row) : ?>
                                    <option value="<?= $row['nama_kelas']; ?>"><?= $row['nama_kelas']; ?></option>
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
                                    <option value="<?= $row['ruang_id']; ?>"><?= $row['nama_ruang']; ?></option>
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
                                        <option value="">Pilih hari dibawah ini</option>
                                        <option value="1">Senin</option>
                                        <option value="2">Selasa</option>
                                        <option value="3">Rabu</option>
                                        <option value="4">Kamis</option>
                                        <option value="5">Jumat</option>
                                        <option value="6">Sabtu</option>
                                        <option value="7">Minggu</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="start">Mulai jam *</label>
                                <input name="start" type="time" class="form-control" id="start" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end">Sampai dengan jam *</label>
                                <input name="end" type="time" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <div class="select2-input">
                            <select id="semester" name="semester" class="form-control basic" required>
                                <option value="">Pilih Semester dibawah ini</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="kapasitas">Kapasitas Kelas *</label>
                        <input name="kapasitas" type="number" class="form-control" id="kapasitas" placeholder="Isikan dengan kapasitas Kelas" required>
                    </div>

                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="mbkm" class="form-check-input" type="checkbox">
                            <span class="form-check-sign">Apakah kelas MBKM ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1) . '/index?kode_prodi=' . $this->uri->segment(3)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>