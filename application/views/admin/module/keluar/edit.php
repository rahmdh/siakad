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
                        <label for="nim">NIM *</label>
                        <input value="<?= $keluar['nim']; ?>" name="nim" type="text" class="form-control" id="nim" placeholder="Isikan dengan NIM" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_keluar">Jenis Keluar *</label>
                        <select name="jenis_keluar" class="form-control" id="exampleFormControlSelect1" required>
                            <option value="">Pilih salah satu jenis keluar dibawah ini</option>
                            <?php
                            foreach ($jenis_keluar as $row) : ?>
                                <option <?= option($keluar['jenis_keluar'], $row['id']); ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                            <?php
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tgl_keluar">Tanggal Keluar *</label>
                        <input value="<?= $keluar['tgl_keluar']; ?>" name="tgl_keluar" type="date" class="form-control" id="tgl_keluar" placeholder="Isikan dengan tgl_keluar" required>
                    </div>
                    <div class="form-group">
                        <label for="semester_keluar">Periode Semester Keluar *</label>
                        <input value="<?= $keluar['semester_keluar']; ?>" name="semester_keluar" type="number" class="form-control" id="semester_keluar" placeholder="Contoh 20201" required>
                    </div>

                    <div class="form-group">
                        <label for="sk_yudisium">SK Yudisium</label>
                        <input value="<?= $keluar['sk_yudisium']; ?>" name="sk_yudisium" type="text" class="form-control" id="sk_yudisium">
                    </div>
                    <div class="form-group">
                        <label for="tgl_sk_yudisium">Tanggal SK Yudisium</label>
                        <input value="<?= $keluar['tgl_sk_yudisium']; ?>" name="tgl_sk_yudisium" type="date" class="form-control" id="tgl_sk_yudisium">
                    </div>
                    <div class="form-group">
                        <label for="ipk">IPK</label>
                        <input value="<?= $keluar['ipk']; ?>" name="ipk" type="text" class="form-control" id="ipk">
                    </div>
                    <div class="form-group">
                        <label for="no_ijazah">No Ijazah</label>
                        <input value="<?= $keluar['no_ijazah']; ?>" name="no_ijazah" type="text" class="form-control" id="no_ijazah">
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <input value="<?= $keluar['keterangan']; ?>" name="keterangan" type="text" class="form-control" id="keterangan">
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= $kembali; ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>