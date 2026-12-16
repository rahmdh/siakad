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

                    <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                        <i class="far fa-edit"></i>
                        Perbaiki Profile
                    </a>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-4">
                            <?php if (empty($data['foto'])) :
                                $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                            else :
                                $img = base_url('assets/profile/' . $data['foto']);
                            endif; ?>
                            <img src="<?= $img; ?>" alt="" class=" w-100">
                        </div>
                        <div class="col-md-8">
                            <div class="row">

                                <div class="col-5 border-bottom p-1 strong text-primary">No Registrasi</div>
                                <div class="col-1">:</div>
                                <div class="col-6 border-bottom p-1"><?= $data['nidn']; ?></div>

                                <div class="col-5 border-bottom p-1 strong text-primary">Nama Dosen</div>
                                <div class="col-1">:</div>
                                <div class="col-6 border-bottom p-1"><?= $data['nama']; ?></div>

                                <div class="col-5 border-bottom p-1 strong text-primary">Email</div>
                                <div class="col-1">:</div>
                                <div class="col-6 border-bottom p-1"><?= $data['email']; ?></div>

                                <div class="col-5 border-bottom p-1 strong text-primary">No Whatsapp</div>
                                <div class="col-1">:</div>
                                <div class="col-6 border-bottom p-1"><?= $data['no_hp']; ?></div>

                                <div class="col-5 border-bottom p-1 strong text-primary">Jenis Kelamin</div>
                                <div class="col-1">:</div>
                                <div class="col-6 border-bottom p-1"><?= jk($data['jk']); ?></div>


                                <div class="col-12 border-bottom p-1 strong text-light text-center bg-primary">Homebase : <?= $data['nama_prodi']; ?></div>

                            </div>
                        </div>

                    </div>

                </div>
            </form>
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