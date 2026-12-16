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
                        <label for="nama">Nama Dosen *</label>
                        <input name="nama" type="text" class="form-control" id="nama" placeholder="Isikan dengan nama dosen" required>
                    </div>
                    <div class="form-group">
                        <label for="nidn">NIDN / NIDK / NUP / No Registrasi Lainnya *</label>
                        <input name="nidn" type="number" class="form-control" id="nidn" placeholder="Isikan dengan kode registrasi dosen" required>
                        <!-- <small id="nidn" class="form-text text-muted">Pastikan NIDN / NIDK / NUP / No Registrasi yang diinput sudah diperiksa dengan benar, karena NIDN / NIDK / NUP / No Registrasi yang telah diinput <b>tidak bisa</b> diperbaiki kembali.</small> -->
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Jenis Kelamin *</label>
                        <select name="jk" class="form-control" id="exampleFormControlSelect1" required>
                            <option value="l">Laki-laki</option>
                            <option value="p">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="homebase">Homebase</label>
                        <select name="homebase" class="form-control" id="homebase">
                            <option value="">Pilih prodi dibawah ini</option>
                            <?php
                            foreach ($prodi as $row) : ?>
                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                            <?php
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" checked>
                            <span class="form-check-sign">Aktif ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>