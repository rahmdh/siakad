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
                        <label for="nama">Nama kurikulum *</label>
                        <input value="<?= $kurikulum['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="Isikan dengan nama kurikulum" required>
                    </div>
                    <div class="form-group">
                        <label for="mulai_berlaku">Mulai berlaku *</label>
                        <input value="<?= $kurikulum['mulai_berlaku']; ?>" name="mulai_berlaku" type="number" class="form-control" id="mulai_berlaku" placeholder="Isikan dengan kode periode mulai berlaku kurikulum" required>
                    </div>
                    <!-- <div class="form-group">
                        <label for="sks_wajib">SKS wajib *</label>
                        <input value="<?= $kurikulum['sks_wajib']; ?>" name="sks_wajib" type="number" class="form-control" id="sks_wajib" placeholder="Isikan dengan jumlah sks yang wajib ditempuh" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_pilihan">SKS pilihan *</label>
                        <input value="<?= $kurikulum['sks_pilihan']; ?>" name="sks_pilihan" type="number" class="form-control" id="sks_pilihan" placeholder="Isikan dengan jumlah sks yang pilihan ditempuh" required>
                    </div> -->
                    <div class="form-group">
                        <label for="kode_prodi">Program Studi *</label>
                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                            <?php
                            foreach ($prodi as $row) : ?>
                                <option <?= option($kurikulum['kode_prodi'], $row['kode_prodi']); ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                            <?php
                            endforeach; ?>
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