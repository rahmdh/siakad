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

        <div class="card card-with-nav">
            <?php $this->load->view('admin/module/dosen_mbkm/card-header'); ?>
            <div class="card-body">
                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-12">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Jenis Program</label>
                                            <input type="text" class="form-control" value="<?= $data['jenis_aktivitas'] ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Program Studi</label>
                                            <input type="text" class="form-control" value="<?= $data['nama_prodi'] ?>" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Judul Program</label>
                                    <input type="text" class="form-control" id="judul" name="judul" <?= isset($data['judul']) ? 'value="' . $data['judul'] . '"' : ''; ?> readonly>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Mitra</label>
                                    <?= $data['nama_mitra'] . ' <br> ' . $data['alamat_mitra'] ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Deskripsi Kegiatan Pembelajaran</label>
                                    <?= $data['deskripsi']; ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Kompetensi</label>
                                    <?= $data['kompetensi']; ?>
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Kapasitas</label>
                                    <?= $data['kapasitas']; ?> Peserta
                                </div>

                                <div class="form-group form-group-default">
                                    <label>Mulai Pelaksanaan</label>
                                    <?= date_indo($data['start']) . ' s/d ' . date_indo($data['end']); ?>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group form-group-default">
                                            <label>Dosen Pembimbing Lapangan (Pembimbing 1)</label>
                                            <?= $data['nama_dpl1']; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group form-group-default">
                                            <label>Dosen Pembimbing Lapangan (Pembimbing 2)</label>
                                            <?= isset($data['nama_dpl2']) ? $data['nama_dpl2'] : "-"; ?>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <?php if ($data['jenis'] == 21) : ?>
                                    <div class="text-center">
                                        <h6 class="fw-bold">Matakuliah yang ditawarkan</h6>
                                    </div>
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode MK</th>
                                                <th>Nama MK</th>
                                                <th>SKS</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            $tot_sks = 0;
                                            foreach ($list_matakuliah as $row) : ?>
                                                <tr>
                                                    <td><?= $no; ?></td>
                                                    <td><?= $row['asal_kode_mk']; ?></td>
                                                    <td><?= $row['asal_nama_mk']; ?></td>
                                                    <td><?= $row['asal_sks']; ?></td>
                                                </tr>
                                            <?php
                                                $no++;
                                                $tot_sks = $tot_sks + $row['asal_sks'];
                                            endforeach;
                                            ?>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                                <td class="fw-bold">Total SKS</td>
                                                <td class="fw-bold"><?= $data['total_sks']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <hr>
                                <?php endif; ?>
                                <div class="text-center">
                                    <h6 class="fw-bold">Matakuliah Penyetaraan/Konversi</h6>
                                </div>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode MK</th>
                                            <th>Nama MK</th>
                                            <th>Semester</th>
                                            <th>SKS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($list_matakuliah as $row) : ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $row['kode_mk']; ?></td>
                                                <td><?= $row['nama_mk']; ?></td>
                                                <td><?= $row['semester']; ?></td>
                                                <td><?= $row['total_sks']; ?></td>
                                            </tr>
                                        <?php
                                            $no++;
                                        endforeach;
                                        ?>
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="fw-bold">Total SKS</td>
                                            <td class="fw-bold"><?= $data['total_sks']; ?></td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="card-footer">

                <a class="btn btn-primary btn-round ml-auto" href="<?= base_url($kembali); ?>">
                    <i class="far fa-times-circle"></i>
                    Kembali
                </a>
            </div>

        </div>

    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script>
<script src="<?= base_url('assets/admin') ?>/js/plugin/select2/select2.full.min.js"></script>

<script>
    $('#nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#ayah_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#ibu_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#wali_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#nisn').inputmask({
        mask: '9999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#npwp').inputmask({
        mask: '9',
        repeat: 15,
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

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
    $(document).ready(function() {
        $("#kecamatan").select2({
            theme: "bootstrap",
            ajax: {
                url: "<?= base_url('mhs_profil/getDataWilayah') ?>",
                type: "post",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        searchTerm: params.term // search term
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }
        });

        var data = {
            id: <?= $data['kecamatan']; ?>,
            text: '<?= $data['nm_wil']; ?>'
        };

        var newOption = new Option(data.text, data.id, false, true);
        $('#kecamatan').append(newOption).trigger('change');
    });
</script>