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
                        <label for="semester">Semester *</label>
                        <input value="<?= $periode['semester']; ?>" name="semester" type="number" class="form-control" id="semester" placeholder="Contoh 20191" maxlength="5" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan *</label>
                        <input value="<?= $periode['keterangan']; ?>" name="keterangan" type="text" class="form-control" id="keterangan" placeholder="Contoh 2019 / 2020 Ganjil" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_awal_kuliah">Tanggal Awal Kuliah *</label>
                        <input value="<?= $periode['tgl_awal_kuliah']; ?>" name="tgl_awal_kuliah" type="date" class="form-control" id="tgl_awal_kuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir_kuliah">Tanggal Akhir Kuliah *</label>
                        <input value="<?= $periode['tgl_akhir_kuliah']; ?>" name="tgl_akhir_kuliah" type="date" class="form-control" id="tgl_akhir_kuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai_krs">Tanggal Mulai KRS *</label>
                        <input value="<?= $periode['tgl_mulai_krs']; ?>" name="tgl_mulai_krs" type="date" class="form-control" id="tgl_mulai_krs" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir_krs">Tanggal Akhir KRS *</label>
                        <input value="<?= $periode['tgl_akhir_krs']; ?>" name="tgl_akhir_krs" type="date" class="form-control" id="tgl_akhir_krs" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai_nilai">Tanggal Mulai Nilai *</label>
                        <input value="<?= $periode['tgl_mulai_nilai']; ?>" name="tgl_mulai_nilai" type="date" class="form-control" id="tgl_mulai_nilai" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir_nilai">Tanggal Akhir Nilai *</label>
                        <input value="<?= $periode['tgl_akhir_nilai']; ?>" name="tgl_akhir_nilai" type="date" class="form-control" id="tgl_akhir_nilai" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai_bayar">Tanggal Mulai Bayar *</label>
                        <input value="<?= $periode['tgl_mulai_bayar']; ?>" name="tgl_mulai_bayar" type="date" class="form-control" id="tgl_mulai_bayar" required>
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir_bayar">Tanggal Akhir Bayar *</label>
                        <input value="<?= $periode['tgl_akhir_bayar']; ?>" name="tgl_akhir_bayar" type="date" class="form-control" id="tgl_akhir_bayar" required>
                    </div>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($periode['status']); ?>>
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