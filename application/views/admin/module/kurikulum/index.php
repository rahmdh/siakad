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
                    <!-- <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Import Data
                    </a> -->
                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                        <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Mulai Berlaku</th>
                                <th>SKS Wajib</th>
                                <th>SKS Pilihan</th>
                                <th>Program Studi</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Mulai Berlaku</th>
                                <th>SKS Wajib</th>
                                <th>SKS Pilihan</th>
                                <th>Program Studi</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['mulai_berlaku']; ?></td>
                                    <td><?= $row['total_sks_wajib']; ?></td>
                                    <td><?= $row['total_sks_pilihan']; ?></td>
                                    <td><?= $row['nama_prodi']; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <a href="<?= base_url('mk/index/' . $row['kurikulum_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="List Matakuliah">
                                                <i class="fas fa-book-open"></i>
                                            </a>
                                            <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                                <a href="<?= base_url('kurikulum/edit/' . $row['kurikulum_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <button onClick='hapus<?= $row['kurikulum_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                            <script>
                                                function hapus<?= $row['kurikulum_id']; ?>() {
                                                    Swal.fire({
                                                        title: 'Apakah anda yakin?',
                                                        text: "Kurikulum yang dihapus tidak akan bisa dikembalikan lagi!",
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonColor: '#3085d6',
                                                        cancelButtonColor: '#d33',
                                                        confirmButtonText: 'Yes, delete it!'
                                                    }).then((result) => {
                                                        if (result.value == true) {
                                                            Swal.fire({
                                                                title: 'Apakah anda yakin?',
                                                                text: "Data yang berkaitan seperti jadwal, krs dll juga akan ikut terhapus, dan data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#3085d6',
                                                                cancelButtonColor: '#d33',
                                                                confirmButtonText: 'Ya, saya yakin!'
                                                            }).then((result) => {
                                                                if (result.value == true) {
                                                                    window.location = '<?= base_url() ?>kurikulum/hapus/<?= $row['kurikulum_id']; ?>'
                                                                }
                                                            })
                                                        }
                                                    })
                                                }
                                            </script>
                                        <?php endif; ?>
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