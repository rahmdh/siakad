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
            <?php if ($user['role'] == 'dosen') : ?>
                <?php $this->load->view('admin/module/dosen_mbkm/card-header'); ?>
            <?php else : ?>
                <?php $this->load->view('admin/module/mbkm/card-header'); ?>
            <?php endif; ?>

            <div class="card-body">
                <div class="text-center mt-4">
                    <h6 class="fw-bold text-primary">Daftar Matakuliah Penyetaraan/Konversi</h6>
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

                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div class="row justify-content-end mt-3">
                            <div class="col-md-12">

                                <div class="text-center mt-4">
                                    <h6 class="fw-bold text-primary">Daftar Mahasiswa yang akan dilakukan konversi KHS</h6>
                                </div>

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
                                                </td>
                                                <td><?= $row['nama_prodi']; ?></td>
                                                <td><?= $row['mulai_semester']; ?></td>
                                                <td><?= $row['nama_mhs']; ?></td>
                                                <td><?= $row['periode']; ?></td>
                                                <td><?= $row['nilai'] ?></td>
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

                <form id="generateForm" action="<?= base_url($action_generate); ?>" method="POST">
                    <input type="text" id="inputGenerate" class="form-control d-inline-block w-auto" placeholder="Ketik 'GENERATE'" name="isi" oninput="checkInput()">
                    <button type="submit" id="generateButton" class="btn btn-sm btn-secondary text-light" disabled>
                        Generate KHS
                    </button>

                    <script>
                        function checkInput() {
                            var inputText = document.getElementById('inputGenerate').value;
                            var generateButton = document.getElementById('generateButton');
                            var hiddenGenerate = document.getElementById('hiddenGenerate');
                            if (inputText === 'GENERATE') {
                                generateButton.disabled = false;
                                hiddenGenerate.value = inputText;
                            } else {
                                generateButton.disabled = true;
                                hiddenGenerate.value = '';
                            }
                        }

                        document.getElementById('generateForm').onsubmit = function(event) {
                            event.preventDefault(); // Mencegah form dari submit default

                            var inputText = document.getElementById('inputGenerate').value;
                            if (inputText !== 'GENERATE') {
                                Swal.fire('Error', 'Input harus "GENERATE"', 'error');
                                return;
                            }

                            Swal.fire({
                                title: 'Apakah anda yakin?',
                                text: "Nilai yang sudah digenerate akan otomatis masuk ke khs mahasiswa tersebut!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Yes, generate it!'
                            }).then((result) => {
                                if (result.value) {
                                    this.submit();
                                }
                            });
                        }
                    </script>
                </form>
            </div>

        </div>



    </div>
</div>