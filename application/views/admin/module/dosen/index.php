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
                    <h4 class="card-title"><?= $table; ?></h4>
                    <?php if ($this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'fakultas') : ?>
                        <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Import Data
                        </a>
                        <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-2">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="mytable">
                        <thead>
                            <tr>
                                <?php if ($this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'fakultas') : ?>
                                    <th class="text-center" style="width: 5%;">Action</th>
                                <?php endif; ?>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No Registrasi</th>
                                <th>Jenis Kelamin</th>
                                <th>Homebase</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>

<script>
    var userRole = "<?php echo $this->session->userdata('role'); ?>";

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

        var columns = [{
                "data": "id"
            },
            {
                "data": "nama"
            },
            {
                "data": "nidn"
            },
            {
                "data": "jk"
            },
            {
                "data": "nama_prodi"
            },
            {
                "data": "status"
            }
        ];

        // Tambahkan kolom view sebagai kolom pertama jika bukan fakultas
        if (userRole !== 'fakultas') {
            columns.unshift({
                "data": "view"
            }); // Tambahkan kolom view di posisi pertama
        }

        // var no;
        // no = 1;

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
                "url": "<?php echo base_url() . 'index.php/dosen/get_produk_json' ?>",
                "type": "POST"
            },
            columns: columns,
            order: [
                [1, 'asc']
            ],
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                var nomorUrutIndex = userRole !== 'fakultas' ? 1 : 0;
                $('td:eq(' + nomorUrutIndex + ')', row).html(index); // Mengisi kolom nomor urut
            }

        });
    });
</script>