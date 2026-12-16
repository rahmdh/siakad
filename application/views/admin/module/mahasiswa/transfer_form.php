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
            <form action="<?= $aksi; ?>" method="post">
                <div class="card-body">
                    <div class="form-group row">
                        <label for="nama" class="col-sm-3 col-form-label">Nama mahasiswa *</label>
                        <div class="col-sm-9">
                            <input class="form-control" value="<?= $mahasiswa['nama']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nim" class="col-sm-3 col-form-label">NIM mahasiswa *</label>
                        <div class="col-sm-9">
                            <input class="form-control" value="<?= $nim; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_kode_mk" class="col-sm-3 col-form-label">Kode MK Asal</label>
                        <div class="col-sm-9">
                            <input name="asal_kode_mk" type="text" class="form-control" id="asal_kode_mk" value="<?= set_value('asal_kode_mk'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_nama_mk" class="col-sm-3 col-form-label">Nama MK Asal</label>
                        <div class="col-sm-9">
                            <input name="asal_nama_mk" type="text" class="form-control" id="asal_nama_mk" value="<?= set_value('asal_nama_mk'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_sks" class="col-sm-3 col-form-label">SKS Asal</label>
                        <div class="col-sm-9">
                            <input name="asal_sks" type="number" class="form-control" id="asal_sks" value="<?= set_value('asal_sks'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_nilai_huruf" class="col-sm-3 col-form-label">Nilai Huruf Asal</label>
                        <div class="col-sm-9">
                            <input name="asal_nilai_huruf" type="text" class="form-control" id="asal_nilai_huruf" value="<?= set_value('asal_nilai_huruf'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="diakui_mk_id" class="col-sm-3 col-form-label">Matakuliah yang diakui</label>
                        <div class="col-sm-9">
                            <select name="diakui_mk_id" class="form-control basic" id="diakui_mk_id" required>
                                <option value="">Pilih Matakuliah yang diakui dibawah ini</option>
                                <?php
                                foreach ($mk as $row) : ?>
                                    <option <?= option(set_value('diakui_mk_id'), $row['mk_id']); ?> value="<?= $row['mk_id']; ?>"><?= $row['nama_mk'] . ' - ' . $row['kode_mk'] . ' | ' . $row['total_sks'] . ' SKS'; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="diakui_nilai_angka" class="col-sm-3 col-form-label">Nilai Angka diakui</label>
                        <div class="col-sm-9">
                            <input name="diakui_nilai_angka" type="number" class="form-control" id="diakui_nilai_angka" value="<?= set_value('diakui_nilai_angka'); ?>" required>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label for="diakui_nilai_huruf" class="col-sm-3 col-form-label">Diakui Nilai Huruf</label>
                        <div class="col-sm-9">
                            <select name="diakui_nilai_huruf" class="form-control basic" id="diakui_nilai_huruf" required>
                                <option value="">Pilih Nilai Huruf yang diakui dibawah ini</option>
                                <?php
                                foreach ($skala as $row) : ?>
                                    <option <?= option(set_value('diakui_nilai_huruf'), $row['nilai_huruf']); ?> value="<?= $row['nilai_huruf']; ?>"><?= $row['nilai_huruf'] . ' | ' . $row['nilai_indeks']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div> -->
                </div>
                <div class="card-footer">
                    <a href='<?= $kembali; ?>' class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>