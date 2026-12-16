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
                                <th>No</th>
                                <th>Periode</th>
                                <th>Nilai Huruf</th>
                                <th>Nilai Indeks</th>
                                <th>Bobot</th>
                                <!-- <th>Tanggal Mulai Efektif</th>
                                <th>Tanggal Akhir Efektif</th> -->
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['semester']; ?></td>
                                    <td><?= $row['nilai_huruf']; ?></td>
                                    <td><?= $row['nilai_indeks']; ?></td>
                                    <td><?= $row['bobot_minimum'] . '-' . $row['bobot_maksimum']; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a href="<?= base_url('skala/edit/' . $row['skala_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                <i class="far fa-edit"></i>
                                            </a>
                                            <button onClick='hapus<?= $row['skala_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>

                                        <script>
                                            function hapus<?= $row['skala_id']; ?>() {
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
                                                                window.location = '<?= base_url() ?>skala/hapus/<?= $row['skala_id']; ?>'
                                                            }
                                                        })
                                                    }
                                                })
                                            }
                                        </script>
                                    </td>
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
                        <label for="semester">Semester mulai *</label>
                        <input name="semester" type="number" class="form-control" id="semester" placeholder="Semester" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai_huruf">Nilai Huruf *</label>
                        <input name="nilai_huruf" type="text" class="form-control" id="nilai_huruf" placeholder="Contoh B+" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai_indeks">Nilai Indeks *</label>
                        <input name="nilai_indeks" type="text" class="form-control" id="nilai_indeks" placeholder="Contoh 3.68" required>
                    </div>
                    <div class="form-group">
                        <label for="bobot_minimum">Bobot Minimum *</label>
                        <input name="bobot_minimum" type="number" class="form-control" id="bobot_minimum" placeholder="Isikan dengan bobot minimum" required>
                    </div>
                    <div class="form-group">
                        <label for="bobot_maksimum">Bobot maksimum *</label>
                        <input name="bobot_maksimum" type="text" class="form-control" id="bobot_maksimum" placeholder="Isikan dengan bobot maksimum" required>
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