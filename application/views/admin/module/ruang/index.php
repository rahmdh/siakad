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
                    <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Tambahkan Data
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Ruangan</th>
                                <th>Keterangan</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama ruang</th>
                                <th>Keterangan</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nama_ruang']; ?></td>
                                    <td><?= mode($row['keterangan']); ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <a href="<?= base_url('ruang/edit/' . $row['ruang_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                <i class="far fa-edit"></i>
                                            </a>
                                            <button onClick='hapus<?= $row['ruang_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>

                                        <script>
                                            function hapus<?= $row['ruang_id']; ?>() {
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
                                                                window.location = '<?= base_url() ?>ruang/hapus/<?= $row['ruang_id']; ?>'
                                                            }
                                                        })
                                                    }
                                                })
                                            }
                                        </script>
                                    </td>
                                </tr>
                            <?php $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>