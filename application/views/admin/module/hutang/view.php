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
                    <h4 class="card-title">
                        <?= $table; ?> <br>
                        Nama Mahasiswa : <?= $mahasiswa['nama']; ?> <br>
                        Nama Prodi : <?= $mahasiswa['nama_prodi']; ?>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Biaya</th>
                                <th>Keterangan</th>
                                <th>Periode</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($hutang as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['biaya']; ?></td>
                                    <td><?= $row['keterangan']; ?></td>
                                    <td><?= $row['semester']; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button onClick='hapus<?= $row['hutang_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>

                                        <script>
                                            function hapus<?= $row['hutang_id']; ?>() {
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
                                                                window.location = '<?= base_url() ?>hutang/hapus_hutang/<?= $row['hutang_id'] . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester; ?>'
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
            <div class="card-footer">
                <a href="<?= base_url($this->uri->segment(1) . '/index?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
            </div>
        </div>
    </div>
</div>