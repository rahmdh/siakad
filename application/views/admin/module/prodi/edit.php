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
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama_prodi">Nama Program Studi *</label>
                        <input value="<?= $prodi['nama_prodi']; ?>" name="nama_prodi" type="text" class="form-control" id="nama_prodi" placeholder="Nama Program Studi" required>
                    </div>
                    <div class="form-group">
                        <label for="kode_prodi">Kode Program Studi *</label>
                        <input value="<?= $prodi['kode_prodi']; ?>" name="kode_prodi" type="number" class="form-control" id="kode_prodi" placeholder="Isikan dengan kode prodi" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Fakultas</label>
                        <select name="fakultasId" class="form-control" id="exampleFormControlSelect1">
                            <option value="">Pilih salah satu fakultas dibawah ini</option>
                            <?php foreach ($fakultas as $row) { ?>
                                <option <?= option($prodi['fakultasId'], $row['uniqid']) ?> value="<?= $row['uniqid'] ?>"><?= $row['kode'] . ' - ' . $row['nama']; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($prodi['status']); ?>>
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