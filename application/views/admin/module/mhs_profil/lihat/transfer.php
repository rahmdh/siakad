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
                                    <a href='<?= base_url("mahasiswa/transfer_tambah?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id"); ?>' class="btn btn-primary btn-sm">
                                        <i class="far fa-edit"></i> Tambah data
                                    </a>
                                    <a href='<?= base_url("mahasiswa/transfer_import?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id"); ?>' class="btn btn-success btn-sm">
                                        <i class="fa fa-plus"></i> Import data
                                    </a>
                                </div>
                            <?php endif; ?>

                            <table id="basic-datatables" class="display table table-striped table-hover table-responsive">
                                <thead>
                                    <tr>
                                        <?php
                                        if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                            <th rowspan="2">Aksi</th>
                                        <?php endif; ?>
                                        <th rowspan="2">Semester</th>
                                        <th colspan="4" class="text-center">Nilai PT Asal</th>
                                        <th colspan="6" class="text-center">Konversi Nilai PT Baru (diakui)</th>
                                    </tr>
                                    <tr>
                                        <th>Kode MK</th>
                                        <th>Nama MK</th>
                                        <th>Bobot MK (SKS)</th>
                                        <th>Nilai Huruf</th>

                                        <th>Kode MK</th>
                                        <th>Nama MK</th>
                                        <th>Bobot MK (SKS)</th>
                                        <th>Nilai Angka</th>
                                        <th>Nilai Huruf</th>
                                        <th>Nilai Indeks</th>

                                        <th>MBKM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transfer as $row) { ?>

                                        <tr>
                                            <?php
                                            if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                                <td scope="row">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                        <?php if (empty($row['aktivitas_id'])) : ?>
                                                            <a href='<?= base_url("mahasiswa/transfer_edit?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$row[nim]&mahasiswa_id=$mahasiswa_id&id=$row[id]"); ?>' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                                <i class="far fa-edit"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                        <button onClick='hapus<?= $row['id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                        <script>
                                                            function hapus<?= $row['id']; ?>() {
                                                                Swal.fire({
                                                                    title: 'Apakah anda yakin?',
                                                                    text: "nilai transfer yang dihapus tidak akan bisa dikembalikan lagi!",
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Yes, delete it!'
                                                                }).then((result) => {
                                                                    if (result.value == true) {
                                                                        Swal.fire({
                                                                            title: 'Apakah anda yakin?',
                                                                            text: "Nilai transfer yang dihapus tidak akan bisa dikembalikan lagi!",
                                                                            icon: 'warning',
                                                                            showCancelButton: true,
                                                                            confirmButtonColor: '#3085d6',
                                                                            cancelButtonColor: '#d33',
                                                                            confirmButtonText: 'Ya, saya yakin!'
                                                                        }).then((result) => {
                                                                            if (result.value == true) {
                                                                                window.location = '<?= base_url("mahasiswa/transfer_hapus?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id&id=$row[id]") ?>'
                                                                            }
                                                                        })
                                                                    }
                                                                })
                                                            }
                                                        </script>
                                                    </div>
                                                </td>
                                            <?php endif; ?>
                                            <td><?= $row['periode']; ?></td>
                                            <td><?= $row['asal_kode_mk']; ?></td>
                                            <td><?= $row['asal_nama_mk']; ?></td>
                                            <td><?= $row['asal_sks']; ?></td>
                                            <td><?= $row['asal_nilai_huruf']; ?></td>
                                            <td><?= $row['kode_mk']; ?></td>
                                            <td><?= $row['nama_mk']; ?></td>
                                            <td><?= $row['sks']; ?></td>
                                            <td><?= $row['diakui_nilai_angka']; ?></td>
                                            <td><?= $row['nilai_huruf']; ?></td>
                                            <td><?= $row['nilai_indeks']; ?></td>

                                            <td><?= $row['judul_mbkm']; ?></td>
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