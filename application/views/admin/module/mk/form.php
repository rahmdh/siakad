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
                        <input name="kode_mk" type="text" class="form-control" id="kode_mk" placeholder="Isikan dengan kode matakuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="nama_mk">Nama Matakuliah *</label>
                        <input name="nama_mk" type="text" class="form-control" id="nama_mk" placeholder="Isikan dengan nama matakuliah" required>
                    </div>
                    <div class="form-group">
                        <label for="jenis_mk">Jenis Matakuliah *</label>
                        <select name="jenis_mk" class="form-control" id="jenis_mk" required>
                            <option value="">Pilih jenis mk dibawah ini</option>
                            <?php
                            foreach ($jenis_mk as $row) : ?>
                                <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                            <?php
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="sks_tatapmuka">Bobot Tatap Muka *</label>
                        <input name="sks_tatapmuka" type="number" class="form-control" id="sks_tatapmuka" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_praktek">Bobot Praktikum *</label>
                        <input name="sks_praktek" type="number" class="form-control" id="sks_praktek" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_praktek_lapangan">Bobot Praktek Lapangan *</label>
                        <input name="sks_praktek_lapangan" type="number" class="form-control" id="sks_praktek_lapangan" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="sks_simulasi">Bobot Simulasi *</label>
                        <input name="sks_simulasi" type="number" class="form-control" id="sks_simulasi" value="0" required>
                    </div>
                    <div class="form-group">
                        <label for="metode_pembelajaran">Metode Pembelajaran</label>
                        <input name="metode_pembelajaran" type="text" class="form-control" id="metode_pembelajaran" placeholder="Isikan dengan metode pembelajaran">
                    </div>
                    <div class="form-group">
                        <label for="tgl_mulai">Tanggal Mulai</label>
                        <input name="tgl_mulai" type="date" class="form-control" id="tgl_mulai" placeholder="Isikan dengan Tanggal Mulai">
                    </div>
                    <div class="form-group">
                        <label for="tgl_akhir">Tanggal Akhir</label>
                        <input name="tgl_akhir" type="date" class="form-control" id="tgl_akhir" placeholder="Isikan dengan Tanggal akhir">
                    </div>

                    <div class="form-group">
                        <label for="semester">Semester *</label>
                        <div class="select2-input">
                            <select id="semester" name="semester" class="form-control basic" required>
                                <option value="">Pilih Semester dibawah ini</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                                <option value="8">8</option>
                            </select>
                        </div>
                    </div>

                    <!-- <div class="form-group">
                        <label for="kurikulum">Mulai Periode *</label>
                        <input value="<?= $kurikulum['mulai_berlaku'] ?>" name="kurikulum" type="number" class="form-control" id="kurikulum" placeholder="Isikan dengan Tanggal akhir" readonly>
                    </div> -->
                    <div class="form-group">
                        <label for="wajib">Wajib ? *</label>
                        <select name="wajib" class="form-control" id="wajib" required>
                            <option value="1">Ya</option>
                            <option value="0">Tidak</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="exampleFormControlSelect1">Matakuliah Bersyarat</label>
                        <div class="select2-input">
                            <select name="mk_bersyarat" class="form-control basic" id="exampleFormControlSelect1">
                                <option value="">Pilih salah satu MK terakhir yang wajib diambil untuk mengambil MK ini</option>
                                <?php foreach ($daftar_mk as $row) { ?>
                                    <option value="<?= $row['mk_id'] ?>"><?= $row['nama_mk'] . ' - SEMESTER ' . $row['semester']; ?> </option>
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
                                    <option value="">Pilih salah satu MK terakhir yang wajib diambil untuk mengambil MK ini</option>
                                    <?php foreach ($daftar_mk_old as $row_old) { ?>
                                        <option value="<?= $row_old['mk_id'] ?>"><?= $row_old['nama_mk'] . ' - SEMESTER ' . $row_old['semester']; ?> </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1) . '/index/' . $this->uri->segment(3)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>