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
                    <?php if (isset($action)) : ?>
                        <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#exampleModalCenter">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="mytable" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>status</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>status</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php if (isset($action)) : ?>
    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle"><?= $form; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url($action); ?>" method="post">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input name="username" type="text" class="form-control" id="username" placeholder="Username login" required>
                            <small class="form-text text-muted">Tidak boleh menggunakan spasi.</small>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input name="password" type="text" class="form-control" placeholder="default: 123456" readonly>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama User *</label>
                            <input name="nama" type="text" class="form-control" id="nama" placeholder="Nama pengguna account" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input name="email" type="text" class="form-control" id="email" placeholder="Email pengguna account">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Hak Akses</label>
                            <select name="role" class="form-control" id="exampleFormControlSelect1">
                                <option value="superadmin">superadmin</option>
                                <option value="akademik">akademik</option>
                                <option value="prodi">prodi</option>
                                <option value="fakultas">fakultas</option>
                                <option value="keuangan">keuangan</option>
                            </select>
                        </div>
                        <div class="form-group" id="prodi">
                            <label for="prodi">Program Studi</label>
                            <select name="prodi" class="form-control">
                                <option value="">Wajib dipilih jika rolenya prodi</option>
                                <?php
                                foreach ($prodi as $row) : ?>
                                    <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group" id="fakultas">
                            <label for="fakultas">Fakultas</label>
                            <select name="fakultas" class="form-control">
                                <option value="">Wajib dipilih jika rolenya fakultas</option>
                                <?php
                                foreach ($fakultas as $row) : ?>
                                    <option value="<?= $row['kode']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input name="status" class="form-check-input" type="checkbox" checked>
                                <span class="form-check-sign">Aktif ?</span>
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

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
                "url": "<?= base_url('account/get_produk_json/' . strtolower($subtitle)); ?>",
                "type": "POST"
            },
            columns: [{
                    "data": "no"
                },
                {
                    "data": "nama"
                },
                {
                    "data": "username"
                },
                {
                    "data": "role"
                },
                {
                    "data": "status"
                },
                {
                    "data": "view"
                }
            ],
            order: [
                [3, 'desc']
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectRole = document.getElementById("exampleFormControlSelect1");
        var selectProdi = document.getElementById("prodi");
        var selectfakultas = document.getElementById("fakultas");

        selectRole.addEventListener("change", function() {
            if (selectRole.value === "prodi") {
                selectfakultas.style.display = "none";
                selectProdi.style.display = "block";
            } else if (selectRole.value === "fakultas") {
                selectfakultas.style.display = "block";
                selectProdi.style.display = "none";
            } else {
                selectProdi.style.display = "none";
                selectfakultas.style.display = "none";
            }
        });

        // Set initial visibility based on the selected role
        if (selectRole.value === "prodi") {
            selectfakultas.style.display = "none";
            selectProdi.style.display = "block";
        } else if (selectRole.value === "fakultas") {
            selectfakultas.style.display = "block";
            selectProdi.style.display = "none";
        } else {
            selectProdi.style.display = "none";
            selectfakultas.style.display = "none";
        }
    });
</script>