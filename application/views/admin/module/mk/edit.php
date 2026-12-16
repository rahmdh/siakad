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
                        <label for="kode_mk">Kode Matakuliah *</label>
                        <input value="<?= $mk['kode_mk']; ?>" name="kode_mk" type="text" class="form-control" id="kode_mk" placeholder="Isikan dengan kode matakuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_mk">Nama Matakuliah *</label>
                        <input value="<?= $mk['nama_mk']; ?>" name="nama_mk" type="text" class="form-control" id="nama_mk" placeholder="Isikan dengan nama matakuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_mk">Jenis Matakuliah *</label>
                        <select name="jenis_mk" class="form-control" id="jenis_mk" required>
                            <option value="">Pilih jenis mk dibawah ini</option>
                            <?php
                            foreach ($jenis_mk as $row) : ?>
                                <option <?= option($mk['jenis_mk'], $row['id']); ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                            <?php
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sks_tatapmuka">Bobot Tatap Muka *</label>
                        <input value="<?= $mk['sks_tatapmuka']; ?>" name="sks_tatapmuka" type="number" class="form-control" id="sks_tatapmuka" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_praktek">Bobot Praktikum *</label>
                        <input value="<?= $mk['sks_praktek']; ?>" name="sks_praktek" type="number" class="form-control" id="sks_praktek" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_praktek_lapangan">Bobot Praktek Lapangan *</label>
                        <input value="<?= $mk['sks_praktek_lapangan']; ?>" name="sks_praktek_lapangan" type="number" class="form-control" id="sks_praktek_lapangan" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_simulasi">Bobot Simulasi *</label>
                        <input value="<?= $mk['sks_simulasi']; ?>" name="sks_simulasi" type="number" class="form-control" id="sks_simulasi" required>
                    </div>
                    <div class="form-group">
                        <label for="metode_pembelajaran">Metode Pembelajaran</label>
                        <input value="<?= $mk['metode_pembelajaran']; ?>" name="metode_pembelajaran" type="text" class="form-control" id="metode_pembelajaran" placeholder="Isikan dengan metode pembelajaran">
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai">Tanggal Mulai</label>
                        <input value="<?= $mk['tgl_mulai']; ?>" name="tgl_mulai" type="date" class="form-control" id="tgl_mulai" placeholder="Isikan dengan Tanggal Mulai">
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir">Tanggal Akhir</label>
                        <input value="<?= $mk['tgl_akhir']; ?>" name="tgl_akhir" type="date" class="form-control" id="tgl_akhir" placeholder="Isikan dengan Tanggal akhir">
                    </div>
                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <div class="select2-input">
                            <select id="semester" name="semester" class="form-control basic" required>
                                <option <?= option($mk['semester'], ''); ?> value="">Pilih Semester dibawah ini</option>
                                <option <?= option($mk['semester'], '1'); ?> value="1">1</option>
                                <option <?= option($mk['semester'], '2'); ?> value="2">2</option>
                                <option <?= option($mk['semester'], '3'); ?> value="3">3</option>
                                <option <?= option($mk['semester'], '4'); ?> value="4">4</option>
                                <option <?= option($mk['semester'], '5'); ?> value="5">5</option>
                                <option <?= option($mk['semester'], '6'); ?> value="6">6</option>
                                <option <?= option($mk['semester'], '7'); ?> value="7">7</option>
                                <option <?= option($mk['semester'], '8'); ?> value="8">8</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="form-group">
                        <label for="kurikulum">Mulai Periode *</label>
                        <input value="<?= $mk['kurikulum']; ?>" name="kurikulum" type="number" class="form-control" id="kurikulum" placeholder="Isikan dengan Tanggal akhir" readonly>
                        <input value="<?= $mk['mk_id']; ?>" name="mk_id" type="hidden" id="mk_id" readonly>
                    </div> -->
                    <div class="form-group">
                        <label for="wajib">Wajib ? *</label>
                        <select name="wajib" class="form-control" id="wajib" required>
                            <option <?= option($mk['wajib'], '1'); ?> value="1">Ya</option>
                            <option <?= option($mk['wajib'], '0'); ?> value="0">Tidak</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Matakuliah Bersyarat</label>
                        <div class="select2-input">
                            <select name="mk_bersyarat" class="form-control basic" id="exampleFormControlSelect1">
                                <option <?= option($mk['mk_bersyarat'], '') ?> value="">Pilih salah satu MK terakhir yang wajib diambil untuk mengambil MK ini</option>
                                <?php foreach ($daftar_mk as $row) { ?>
                                    <option <?= option($mk['mk_bersyarat'], $row['mk_id']) ?> value="<?= $row['mk_id'] ?>"><?= $row['nama_mk'] . ' - SEMESTER ' . $row['semester']; ?> </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <?php if (isset($list_kurikulum[1])) : ?>
                        <div class="form-group">
                            <label for="exampleFormControlSelect2">Matakuliah Bersyarat Kurikulum Sebelum <br>
                                <small>*Jika ada</small></label>
                            <div class="select2-input">
                                <select name="mk_bersyarat_old" class="form-control basic" id="exampleFormControlSelect2">
                                    <option <?= option($mk['mk_bersyarat_old'], '') ?> value="">Pilih salah satu MK terakhir yang wajib diambil untuk mengambil MK ini</option>
                                    <?php foreach ($daftar_mk_old as $row_old) { ?>
                                        <option <?= option($mk['mk_bersyarat_old'], $row_old['mk_id']) ?> value="<?= $row_old['mk_id'] ?>"><?= $row_old['nama_mk'] . ' - SEMESTER ' . $row_old['semester']; ?> </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- <div class="form-group">
                        <label for="kurikulum">Program Studi *</label>
                        <input value="<?= $mk['kode_prodi']; ?>" name="kurikulum" type="text" class="form-control" id="kurikulum" placeholder="Isikan dengan Tanggal akhir" readonly>
                    </div> -->
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1) . '/index/' . $this->uri->segment(3)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>