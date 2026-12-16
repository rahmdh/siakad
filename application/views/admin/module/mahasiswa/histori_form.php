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
            <form action="<?= $aksi; ?>" method="post">
                <div class="card-body">
                    <div class="form-group row">
                        <label for="nama" class="col-sm-3 col-form-label">Nama mahasiswa *</label>
                        <div class="col-sm-9">
                            <input class="form-control" value="<?= $mahasiswa['nama']; ?>" readonly>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nim" class="col-sm-3 col-form-label">NIM mahasiswa *</label>
                        <div class="col-sm-9">
                            <input name="nim" type="number" class="form-control" id="nim" placeholder="Isikan dengan NIM mahasiswa" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jalur_pendaftaran" class="col-sm-3 col-form-label">Jalur Pendaftaran</label>
                        <div class="col-sm-9">
                            <select name="jalur_pendaftaran" class="form-control" id="jalur_pendaftaran" required>
                                <option value="">Pilih jalur pendaftaran dibawah ini</option>
                                <?php
                                foreach ($jalur_pendaftaran as $row) : ?>
                                    <option <?= option(set_value('jalur_pendaftaran'), $row['id']); ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jenis_pendaftaran" class="col-sm-3 col-form-label">Jenis Pendaftaran *</label>
                        <div class="col-sm-9">
                            <select name="jenis_pendaftaran" class="form-control" id="jenis_pendaftaran" required>
                                <option value="">Pilih jenis pendaftaran dibawah ini</option>
                                <?php
                                foreach ($jenis_pendaftaran as $row) : ?>
                                    <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tgl_masuk_kuliah" class="col-sm-3 col-form-label">Tgl Masuk Kuliah *</label>
                        <div class="col-sm-9">
                            <input name="tgl_masuk_kuliah" type="date" class="form-control" id="tgl_masuk_kuliah" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mulai_semester" class="col-sm-3 col-form-label">Mulai Semester *</label>
                        <div class="col-sm-9">
                            <input name="mulai_semester" type="text" class="form-control" id="mulai_semester" value="<?= $user['semester']; ?>" placeholder="Isi dengan tahun periode perkuliahan" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="kode_prodi" class="col-sm-3 col-form-label">Program Studi *</label>
                        <div class="col-sm-9">
                            <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                <option value="">Pilih prodi dibawah ini</option>
                                <?php
                                foreach ($prodi as $row) : ?>
                                    <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jenis_pembiayaan" class="col-sm-3 col-form-label">Jenis Pembiayaan*</label>
                        <div class="col-sm-9">
                            <select name="jenis_pembiayaan" class="form-control" id="jenis_pembiayaan" required>
                                <option value="">Pilih Jenis Pembiayaan dibawah ini</option>
                                <?php
                                foreach ($jenis_pembiayaan as $row) : ?>
                                    <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row" id="jenis_beasiswa">
                        <label for="jenis_beasiswa" class="col-sm-3 col-form-label">Beasiswa*</label>
                        <div class="col-sm-9">
                            <select name="jenis_beasiswa" class="form-control">
                                <option value="">Wajib dipilih jika pembiayaan dengan beasiswa</option>
                                <?php
                                foreach ($jenis_beasiswa as $row) : ?>
                                    <option value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="jumlah_biaya_masuk" class="col-sm-3 col-form-label">Jumlah Biaya Masuk *</label>
                        <div class="col-sm-9">
                            <input name="jumlah_biaya_masuk" type="text" class="form-control text-left" id="jumlah_biaya_masuk" required>
                        </div>
                    </div>
                    <hr>
                    <h5>Khusus untuk mahasiswa pindahan data dibawah wajib diisi</h5>
                    <!-- <div class="form-group row">
                        <label for="sks_diakui" class="col-sm-3 col-form-label">SKS Hasil Konversi</label>
                        <div class="col-sm-9">
                            <input name="sks_diakui" type="number" class="form-control" id="sks_diakui">
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label for="asal_pt" class="col-sm-3 col-form-label">Kode Asal PT <br>
                            <small>Cari di pddikti.kemdikbud.go.id</small>
                        </label>
                        <div class="col-sm-9">
                            <input name="asal_pt" type="number" class="form-control" id="asal_pt">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_prodi" class="col-sm-3 col-form-label">Kode Asal Prodi <br>
                            <small>Cari di pddikti.kemdikbud.go.id</small>
                        </label>
                        <div class="col-sm-9">
                            <input name="asal_prodi" type="number" class="form-control" id="asal_prodi">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href='<?= $kembali; ?>' class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script>
<script src="<?= base_url('assets/admin') ?>/js/plugin/select2/select2.full.min.js"></script>

<script>
    $('#mulai_semester').inputmask({
        mask: '99999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $("#input_mask_date_time").inputmask("datetime", {
        mask: "y-1-2 h:s:s",
        placeholder: "yyyy-mm-dd hh:mm:ss",
        separator: "-",
        hourFormat: 12
    });

    $("#jumlah_biaya_masuk").inputmask({
        prefix: 'Rp ',
        radixPoint: ',',
        groupSeparator: ".",
        alias: "numeric",
        autoGroup: true,
        digits: 0
    });

    $('#datemask').inputmask('dd/mm/yyyy', {
        'placeholder': 'dd/mm/yyyy'
    })
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectPembiayaan = document.getElementById("jenis_pembiayaan");
        var selectBeasiswa = document.getElementById("jenis_beasiswa");

        selectPembiayaan.addEventListener("change", function() {
            if (selectPembiayaan.value === "3") {
                selectBeasiswa.style.display = "flex";
            } else {
                selectBeasiswa.style.display = "none";
            }
        });

        // Set initial visibility based on the selected role
        if (selectPembiayaan.value === "3") {
            selectBeasiswa.style.display = "flex";
        } else {
            selectBeasiswa.style.display = "none";
        }
    });
</script>