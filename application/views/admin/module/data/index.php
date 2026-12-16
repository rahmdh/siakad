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
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Kurikulum -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/mk'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Matakuliah</h5>
                                </div>
                                <div class="col-md-8">
                                    <select name="kurikulum_id" class="form-control" id="kurikulum_id" required>
                                        <option value="">Pilih Kurikulum</option>
                                        <?php foreach ($kurikulum as $row) : ?>
                                            <option value="<?= $row['kurikulum_id']; ?>"><?= $row['nama']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Mahasiswa -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/mahasiswa'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Mahasiswa</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="mulai_semester" class="form-control" id="mulai_semester" required>
                                        <option value="">Pilih angkatan yang diinginkan</option>
                                        <?php foreach ($periode_mhs as $row) :  ?>
                                            <option value="<?= $row['mulai_semester']; ?>"><?= substr($row['mulai_semester'], 0, 4); ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- kelas -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/kelas'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Kelas Kuliah</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- dosen_ajar -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/dosen_ajar'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Dosen Ajar</h5>
                                </div>

                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- nilai -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/nilai'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Nilai Perkuliahan</h5>
                                </div>

                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- akm -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/akm'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data AKM</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Keluar -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/keluar'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Kelulusan</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi">
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester">
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Aktivitas -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/aktivitas'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Aktivitas Mahasiswa</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi">
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Aktivitas Peserta -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/aktivitas_peserta'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Peserta Aktivitas</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi">
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Aktivitas dosen -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/aktivitas_dosen'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Data Dosen Aktivitas</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi">
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Aktivitas dosen -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/nilai_transfer'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Nilai Transfer</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Nilai MBKM -->
                    <div class="col-12 border-bottom py-3">
                        <form action="<?= base_url('data/nilai_mbkm'); ?>" method="get">
                            <div class="row">
                                <div class="col-md-3">
                                    <h5 class="pt-md-2">Nilai MBKM</h5>
                                </div>
                                <?php if ($user['role'] != 'prodi') : ?>
                                    <div class="col-md-4">
                                        <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                            <option value="">Pilih prodi yang diinginkan</option>
                                            <?php foreach ($prodi as $row) : ?>
                                                <option value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-4">
                                    <select name="semester" class="form-control" id="semester" required>
                                        <option value="">Pilih periode yang diinginkan</option>
                                        <?php foreach ($periode as $row) :  ?>
                                            <option value="<?= $row['semester']; ?>"><?= $row['semester'] . ' - ' . $row['keterangan']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 pl-0 pt-md-1">
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-download"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>


                </div>
            </div>
        </div>


    </div>
</div>