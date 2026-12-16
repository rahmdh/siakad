<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $form; ?></h4>
                </div>
            </div>
            <form action="<?= $action; ?>" method="post">
                <div class="card-body">

                    <div class="form-group row">
                        <label for="link" class="col-sm-3 col-form-label">Jadwal *</label>
                        <div class="col-sm-9">
                            <?= $data['kode_mk'] . ' - ' . $data['nama_mk'] . ' (Kelas ' . $data['nama_kelas'] . ')'; ?><br>
                            <?= $data['nama_prodi']; ?><br>
                            <?= $data['semester']; ?>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="link" class="col-sm-3 col-form-label">Link E-Learning *</label>
                        <div class="col-sm-9">
                            <input name="link" type="url" class="form-control" id="link" value="<?= !empty($data['link']) ? $data['link'] : set_value('link'); ?>" placeholder="https://www.google.com/" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="token" class="col-sm-3 col-form-label">Token E-Learning *</label>
                        <div class="col-sm-9">
                            <input name="token" type="text" class="form-control" id="token" value="<?= !empty($data['token']) ? $data['token'] : set_value('token'); ?>">
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <a href="<?= $kembali; ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>