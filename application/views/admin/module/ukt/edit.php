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
                        <label for="ukt">Biaya UKT *</label>
                        <input value="<?= $data['ukt']; ?>" name="ukt" type="text" class="form-control" id="ukt" placeholder="Biaya UKT" required>
                    </div>
                    <div class="form-group">
                        <label for="mulai_semester">Mulai Semester *</label>
                        <input value="<?= $data['mulai_semester']; ?>" name="mulai_semester" type="text" class="form-control" id="mulai_semester" placeholder="Mulai semester UKT" required>
                    </div>
                </div>
                <div class="card-footer">
					<a href="<?= base_url($this->uri->segment(1) . '/view/'.$nim.'?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
