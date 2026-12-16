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
                    <h4 class="card-title"><?= $table; ?>
                        <br>
                        <small>Matakuliah : <?= $jadwal['nama_mk'] . '-' . $jadwal['kode_mk']; ?></small> <br>
                        <small>Dosen : <?= $jadwal['nama_dosen'] ?></small>
                    </h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <p>
                        Assalamualaikum wr. wb. <br>
                        Para mahasiswa sekalian, berikut adalah formulir Kuesioner, angket kepuasan Mahasiswa terhadap layanan Kinerja Dosen Mengajar pada Sultan Abdurrahman Kepulauan Riau. Kesioner ini bersifat tertutup. <b>Segala data identitas maupun hasil kuesioner Anda bersifat rahasia dan terlindungi keamanannya.</b><br>
                        Mohon diisi dengan baik dan jujur karena hasil kesimpulan kuesioner ini akan digunakan untuk perbaikan dan peningkatan layanan kepada Mahasiswa STAIN Sultan Abdurrahman Kepulauan Riau.
                        Atas Perhatiannya disampaikan Terimakasih.
                    </p>
                    <hr>
                    <?php
                    $kategori_old = '';
                    foreach ($data as $row) : ?>
                        <?php if ($kategori_old != $row['kategori']) :
                            echo '
                            <div class="form-group mt-3">
                            <span class="font-weight-bold">' . $row['kategori'] . '</span>
                            </div>';
                        endif; ?>

                        <div class="form-check">
                            <label class="font-weight-normal"><?= $row['no'] . '.' . $row['pertanyaan']; ?></label><br />
                            <input type="hidden" name="edom_tanya_id[]" value="<?= $row['uniqid']; ?>" readonly>
                            <input type="hidden" name="tes" value="0">
                            <label class="form-check-label">
                                <input class="form-check-input class<?= $row['no']; ?>" type="checkbox" name="jawaban[]" value="1" <?= $var = !empty($row['jawaban']) ? ' disabled' : 'required'; ?> <?= check_siswa($row['jawaban'], '1'); ?>>
                                <span class="form-check-sign font-weight-normal">Sangat Kurang</span>
                                <?php if (!empty($row['jawaban'])) : ?>
                                    <input type="hidden" name="jawaban[]" value="<?= $row['jawaban']; ?>" readonly>
                                <?php endif; ?>
                            </label>
                            <label class="form-check-label ml-3">
                                <input class="form-check-input class<?= $row['no']; ?>" type="checkbox" name="jawaban[]" value="2" <?= $var = !empty($row['jawaban']) ? 'disabled' : 'required' ?> <?= check_siswa($row['jawaban'], '2'); ?>>
                                <span class="form-check-sign font-weight-normal">Kurang</span>
                            </label>
                            <label class="form-check-label ml-3">
                                <input class="form-check-input class<?= $row['no']; ?>" type="checkbox" name="jawaban[]" value="3" <?= $var = !empty($row['jawaban']) ? 'disabled' : 'required' ?> <?= check_siswa($row['jawaban'], '3'); ?>>
                                <span class="form-check-sign font-weight-normal">Baik</span>
                            </label>
                            <label class="form-check-label ml-3">
                                <input class="form-check-input class<?= $row['no']; ?>" type="checkbox" name="jawaban[]" value="4" <?= $var = !empty($row['jawaban']) ? 'disabled' : 'required' ?> <?= check_siswa($row['jawaban'], '4'); ?>>
                                <span class="form-check-sign font-weight-normal">Sangat Baik</span>
                            </label>
                        </div>
                    <?php
                        $kategori_old = $row['kategori'];
                    endforeach; ?>

                </div>
                <div class="card-footer">
                    <a class="btn btn-danger btn-round" href="<?= base_url('mhs_khs'); ?>">
                        Kembali
                    </a>
                    <?php if ($data_belum > 0) : ?>
                        <button type="submit" class="btn btn-primary btn-round ml-2" id="checkBtn" onclick="return confirm('Apakah anda yakin ? Data yang sudah disubmit tidak bisa diperbaiki kembali')">Simpan</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

    </div>
</div>

<!--   Core JS Files   -->
<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script>
    // the selector will match all input controls of type :checkbox
    // and attach a click event handler 
    $("input:checkbox").on('click', function() {
        // in the handler, 'this' refers to the box clicked on
        var $box = $(this);
        if ($box.is(":checked")) {
            // the name of the box is retrieved using the .attr() method
            // as it is assumed and expected to be immutable
            var group = "input:checkbox[class='" + $box.attr("class") + "']";
            // the checked state of the group/box on the other hand will change
            // and the current value is retrieved using .prop() method
            $(group).prop("checked", false);
            $box.prop("checked", true);
        } else {
            $box.prop("checked", false);
        }
    });
</script>

<script>
    jQuery(function($) {
        var requiredCheckboxes = $(':checkbox[required]');
        requiredCheckboxes.on('change', function(e) {
            var checkboxGroup = requiredCheckboxes.filter('[class="' + $(this).attr('class') + '"]');
            var isChecked = checkboxGroup.is(':checked');
            checkboxGroup.prop('required', !isChecked);
        });
        requiredCheckboxes.trigger('change');
    });
</script>