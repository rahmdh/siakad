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
                        <label for="nama">Nama survei *</label>
                        <input value="<?= $data['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="nama survei" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan *</label>
                        <textarea cols="30" rows="10" name="keterangan" class="form-control" id="keterangan"><?= $data['keterangan']; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="periode">Periode *</label>
                        <input value="<?= $data['periode']; ?>" name="periode" type="number" class="form-control" id="periode" placeholder="periode">
                    </div>
                    <div class="form-group">
                        <label for="jadwal">Jadwal survei *</label>
                        <div class="row">
                            <div class="col-md-5">
                                <input value="<?= $data['start']; ?>" name="start" type="date" class="form-control" id="start" required>
                            </div>
                            <div class="col-md-2">Sampai dengan</div>
                            <div class="col-md-5">
                                <input value="<?= $data['end']; ?>" name="end" type="date" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>
                    <?php if ($user['role'] != 'prodi') : ?>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Program Studi <br>
                                <small style="font-size:10px;">Klik mouse bersamaan dengan klik Ctrl jika ingin memilih lebih dari 1 program studi</small>
                            </label>
                            <select name="kode_prodi[]" class="form-control" id="exampleFormControlSelect1" multiple>
                                <option value="all">Semua prodi</option>
                                <?php foreach ($prodi as $row) { ?>
                                    <option value="<?= $row['kode_prodi'] ?>" <?php echo in_array($row['kode_prodi'], $selected_prodi) ? 'selected' : ''; ?>><?= $row['nama_prodi']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($data['status']); ?>>
                            <span class="form-check-sign">Aktif ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-secondary" data-dismiss="modal">&laquo; Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>