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
                    <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                        <button class="btn btn-primary btn-round ml-auto" data-toggle="modal" data-target="#exampleModalCenter">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                                    <th class="text-center" style="width: 5%;">Aksi</th>
                                <?php endif; ?>
                                <th>No</th>
                                <th>Kode Perguruan Tinggi</th>
                                <th>Nama Mitra</th>
                                <th>Alamat Mitra</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
                                        <td class="text-center">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href="<?= base_url('mitra/edit?id=' . $row['uniqid']); ?>" class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <button onClick='hapus<?= $row['uniqid']; ?>()' class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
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
                                                                    window.location = '<?= base_url() ?>mitra/hapus?id=<?= $row['uniqid']; ?>'
                                                                }
                                                            })
                                                        }
                                                    })
                                                }
                                            </script>
                                        </td>
                                    <?php endif; ?>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_pt']; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['alamat']; ?></td>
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


<?php if ($user['role'] != 'prodi' and $user['role'] != 'fakultas') : ?>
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
                            <label for="nama">Nama Mitra *</label>
                            <input name="nama" type="text" class="form-control" id="nama" placeholder="Nama Mitra" required>
                        </div>
                        <div class="form-group">
                            <label for="kode_pt">Kode Perguruan Tinggi</label>
                            <input name="kode_pt" type="text" class="form-control" id="kode_pt" placeholder="Wajib diisi jika mitra merupakan perguruan tinggi" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat Mitra *</label>
                            <textarea name="alamat" id="alamat" class="form-control"></textarea>
                        </div>
                        <div class="form-check">
                            <label class="form-check-label">
                                <input name="status" class="form-check-input" type="checkbox">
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