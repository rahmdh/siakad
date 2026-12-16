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
                        <label for="nama">Nama Mitra *</label>
                        <input value="<?= $data['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="Nama Mitra" required>
                    </div>
                    <div class="form-group">
                        <label for="kode_pt">Kode Perguruan Tinggi</label>
                        <input name="kode_pt" type="text" class="form-control" id="kode_pt" value="<?= $data['kode_pt']; ?>" placeholder="Wajib diisi jika mitra merupakan perguruan tinggi" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Mitra *</label>
                        <textarea name="alamat" id="alamat" class="form-control"><?= $data['alamat']; ?></textarea>
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($data['status']); ?>>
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