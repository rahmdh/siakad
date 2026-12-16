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
                    <h4 class="card-title"><?= $table; ?>
                        <hr>
                        Nama Kurikulum : <?= $kurikulum['nama']; ?><br>
                        Mulai Periode : <?= $kurikulum['mulai_berlaku']; ?><br>
                        Program Studi : <?= $kurikulum['nama_prodi']; ?><br>
                    </h4>
                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                        <a href="<?= base_url($action_import); ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Import Data
                        </a>
                        <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-2">
                            <i class="fa fa-plus"></i>
                            Tambahkan Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                    <th class="text-right" style="width: 5%;">Action</th>
                                <?php endif; ?>
                                <th>No</th>
                                <th>Kode MK</th>
                                <th>Nama MK</th>
                                <th>Jenis MK</th>
                                <th>Total SKS</th>
                                <th>Wajib ?</th>
                                <th>Semester</th>
                                <th>MK Bersyarat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $semester = 0;
                            foreach ($data as $row) : ?>
                                <?php if ($row['semester'] != $semester) :
                                    $semester = $row['semester'];  ?>
                                    <tr class="bg-warning p-1">
                                        <td colspan="10">Semester <?= $row['semester']; ?></td>
                                    </tr>
                                <?php endif; ?>
                                <tr>

                                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                        <td class="text-right">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <a href="<?= base_url('mk/edit/' . $this->uri->segment(3) . '/' . $row['mk_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                    <i class="far fa-edit"></i>
                                                </a>
                                                <button onClick='hapus<?= $row['mk_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <script>
                                                function hapus<?= $row['mk_id']; ?>() {
                                                    Swal.fire({
                                                        title: 'Apakah anda yakin?',
                                                        text: "Matakuliah yang dihapus tidak akan bisa dikembalikan lagi!",
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonColor: '#3085d6',
                                                        cancelButtonColor: '#d33',
                                                        confirmButtonText: 'Yes, delete it!'
                                                    }).then((result) => {
                                                        if (result.value == true) {
                                                            Swal.fire({
                                                                title: 'Apakah anda yakin?',
                                                                text: "Matakuliah yang dihapus akan juga menghapus data lainnya yang berkaitan dengan mk seperti jadwal, krs, dll!",
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#3085d6',
                                                                cancelButtonColor: '#d33',
                                                                confirmButtonText: 'Ya, saya yakin!'
                                                            }).then((result) => {
                                                                if (result.value == true) {
                                                                    window.location = '<?= base_url() ?>mk/hapus/<?= $this->uri->segment(3) . '/' . $row['mk_id']; ?>'
                                                                }
                                                            })
                                                        }
                                                    })
                                                }
                                            </script>
                                        </td>
                                    <?php endif; ?>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_mk']; ?></td>
                                    <td><?= $row['nama_mk']; ?></td>
                                    <td><?= $row['nama_jenis_mk']; ?></td>
                                    <td><?= $row['total_sks']; ?></td>
                                    <td><?= wajib($row['wajib']); ?></td>
                                    <td><?= $row['semester']; ?></td>
                                    <td><?= $row['nama_mk_bersyarat']; ?></td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('kurikulum'); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
            </div>
        </div>
    </div>
</div>