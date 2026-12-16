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
                        <label for="kategori">Kategori pertanyaan *</label>
                        <input value="<?= $data['kategori']; ?>" name="kategori" type="text" class="form-control" id="kategori" placeholder="Kategori pertanyaan" required>
                    </div>
                    <div class="form-group">
                        <label for="no">No pertanyaan*</label>
                        <input value="<?= $data['no']; ?>" name="no" type="number" class="form-control" id="no" placeholder="No pertanyaan">
                    </div>
                    <div class="form-group">
                        <label for="pertanyaan">Pertanyaan *</label>
                        <input value="<?= $data['pertanyaan']; ?>" name="pertanyaan" type="text" class="form-control" id="pertanyaan" placeholder="pertanyaan">
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($data['status']); ?>>
                            <span class="form-check-sign">Aktif ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($back); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>