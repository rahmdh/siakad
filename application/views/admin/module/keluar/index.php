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
                    <!-- <a href="<?= base_url($action_update); ?>" class="btn btn-sm btn-warning btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Update Data
                    </a> -->
                    <?php if ($this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'fakultas') : ?>
                        <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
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
                        <?php endif; ?>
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
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <?php
        if (isset($kode_prodi) or isset($mulai_semester)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">
                            <?php if ($kode_prodi == 'all') : ?>
                                Daftar mahasiswa seluruh program studi
                            <?php else : ?>
                                Daftar Mahasiswa di Program Studi <?= $data_prodi['nama_prodi']; ?>
                            <?php endif; ?>
                        </h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="mytable" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <?php if ($this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'fakultas') : ?>
                                        <th class="text-center" style="width: 5%;">Action</th>
                                    <?php endif; ?>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Jenis Keluar</th>
                                    <th>Tanggal Keluar</th>
                                    <th>Semester Keluar</th>
                                    <th>Program Studi</th>
                                </tr>
                            </thead>

                        </table>
                    </div>
                </div>
            </div>
        <?php
        endif; ?>
    </div>
</div>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="<?= base_url('assets/admin/'); ?>js/plugin/datatables/datatables.min.js"></script>

<?php if ($this->session->userdata('role') != 'prodi' and $this->session->userdata('role') != 'fakultas') : ?>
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
                    "url": "<?php echo base_url('keluar/get_produk_json/') . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester ?>",
                    "type": "POST"
                },
                columns: [{
                        "data": "view"
                    },
                    {
                        "data": "keluar_id"
                    },
                    {
                        "data": "nim"
                    },
                    {
                        "data": "nama_mhs"
                    },
                    {
                        "data": "nama"
                    },
                    {
                        "data": "tgl_keluar"
                    },
                    {
                        "data": "semester_keluar"
                    },
                    {
                        "data": "nama_prodi"
                    }
                ],
                order: [
                    [2, 'desc']
                ],
                rowCallback: function(row, data, iDisplayIndex) {
                    var info = this.fnPagingInfo();
                    var page = info.iPage;
                    var length = info.iLength;
                    var index = page * length + (iDisplayIndex + 1);
                    $('td:eq(1)', row).html(index);
                }

            });
        });
    </script>
<?php else : ?>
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
                    "url": "<?php echo base_url('keluar/get_produk_json/') . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester ?>",
                    "type": "POST"
                },
                columns: [{
                        "data": "keluar_id"
                    },
                    {
                        "data": "nim"
                    },
                    {
                        "data": "nama_mhs"
                    },
                    {
                        "data": "nama"
                    },
                    {
                        "data": "tgl_keluar"
                    },
                    {
                        "data": "semester_keluar"
                    },
                    {
                        "data": "nama_prodi"
                    }
                ],
                order: [
                    [2, 'desc']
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
<?php endif; ?>