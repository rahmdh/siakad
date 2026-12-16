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
                        <label for="semester">Semester mulai *</label>
                        <input value="<?= $skala['semester']; ?>" name="semester" type="number" class="form-control" id="semester" placeholder="Semester" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai_huruf">Nilai Huruf *</label>
                        <input value="<?= $skala['nilai_huruf']; ?>" name="nilai_huruf" type="text" class="form-control" id="nilai_huruf" placeholder="Isikan dengan nilai huruf" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai_indeks">Nilai Indeks *</label>
                        <input value="<?= $skala['nilai_indeks']; ?>" name="nilai_indeks" type="text" class="form-control" id="nilai_indeks" placeholder="Isikan dengan nilai indeks" required>
                    </div>
                    <div class="form-group">
                        <label for="bobot_minimum">Bobot Minimum *</label>
                        <input value="<?= $skala['bobot_minimum']; ?>" name="bobot_minimum" type="number" class="form-control" id="bobot_minimum" placeholder="Isikan dengan bobot minimum" required>
                    </div>
                    <div class="form-group">
                        <label for="bobot_maksimum">Bobot maksimum *</label>
                        <input value="<?= $skala['bobot_maksimum']; ?>" name="bobot_maksimum" type="text" class="form-control" id="bobot_maksimum" placeholder="Isikan dengan bobot maksimum" required>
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