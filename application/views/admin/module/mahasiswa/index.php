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
                        <a href="<?= base_url($action_kip); ?>" class="btn btn-sm btn-success btn-round ml-2">
                            <i class="fa fa-plus"></i>
                            Update KIP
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status_mhs">Status *</label>
                                <select name="status_mhs" class="form-control" id="status_mhs">
                                    <option value="all">Tampilkan semua status</option>
                                    <?php
                                    foreach ($status as $row) :
                                        $option1 = '';
                                        if (isset($status_mhs)) :
                                            $option1 = option($status_mhs, $row['id']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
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

        <?php if (isset($kode_prodi) or isset($mulai_semester) or isset($status_mhs)) : ?>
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
                                    <th>Status</th>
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
                "url": "<?php echo base_url('mahasiswa/get_produk_json/') . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester . '&status_mhs=' . $status_mhs ?>",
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
                    "data": "status_mhs",
                    "render": function(data, type, row) {
                        // Manipulasi nilai status_mhs di sini
                        if (data === 'A') {
                            return 'Aktif';
                        } else if (data === 'C') {
                            return 'Cuti';
                        } else if (data === 'C') {
                            return 'Cuti';
                        } else if (data === 'M') {
                            return 'Kampus Merdeka';
                        } else if (data === 'N') {
                            return 'Nonaktif';
                        } else if (data === '1') {
                            return 'Lulus';
                        } else if (data === '2') {
                            return 'Mutasi';
                        } else if (data === '3') {
                            return 'Dikeluarkan';
                        } else if (data === '4') {
                            return 'Mengundurkan Diri';
                        } else if (data === '5') {
                            return 'Putus Sekolah';
                        } else if (data === '6') {
                            return 'Wafat';
                        } else if (data === '7') {
                            return 'Hilang';
                        } else {
                            return data; // Biarkan nilai yang lain tidak berubah
                        }
                    }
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


<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#mytable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?php echo base_url('mahasiswa/get_mahasiswa_data'); ?>",
                "type": "POST"
            },
            "columns": [{
                    "data": "mahasiswa_id"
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
                    "data": "status"
                },
                {
                    "data": "status_mhs"
                }
            ]
        });
    });
</script> -->