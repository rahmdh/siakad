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
            <?= form_open_multipart($action); ?>
            <div class="card-body">

                <?php
                if (!empty(validation_errors())) : ?>
                    <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
                <?php
                endif; ?>

                <div class="form-group row">
                    <label for="link" class="col-sm-3 col-form-label">Jadwal *</label>
                    <div class="col-sm-9">
                        <?= $data['kode_mk'] . ' - ' . $data['nama_mk'] . ' (Kelas ' . $data['nama_kelas'] . ')'; ?><br>
                        Program Studi: <?= $data['nama_prodi']; ?><br>
                        Semester: <?= $data['semester']; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label for="file">File *</label> <br>
                    <?php if ($data['rps'] !== null) : ?>
                        <a href="<?= base_url("assets/rps/$data[rps]"); ?>" class="btn btn-sm btn-primary">Unduh File Lama</a>
                        <hr>
                    <?php endif; ?>
                    <input name="dokumen" type="file" class="form-control-file" id="dokumen" required>
                    <input name="tes" type="hidden" value="1" readonly>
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