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

        <div class="row">
            <div class="col-md-8">
                <div class="card card-with-nav">
                    <?php $this->load->view('admin/module/mhs_profil/lihat/card-header'); ?>

                    <div class="card-body">
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent">

                            <?php
                            if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                <div class="mb-3">
                                    <a href='<?= base_url("mahasiswa/histori_tambah?kode_prodi=$getprodi&mulai_semester=$getsemester&status_mhs=$status_mhs&nim=$nim&mahasiswa_id=$mahasiswa_id"); ?>' class="btn btn-primary btn-sm">
                                        <i class="far fa-edit"></i> Tambah data
                                    </a>
                                </div>
                            <?php endif; ?>
                            <table class="table table-bordered table-responsive">
                                <thead>
                                    <tr>
                                        <?php
                                        if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                            <th scope="col">Aksi</th>
                                        <?php endif; ?>
                                        <th scope="col">NIM</th>
                                        <th scope="col">Jenis Daftar</th>
                                        <th scope="col">Periode</th>
                                        <th scope="col">Tanggal Masuk</th>
                                        <th scope="col">Beasiswa</th>
                                        <th scope="col">PT</th>
                                        <th scope="col">Prodi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($histori as $row) { ?>

                                        <tr>
                                            <?php
                                            if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                                <td scope="row">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                        <?php if ($row['jenis_keluar'] == null) : ?>
                                                            <a href='<?= base_url("mahasiswa/histori_edit?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$row[nim]&mahasiswa_id=$mahasiswa_id&id=$row[id]"); ?>' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                                <i class="far fa-edit"></i>
                                                            </a>
                                                        <?php
                                                        endif;
                                                        if ($row['jenis_keluar'] == null and $row['nim'] != $nim) : ?>
                                                            <button onClick='hapus<?= $row['id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                                <i class="far fa-trash-alt"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>

                                                    <?php
                                                    if ($row['nim'] != $nim) : ?>
                                                        <script>
                                                            function hapus<?= $row['id']; ?>() {
                                                                Swal.fire({
                                                                    title: 'Apakah anda yakin?',
                                                                    text: "Histori yang dihapus tidak akan bisa dikembalikan lagi!",
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Yes, delete it!'
                                                                }).then((result) => {
                                                                    if (result.value == true) {
                                                                        Swal.fire({
                                                                            title: 'Apakah anda yakin?',
                                                                            text: "Histori yang dihapus akan juga menghapus data lainnya yang berkaitan dengan mk seperti jadwal, krs, dll!",
                                                                            icon: 'warning',
                                                                            showCancelButton: true,
                                                                            confirmButtonColor: '#3085d6',
                                                                            cancelButtonColor: '#d33',
                                                                            confirmButtonText: 'Ya, saya yakin!'
                                                                        }).then((result) => {
                                                                            if (result.value == true) {
                                                                                window.location = '<?= base_url("mahasiswa/histori_hapus?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id&nim_aksi=$row[nim]") ?>'
                                                                            }
                                                                        })
                                                                    }
                                                                })
                                                            }
                                                        </script>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                            <td><?= $row['nim']; ?></td>
                                            <td><?= $row['jenis_pendaftaran']; ?></td>
                                            <td><?= $row['mulai_semester']; ?></td>
                                            <td><?= $row['tgl_masuk_kuliah']; ?></td>
                                            <td><?= isset($row['nama_beasiswa']) ? $row['nama_beasiswa'] : '-'; ?></td>
                                            <td><?= $row['asal_pt']; ?></td>
                                            <td><?= $row['nama_prodi']; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <?php $this->load->view('admin/module/mhs_profil/lihat/card-profile'); ?>
            </div>
        </div>

    </div>
</div>