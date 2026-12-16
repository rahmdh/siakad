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
                        <label for="nama_kelas">Nama_kelas Kelas *</label>
                        <input value="<?= $kelas['nama_kelas']; ?>" name="nama_kelas" type="text" class="form-control" id="nama_kelas" placeholder="Isikan dengan Nama Kelas" maxlength="5" required>
                    </div>
                    <div class="form-group">
                        <label for="mode_kelas">Mode Kuliah *</label>
                        <select name="mode_kelas" class="form-control" id="mode_kelas" required>
                            <option <?= option($kelas['mode_kelas'], ''); ?> value="">Pilih mode kelas dibawah ini</option>
                            <option <?= option($kelas['mode_kelas'], 'O'); ?> value="O">Online</option>
                            <option <?= option($kelas['mode_kelas'], 'F'); ?> value="F">Offline</option>
                            <option <?= option($kelas['mode_kelas'], 'M'); ?> value="M">Campuran</option>
                        </select>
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