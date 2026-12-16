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
                    <h4 class="card-title"><?= $table; ?></h4>
                    <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#exampleModalCenter">
                        <i class="fa fa-plus"></i>
                        Tambahkan Data
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 5%;">Action</th>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Keterangan</th>
                                <th>Periode</th>
                                <th>Jadwal</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th class="text-center">Action</th>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Keterangan</th>
                                <th>Periode</th>
                                <th>Jadwal</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>status</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>

                                    <td class="text-right">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="<?= base_url('survei/edit?surveiId=' . $row['uniqid']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                <i class="far fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('survei/pertanyaan?surveiId=' . $row['uniqid']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Pertanyaan">
                                                <i class="far fa-eye"></i>
                                            </a>
                                            <button onClick='hapus<?= $row['uniqid']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>

                                        <script>
                                            function hapus<?= $row['uniqid']; ?>() {
                                                Swal.fire({
                                                    title: 'Apakah anda yakin?',
                                                    text: "Akun yang dihapus tidak akan bisa dikembalikan lagi!",
                                                    icon: 'warning',
                                                    showCancelButton: true,
                                                    confirmButtonColor: '#3085d6',
                                                    cancelButtonColor: '#d33',
                                                    confirmButtonText: 'Yes, delete it!'
                                                }).then((result) => {
                                                    if (result.value == true) {
                                                        Swal.fire({
                                                            title: 'Apakah anda yakin?',
                                                            text: "Data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#3085d6',
                                                            cancelButtonColor: '#d33',
                                                            confirmButtonText: 'Ya, saya yakin!'
                                                        }).then((result) => {
                                                            if (result.value == true) {
                                                                window.location = '<?= base_url() ?>survei/hapus?surveiId=<?= $row['uniqid']; ?>'
                                                            }
                                                        })
                                                    }
                                                })
                                            }
                                        </script>
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= limit_string($row['keterangan'], 30); ?></td>
                                    <td><?= $row['periode']; ?></td>
                                    <td><?= shortdate_indo($row['start']) . ' - ' . shortdate_indo($row['end']) ?></td>
                                    <td></td>
                                    <td><?= status($row['status']); ?></td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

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
                        <label for="nama">Nama survei *</label>
                        <input name="nama" type="text" class="form-control" id="nama" placeholder="nama survei" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan *</label>
                        <input name="keterangan" type="text" class="form-control" id="keterangan" placeholder="Keterangan">
                    </div>
                    <div class="form-group">
                        <label for="periode">Periode *</label>
                        <input name="periode" type="number" class="form-control" id="periode" placeholder="periode">
                    </div>
                    <div class="form-group">
                        <label for="jadwal">Jadwal survei *</label>
                        <div class="row">
                            <div class="col-md-5">
                                <input name="start" type="date" class="form-control" id="start" required>
                            </div>
                            <div class="col-md-2">Sampai dengan</div>
                            <div class="col-md-5">
                                <input name="end" type="date" class="form-control" id="end" required>
                            </div>
                        </div>
                    </div>
                    <?php if ($user['role'] != 'prodi') : ?>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Program Studi <br>
                                <small style="font-size:10px;">Klik mouse bersamaan dengan klik Ctrl jika ingin memilih lebih dari 1 program studi</small>
                            </label>
                            <select name="kode_prodi[]" class="form-control" id="exampleFormControlSelect1" multiple>
                                <option value="all">Semua prodi</option>
                                <?php foreach ($prodi as $row) { ?>
                                    <option value="<?= $row['kode_prodi'] ?>"><?= $row['nama_prodi']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    <?php endif; ?>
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