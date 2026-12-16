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
                        <small>
                            Nama Mahasiswa : <?= $mahasiswa['nama'] . ' - ' . $mahasiswa['nim']; ?> <br>
                            Nama Prodi : <?= $mahasiswa['nama_prodi']; ?>
                        </small>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jumlah Bayar</th>
                                <th>Semester</th>
                                <th>Tanggal Bayar</th>
                                <th>Status Bayar</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($riwayat as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= rupiah($row['jumlah_bayar']); ?></td>
                                    <td><?= $row['semester']; ?></td>
                                    <td><?= $row['date_created']; ?></td>
                                    <td><?= $row['status_bayar']; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button onClick='hapus<?= $row['id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </div>

                                        <script>
                                            function hapus<?= $row['id']; ?>() {
                                                Swal.fire({
                                                    title: 'Apakah anda yakin?',
                                                    text: "Data yang dihapus tidak akan bisa dikembalikan lagi!",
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
                                                                window.location = '<?= base_url() ?>riwayat/hapus/<?= $row['id'] . '?kode_prodi=' . $kode_prodi . '&mulai_semester=' . $mulai_semester; ?>'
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