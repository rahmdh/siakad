<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Pilih Program Studi Terlebih Dahulu</h4>
                    <!-- <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Import Data
                    </a> -->
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="get">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kode_prodi">Program Studi *</label>
                                <select name="kode_prodi" class="form-control" id="kode_prodi">
                                    <option value="all">Tampilkan semua prodi</option>
                                    <?php
                                    foreach ($prodi as $row) :
                                        $option = '';
                                        if (isset($kode_prodi)) :
                                            $option = option($kode_prodi, $row['kode_prodi']);
                                        endif; ?>
                                        <option <?= $option; ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mulai_semester">Angkatan *</label>
                                <select name="mulai_semester" class="form-control" id="mulai_semester">
                                    <option value="all">Tampilkan semua angkatan</option>
                                    <?php
                                    foreach ($periode as $row) :
                                        $option1 = '';
                                        if (isset($mulai_semester)) :
                                            $option1 = option($mulai_semester, $row['mulai_semester']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row['mulai_semester']; ?>"><?= substr($row['mulai_semester'], 0, 4); ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i>Filter</button>
                </div>
            </form>
        </div>

        <?php if (isset($kode_prodi) or isset($mulai_semester)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title"><?= $table; ?></h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="mytable" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIM</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Program Studi</th>
                                    <th>Mulai Semester</th>
                                    <th class="text-right" style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIM</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Program Studi</th>
                                    <th>Mulai Semester</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Download Riwayat Pembayaran</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('riwayat/export') ?>" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="start">Mulai dari *</label>
                                <input name="start" type="datetime-local" class="form-control" id="start" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="end">Sampai dengan *</label>
                                <input name="end" type="datetime-local" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="far fa-file-excel mr-1"></i>Download Excel</button>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>

<script>
    $(document).ready(function() {
        $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings) {
            return {
                "iStart": oSettings._iDisplayStart,
                "iEnd": oSettings.fnDisplayEnd(),
                "iLength": oSettings._iDisplayLength,
                "iTotal": oSettings.fnRecordsTotal(),
                "iFilteredTotal": oSettings.fnRecordsDisplay(),
                "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
            };
        };

        var no;
        no = 1;

        var table = $("#mytable").dataTable({
            initComplete: function() {
                var api = this.api();
                $('#mytable_filter input')
                    .off('.DT')
                    .on('input.DT', function() {
                        api.search(this.value).draw();
                    });
            },
            oLanguage: {
                sProcessing: "loading..."
            },
            processing: true,
            serverSide: true,
            ajax: {
                "url": "<?php echo base_url('riwayat/get_produk_json/') . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester ?>",
                "type": "POST"
            },
            columns: [{
                    "data": "id"
                },
                {
                    "data": "nama"
                },
                {
                    "data": "nim"
                },
                {
                    "data": "jenis_kelamin"
                },
                {
                    "data": "nama_prodi"
                },
                {
                    "data": "mulai_semester"
                },
                {
                    "data": "view"
                }
            ],
            order: [
                [5, 'desc'],
                [1, 'asc']
            ],
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                $('td:eq(0)', row).html(index);
            }

        });
    });
</script>