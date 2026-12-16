<style>
    .sticky-card {
        position: -webkit-sticky;
        /* Untuk browser Safari */
        position: sticky;
        top: 0;
        /* Menempel pada bagian atas layar */
        z-index: 1000;
        /* Atur z-index sesuai kebutuhan */
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>


<script>
    function newWindow(url) {
        popupWindow = window.open(
            url,
            'popUpWindow', 'height=600,width=1200,left=30,top=50,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
    }
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>

        <div class="card card-with-nav">
            <?php $this->load->view('admin/module/mbkm/card-header'); ?>
            <div class="card-body">
                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-12">

                                <form action="<?= base_url($action); ?>" method="post">
                                    <!-- INFORMASI UMUM -->
                                    <p class="text-danger">Pastikan Mitra anda terdaftar terlebih dahulu. Jika belum maka inputkan data mitra di Menu MBKM, Submenu Mitra</p>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group form-group-default">
                                                <label>Jenis Program</label>
                                                <select name="jenis" class="form-control" id="jenis" required>
                                                    <option value="">Pilih jenis program dibawah ini</option>
                                                    <?php
                                                    foreach ($jenis_aktivitas as $row) : ?>
                                                        <option <?= isset($data['jenis']) ? option($data['jenis'], $row['id']) : option(set_value('jenis'), $row['id']); ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                                    <?php
                                                    endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <?php if ($user['role'] != 'prodi') : ?>
                                            <div class="col-md-6">
                                                <div class="form-group form-group-default">
                                                    <label>Program Studi</label>
                                                    <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                                        <option value="">Pilih program studi dibawah ini</option>
                                                        <?php
                                                        foreach ($prodi as $row) : ?>
                                                            <option <?= isset($data['kode_prodi']) ? option($data['kode_prodi'], $row['kode_prodi']) : option(set_value('kode_prodi'), $row['kode_prodi']); ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                                        <?php
                                                        endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>


                                    <div class="form-group form-group-default">
                                        <label>Judul Program</label>
                                        <input type="text" class="form-control" id="judul" name="judul" <?= isset($data['judul']) ? 'value="' . $data['judul'] . '"' : ''; ?> required>
                                    </div>
                                    <div class="form-group form-group-default">
                                        <label>Mitra</label>
                                        <select name="mitra" class="form-control basic" id="mitra" required>
                                            <option value="">Pilih mitra dibawah ini</option>
                                            <?php
                                            foreach ($mitra as $row) : ?>
                                                <option <?= isset($data['mitra']) ? option($data['mitra'], $row['uniqid']) : option(set_value('uniqid'), $row['uniqid']); ?> value="<?= $row['uniqid']; ?>"><?= $row['nama']; ?></option>
                                            <?php
                                            endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group form-group-default" id="prodi-container" style="display: none;">
                                        <label>Program Studi Tujuan</label>
                                        <input type="text" class="form-control" id="prodi" name="prodi" <?= isset($data['prodi']) ? 'value="' . $data['prodi'] . '"' : ''; ?>>
                                    </div>

                                    <div class="form-group form-group-default">
                                        <label>Deskripsi Kegiatan Pembelajaran</label>
                                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="8"><?= isset($data['deskripsi']) ? $data['deskripsi'] : set_value('deskripsi'); ?></textarea>
                                    </div>

                                    <div class="form-group form-group-default">
                                        <label>Kompetensi</label>
                                        <textarea name="kompetensi" id="kompetensi" class="form-control" rows="8"><?= isset($data['kompetensi']) ? $data['kompetensi'] : set_value('kompetensi'); ?></textarea>
                                    </div>

                                    <div class="form-group form-group-default">
                                        <label>Kapasitas</label>
                                        <input type="number" class="form-control" id="kapasitas" name="kapasitas" <?= isset($data['kapasitas']) ? 'value="' . $data['kapasitas'] . '"' : ''; ?> required>
                                    </div>

                                    <div class="form-group form-group-default">
                                        <label>Mulai Pelaksanaan</label>
                                        <div class="row">
                                            <div class="col-md-5">
                                                <input type="date" class="form-control" id="start" name="start" <?= isset($data['start']) ? 'value="' . $data['start'] . '"' : ''; ?> required>
                                            </div>
                                            <div class="col-md-2 text-center pt-2">S/D</div>
                                            <div class="col-md-5">
                                                <input type="date" class="form-control" id="end" name="end" <?= isset($data['end']) ? 'value="' . $data['end'] . '"' : ''; ?> required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group form-group-default">
                                                <label>Dosen Pembimbing Lapangan (Pembimbing 1)</label>
                                                <select name="dpl1" class="form-control basic" id="dpl1" required>
                                                    <option value="">Pilih pembimbing 1 dibawah ini</option>
                                                    <?php
                                                    foreach ($dosen as $row) : ?>
                                                        <option <?= isset($data['dpl1']) ? option($data['dpl1'], $row['nidn']) : option(set_value('nidn'), $row['nidn']); ?> value="<?= $row['nidn']; ?>"><?= $row['nama']; ?></option>
                                                    <?php
                                                    endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                            <div class="form-group form-group-default">
                                                <label>Dosen Pembimbing Lapangan (Pembimbing 2)
                                                    <br>
                                                    <small>*Tidak wajib</small>
                                                </label>
                                                <select name="dpl2" class="form-control basic" id="dpl2">
                                                    <option value="">Pilih pembimbing 2 dibawah ini</option>
                                                    <?php
                                                    foreach ($dosen as $row) : ?>
                                                        <option <?= isset($data['dpl2']) ? option($data['dpl2'], $row['nidn']) : option(set_value('nidn'), $row['nidn']); ?> value="<?= $row['nidn']; ?>"><?= $row['nama']; ?></option>
                                                    <?php
                                                    endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-left mt-3 mb-3">
                                        <a class="btn btn-danger" href="<?= base_url($kembali); ?>">&laquo; Kembali</a>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>

                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectJenis = document.getElementById("jenis");
        var prodiContainer = document.getElementById("prodi-container");
        var prodiInput = document.getElementById("prodi");

        selectJenis.addEventListener("change", function() {
            if (selectJenis.value === "21") {
                prodiContainer.style.display = "block";
                prodiInput.setAttribute("required", "required");
                prodiInput.focus();
            } else {
                prodiContainer.style.display = "none";
                prodiInput.removeAttribute("required");
                prodiInput.value = ''; // Reset value if needed
            }
        });

        // Set initial visibility based on the selected role
        if (selectJenis.value === "21") {
            prodiContainer.style.display = "block";
            prodiInput.setAttribute("required", "required");
        } else {
            prodiContainer.style.display = "none";
            prodiInput.removeAttribute("required");
        }
    });
</script>