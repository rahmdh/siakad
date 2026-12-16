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
                    <h4 class="card-title">Pilih filter yang diinginkan</h4>
                    <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                        <i class="fas fa-upload"></i>
                        Import Data
                    </a>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="get">
                <div class="card-body">
                    <div class="row">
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="periode_buat">Periode Tagihan *</label>
                                <select name="periode_buat" class="form-control" id="periode_buat">
                                    <option value="all">Tampilkan semua</option>
                                    <?php
                                    foreach ($periode as $row) :
                                        $option1 = '';
                                        if (isset($periode_buat)) :
                                            $option1 = option($periode_buat, $row['periode_buat']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row['periode_buat']; ?>"><?= $row['periode_buat']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status_mhs">Status *</label>
                                <select name="status_mhs" class="form-control" id="status_mhs">
                                    <option <?= option($status_mhs, 'all') ?> value="all">Tampilkan semua status</option>
                                    <option <?= option($status_mhs, 'paid') ?> value="paid">paid</option>
                                    <option <?= option($status_mhs, 'unpaid') ?> value="unpaid">unpaid</option>
                                    <option <?= option($status_mhs, 'reversal') ?> value="reversal">reversal</option>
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
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>No Bayar (VA)</th>
                                <th>Batas Bayar</th>
                                <th>Nominal Bayar</th>
                                <th>Periode</th>
                                <th>Status Bayar</th>
                                <th class="text-right" style="width: 5%;">Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>No Bayar (VA)</th>
                                <th>Batas Bayar</th>
                                <th>Nominal Bayar</th>
                                <th>Periode</th>
                                <th>Status Bayar</th>
                                <th class="text-right" style="width: 5%;">Aksi</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Perpanjang Tagihan Pembayaran Periode Ini</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('tagihan/perpanjang') ?>" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group px-0">
                                <label for="start">Mulai dari *</label>
                                <input name="start" type="datetime-local" class="form-control" id="start" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group px-0">
                                <label for="end">Sampai dengan *</label>
                                <input name="end" type="datetime-local" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Apakah Anda yakin?')"> Perpanjang masa pembayaran</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Download Tagihan Pembayaran</h4>
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('tagihan/export') ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 px-0">
                            <div class="form-group">
                                <label for="start">Mulai dari *</label>
                                <input name="start" type="datetime-local" class="form-control" id="start" required>
                            </div>
                        </div>
                        <div class="col-md-6 px-0">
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
                "url": '<?= base_url("tagihan/get_produk_json?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs"); ?>',
                "type": "POST"
            },
            columns: [{
                    "data": "id"
                },
                {
                    "data": "nim"
                },
                {
                    "data": "nama"
                },
                {
                    "data": "no_bayar"
                },
                {
                    "data": "end"
                },
                {
                    "data": "total_nominal"
                },
                {
                    "data": "semester"
                },
                {
                    "data": "status_bayar"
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