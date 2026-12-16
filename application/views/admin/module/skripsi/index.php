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
                    <?php if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                        <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Import Data
                        </a>
                        <a href="<?= base_url($action_form); ?>" class="btn btn-sm btn-primary btn-round ml-2">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="get">
                <div class="card-body">
                    <div class="row">
                        <?php if ($this->session->userdata('role') != 'prodi') : ?>
                            <div class="col-md-4">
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
                        <?php endif; ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="periode">Periode Pengajuan *</label>
                                <select name="periode" class="form-control" id="periode">
                                    <option value="all">Tampilkan semua periode pengajuan</option>
                                    <?php
                                    foreach ($periode_list as $row) :
                                        $option1 = '';
                                        if (isset($periode)) :
                                            $option1 = option($periode, $row['periode']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row['periode']; ?>"><?= $row['keterangan']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status_log">Status Pengajuan *</label>
                                <select name="status_log" class="form-control" id="status_log">
                                    <option value="all" <?= option($status_log, 'all') ?>>Tampilkan semua status pengajuan</option>
                                    <option value="ajukan" <?= option($status_log, 'ajukan') ?>>Ajukan</option>
                                    <option value="tolak" <?= option($status_log, 'tolak') ?>>Tolak</option>
                                    <option value="ok" <?= option($status_log, 'ok') ?>>Ok</option>
                                    <option value="finalisasi" <?= option($status_log, 'finalisasi') ?>>Finalisasi</option>
                                    <option value="batal" <?= option($status_log, 'batal') ?>>Batal</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <?php if (isset($kode_prodi) or isset($mulai_semester) or isset($mulai_semester)) : ?>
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
                                    <th>Judul Skripsi</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Periode Mulai</th>
                                    <th>Status</th>
                                    <th class="text-right" style="width: 5%;">Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIM</th>
                                    <th>Judul Skripsi</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Periode Mulai</th>
                                    <th>Status</th>
                                    <th class="text-right">Aksi</th>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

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
                "url": "<?php echo base_url('skripsi/get_produk_json/') . '?kode_prodi=' . $kode_prodi . '&periode=' . $periode . '&status_log=' . $status_log ?>",
                "type": "POST"
            },
            columns: [{
                    "data": "uniqid"
                },
                {
                    "data": "nama_mhs"
                },
                {
                    "data": "nim"
                },
                {
                    "data": "judul"
                },
                {
                    "data": "tgl_pengajuan"
                },
                {
                    "data": "periode"
                },
                {
                    "data": "status"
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