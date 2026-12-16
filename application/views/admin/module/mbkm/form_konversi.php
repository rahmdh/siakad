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

        <div class="card card-with-nav">

            <?php $this->load->view('admin/module/dosen_mbkm/card-header'); ?>
            <form action="<?= base_url($action); ?>" method="POST">
                <div class="card-body">
                    <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                            <div class="row justify-content-end mt-3">
                                <div class="col-md-12">

                                    <table class="table table-bordered table-responsive">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIM</th>
                                                <th>Program Studi</th>
                                                <th>Angkatan</th>
                                                <th>Nama</th>
                                                <th>Semester</th>
                                                <th>Nilai Angka Kompetensi</th>
                                                <th>Diisi Oleh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($daftar_peserta as $row) : ?>
                                                <tr>
                                                    <td><?= $no; ?></td>
                                                    <td>
                                                        <?= $row['nim']; ?>
                                                        <input type="hidden" id="uniqid" name="uniqid[]" value="<?= $row['uniqid']; ?>" readonly>
                                                        <input type="hidden" name="aktivitas_id" value="<?= $row['aktivitas_id']; ?>" readonly>
                                                        <input type="hidden" name="nilai_old[]" value="<?= $row['nilai']; ?>" readonly>
                                                    </td>
                                                    <td><?= $row['nama_prodi']; ?></td>
                                                    <td><?= $row['mulai_semester']; ?></td>
                                                    <td><?= $row['nama_mhs']; ?></td>
                                                    <td><?= $row['periode']; ?></td>
                                                    <td>
                                                        <?php if ($row['status'] == 'setuju') :
                                                            $x = 'required';
                                                        else :
                                                            $x = 'readonly';
                                                        endif; ?>
                                                        <?php if ($user['role'] != 'prodi') : ?>
                                                            <input type="number" name="nilai[]" value="<?= $row['nilai'] ?>" class="form-control" <?= $x ?>>
                                                        <?php else : ?>
                                                            <?= $row['nilai'] ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= $row['nama_akun']; ?></td>
                                                </tr>
                                            <?php
                                                $no++;
                                            endforeach;
                                            ?>
                                        </tbody>
                                    </table>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <div class="card-footer text-right">
                    <a class="btn btn-sm btn-danger" href="<?= base_url($kembali); ?>">&laquo; Kembali</a>
                    <?php if ($user['role'] != 'prodi') : ?>
                        <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Anda yakin ?')">Simpan</button>
                    <?php endif; ?>

                    <a onClick='generate()' class="btn btn-sm btn-secondary text-light">
                        Generate KHS
                    </a>
                    <script>
                        function generate() {
                            Swal.fire({
                                title: 'Apakah anda yakin?',
                                text: "Nilai yang sudah digenerate akan otomatis masuk ke khs mahasiswa tersebut!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, generate it!'
                            }).then((result) => {
                                if (result.value == true) {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        text: "Nilai yang sudah digenerate akan otomatis masuk ke khs mahasiswa tersebut!",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Ya, saya yakin!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            window.location = '<?= base_url($action_generate) ?>'
                                        }
                                    })
                                }
                            })
                        }
                    </script>
                </div>
            </form>

        </div>

        <div class="text-center">
            <h6 class="fw-bold">Matakuliah Penyetaraan/Konversi</h6>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama MK</th>
                    <th>Semester</th>
                    <th>SKS</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($list_matakuliah as $row) : ?>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $row['kode_mk']; ?></td>
                        <td><?= $row['nama_mk']; ?></td>
                        <td><?= $row['semester']; ?></td>
                        <td><?= $row['total_sks']; ?></td>
                    </tr>
                <?php
                    $no++;
                endforeach;
                ?>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td class="fw-bold">Total SKS</td>
                    <td class="fw-bold"><?= $data['total_sks']; ?></td>
                </tr>
            </tbody>
        </table>

    </div>
</div>