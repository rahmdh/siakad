<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><?= $header; ?></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="mytable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Program Studi</th>
                                        <th>Matakuliah</th>
                                        <th>Jadwal</th>
                                        <th>Dosen Pengampu</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Program Studi</th>
                                        <th>Matakuliah</th>
                                        <th>Jadwal</th>
                                        <th>Dosen Pengampu</th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right"><a href="<?= base_url('app'); ?>" class="btn btn-sm btn-danger">Kembali</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>

<script>
    function formatTimestamp(timestamp) {
        const monthNames = [
            "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];

        const date = new Date(timestamp);
        const day = date.getDate();
        const month = monthNames[date.getMonth()];
        const year = date.getFullYear();
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const seconds = String(date.getSeconds()).padStart(2, '0');

        return `${day} ${month} ${year} ${hours}:${minutes}:${seconds}`;
    }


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
                "url": '<?= base_url("app/dosen_belum_nilai_JSON"); ?>',
                "type": "POST"
            },
            columns: [{
                    "data": "id"
                },
                {
                    "data": "nim"
                },
                {
                    "data": "nama_mhs"
                },
                {
                    "data": "nama_prodi"
                },
                {
                    "data": "nama_mk",
                    "render": function(data, type, row) {
                        return row.kode_mk + ' - ' + row.nama_mk;
                    }
                },
                {
                    "data": "nama_hari",
                    "render": function(data, type, row) {
                        return row.nama_hari + ', ' + row.start + ' s/d ' + row.end;
                    }
                },
                {
                    "data": "nama_dosen", // Menggunakan "data": "nidn"
                    "render": function(data, type, row) {
                        return row.nidn + ' - ' + row.nama_dosen;
                    }
                }
            ],
            order: [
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