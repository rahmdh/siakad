<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">

<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">

        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <!-- Filter -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Filter Pengajuan Pembukaan KRS</h4>
            </div>

            <form action="<?= base_url('pengajuan_krs'); ?>" method="get">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kode_prodi">Program Studi</label>
                                <select name="kode_prodi" class="form-control" id="kode_prodi">
                                    <option value="all">Tampilkan semua prodi</option>

                                    <?php foreach ($prodi as $row): ?>
                                        <option
                                            value="<?= $row['kode_prodi']; ?>"
                                            <?= option($kode_prodi, $row['kode_prodi']); ?>>
                                            <?= $row['nama_prodi']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="periode">Periode Pengajuan</label>
                                <select name="periode" class="form-control" id="periode">
                                    <option value="all">Tampilkan semua periode</option>

                                    <?php foreach ($periode_list as $row): ?>
                                        <option
                                            value="<?= $row['semester']; ?>"
                                            <?= option($periode, $row['semester']); ?>>
                                            <?= !empty($row['keterangan'])
                                                ? $row['keterangan']
                                                : $row['semester']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status Pengajuan</label>
                                <select name="status" class="form-control" id="status">
                                    <option value="all" <?= option($status, 'all'); ?>>
                                        Tampilkan semua status
                                    </option>
                                    <option value="diajukan" <?= option($status, 'diajukan'); ?>>
                                        Menunggu Verifikasi
                                    </option>
                                    <option value="disetujui" <?= option($status, 'disetujui'); ?>>
                                        Disetujui
                                    </option>
                                    <option value="ditolak" <?= option($status, 'ditolak'); ?>>
                                        Ditolak
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>

                    <?php if (!empty($jumlah_menunggu)): ?>
                        <span class="badge badge-warning ml-2">
                            <?= $jumlah_menunggu; ?> Menunggu Verifikasi
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="mytable" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Program Studi</th>
                                <th>Periode</th>
                                <th>Pengajuan</th>
                                <th>Status</th>
                                <th class="text-right" style="width: 5%;">Aksi</th>
                            </tr>
                        </thead>

                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Program Studi</th>
                                <th>Periode</th>
                                <th>Pengajuan</th>
                                <th>Status</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="<?= base_url('assets/admin/js/core/jquery.3.2.1.min.js'); ?>"></script>
<script src="<?= base_url('assets/admin/js/plugin/datatables/datatables.min.js'); ?>"></script>

<script>
    $(document).ready(function() {
        $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings) {
            return {
                iStart: oSettings._iDisplayStart,
                iEnd: oSettings.fnDisplayEnd(),
                iLength: oSettings._iDisplayLength,
                iTotal: oSettings.fnRecordsTotal(),
                iFilteredTotal: oSettings.fnRecordsDisplay(),
                iPage: Math.ceil(
                    oSettings._iDisplayStart / oSettings._iDisplayLength
                ),
                iTotalPages: Math.ceil(
                    oSettings.fnRecordsDisplay() / oSettings._iDisplayLength
                )
            };
        };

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
                url: "<?= base_url('pengajuan_krs/get_data'); ?>",
                type: "POST",
                data: function(d) {
                    d.kode_prodi = "<?= html_escape($kode_prodi); ?>";
                    d.periode = "<?= html_escape($periode); ?>";
                    d.status = "<?= html_escape($status); ?>";
                }
            },

            columns: [{
                    data: "id"
                },
                {
                    data: "mahasiswa"
                },
                {
                    data: "nama_prodi",
                    render: function(data, type, row) {
                        if (!data) {
                            return '-';
                        }

                        return (
                            '<div style="min-width: 140px; white-space: normal;">' +
                            data +
                            '</div>'
                        );
                    }
                },
                {
                    data: "periode"
                },
                {
                    data: "date_diajukan"
                },
                {
                    data: "status"
                },
                {
                    data: "view",
                    orderable: false,
                    searchable: false,
                    className: "text-right"
                }
            ],

            order: [
                [4, 'desc'],
                [1, 'asc']
            ],

            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;

                var index =
                    page * length +
                    (iDisplayIndex + 1);

                $('td:eq(0)', row).html(index);
            }
        });
    });
</script>