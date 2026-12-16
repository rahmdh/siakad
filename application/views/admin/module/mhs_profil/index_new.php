<style>
    .sticky-card {
        position: -webkit-sticky;
        /* Untuk browser Safari */
        position: sticky;
        top: 0;
        /* Menempel pada bagian atas layar */
        z-index: 1000;
        /* Atur z-index sesuai kebutuhan */
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>


<script>
    function newWindow(url) {
        popupWindow = window.open(
            url,
            'popUpWindow', 'height=600,width=1200,left=30,top=50,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
    }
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
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                                <div class="row justify-content-end mt-3">
                                    <div class="col-md-12">
                                        <ul class="nav nav-pills nav-secondary nav-pills-no-bd" id="pills-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link active" id="pills-umum-tab" data-toggle="pill" href="#pills-umum" role="tab" aria-controls="pills-umum" aria-selected="true">Umum</a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="pills-ortu-tab" data-toggle="pill" href="#pills-ortu" role="tab" aria-controls="pills-ortu" aria-selected="false">Orang Tua</a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="pills-wali-tab" data-toggle="pill" href="#pills-wali" role="tab" aria-controls="pills-wali" aria-selected="false">Wali</a>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <a class="nav-link" id="pills-sekolah-tab" data-toggle="pill" href="#pills-sekolah" role="tab" aria-controls="pills-sekolah" aria-selected="false">Asal Sekolah</a>
                                            </li>
                                        </ul>

                                        <?php if ($user['role'] == 'mahasiswa') : ?>
                                            <div class="text-center mb-4">
                                                <div class="badge badge-danger text-wrap">Data yang anda input akan menjadi acuan pelaporan data ke pusat. Oleh karena itu isilah dengan data yang baik dan benar.</div>
                                            </div>
                                        <?php endif; ?>

                                        <!-- INFORMASI UMUM -->
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-umum" role="tabpanel" aria-labelledby="pills-umum-tab">

                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>Kewarganegaraan</label>
                                                            <input type="text" class="form-control" id="kewarganegaraan" name="kewarganegaraan" value="<?= $data['kewarganegaraan'] ?>" placeholder="Kewarganegaraan" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>NIK</label>
                                                            <input type="number" class="form-control" id="nik" name="nik" value="<?= $data['nik'] ?>" placeholder="nik" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>NISN</label>
                                                            <input type="number" class="form-control" id="nisn" name="nisn" value="<?= $data['nisn'] ?>" placeholder="nisn" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>No Telp Rumah</label>
                                                            <input type="number" class="form-control" id="telp_rumah" name="telp_rumah" value="<?= $data['telp_rumah'] ?>" placeholder="no_hp" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>No HP</label>
                                                            <input type="number" class="form-control" id="no_hp" name="no_hp" value="<?= $data['no_hp'] ?>" placeholder="no_hp" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>NPWP</label>
                                                            <input type="number" class="form-control" id="npwp" name="npwp" value="<?= $data['npwp'] ?>" placeholder="npwp" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mt-3">
                                                    <div class="form-group form-group-default">
                                                        <label>Tempat Tinggal</label>
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" id="jalan" name="jalan" value="<?= $data['jalan'] ?>" placeholder="jalan" readonly>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <input value="RT: <?= $data['rt']; ?>" name="rt" type="text" class="form-control" id="rt" placeholder="RT" readonly>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <input value="RW: <?= $data['rw']; ?>" name="rw" type="text" class="form-control" id="rw" placeholder="RW" readonly>
                                                            </div>
                                                            <div class="col-12">
                                                                <input value="Dusun / Desa: <?= $data['nama_dusun']; ?>" name="nama_dusun" type="text" class="form-control mt-3" id="nama_dusun" placeholder="Nama Dusun" readonly>

                                                                <input value="Kelurahan: <?= $data['kelurahan']; ?>" name="kelurahan" type="text" class="form-control mt-3 mb-3" id="kelurahan" placeholder="Kelurahan *" readonly>

                                                                <input value="<?= $data['nm_wil']; ?>" name="nm_wil" type="text" class="form-control" id="nm_wil" readonly>

                                                                <input value="kode Pos: <?= $data['kode_pos']; ?>" name="kode_pos" type="text" class="form-control mt-3" id="kode_pos" placeholder="Kode Pos" placeholder="Kode Pos terdiri dari 5 (lima) digit" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>Penerima KPS?</label>
                                                            <input type="text" class="form-control" id="kps" name="kps" value="<?= KPS($data['kps']); ?>" placeholder="kps" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="form-group form-group-default">
                                                            <label>No KPS</label>
                                                            <input type="text" class="form-control" id="kps_no" name="kps_no" value="<?= $data['no_kps'] ?>" placeholder="No KPS" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row mt-3">
                                                    <div class="col-md-4">
                                                        <div class="form-group form-group-default">
                                                            <label>Jenis Tinggal</label>
                                                            <input type="text" class="form-control" id="jenis_tinggal" name="jenis_tinggal" value="<?= $data['nama_jenistinggal']; ?>" placeholder="jenis_tinggal" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8">
                                                        <div class="form-group form-group-default">
                                                            <label>Alat Transportasi</label>
                                                            <input type="text" class="form-control" id="alat_transportasi" name="alat_transportasi" value="<?= $data['nama_alattransportasi'] ?>" placeholder="Alat Transportasi" readonly>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mt-3">
                                                    <div class="form-group form-group-default">
                                                        <label>Email</label>
                                                        <input type="email" class="form-control" id="email" name="email" value="<?= $data['email'] ?>" placeholder="Email" readonly>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ORANG TUA -->
                                            <div class="tab-pane fade" id="pills-ortu" role="tabpanel" aria-labelledby="pills-ortu-tab">

                                                <div class="form-group row">
                                                    <label for="ayah_nik" class="col-sm-4 col-form-label">NIK Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['ayah_nik']; ?>" name="ayah_nik" type="text" class="form-control" id="ayah_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ayah_nama" class="col-sm-4 col-form-label">Nama Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['ayah_nama']; ?>" name="ayah_nama" type="text" class="form-control" id="ayah_nama">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ayah_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['ayah_tgl_lahir']; ?>" name="ayah_tgl_lahir" type="date" class="form-control" id="ayah_tgl_lahir">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ayah_pendidikan" class="col-sm-4 col-form-label">Pendidikan Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ayah_pendidikan']; ?>" name="nama_ayah_pendidikan" type="text" class="form-control" id="nama_ayah_pendidikan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ayah_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ayah_pekerjaan']; ?>" name="nama_ayah_pekerjaan" type="text" class="form-control" id="nama_ayah_pekerjaan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ayah_penghasilan" class="col-sm-4 col-form-label">Penghasilan Ayah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ayah_penghasilan']; ?>" name="nama_ayah_penghasilan" type="text" class="form-control" id="nama_ayah_penghasilan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ibu_nik" class="col-sm-4 col-form-label">NIK Ibu</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['ibu_nik']; ?>" name="ibu_nik" type="text" class="form-control" id="ibu_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="ibu_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Ibu</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['ibu_tgl_lahir']; ?>" name="ibu_tgl_lahir" type="date" class="form-control" id="ibu_tgl_lahir">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ibu_pendidikan" class="col-sm-4 col-form-label">Pendidikan Ibu</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ibu_pendidikan']; ?>" name="nama_ibu_pendidikan" type="text" class="form-control" id="nama_ibu_pendidikan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ibu_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Ibu</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ibu_pekerjaan']; ?>" name="nama_ibu_pekerjaan" type="text" class="form-control" id="nama_ibu_pekerjaan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="ibu_penghasilan" class="col-sm-4 col-form-label">Penghasilan Ibu</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_ibu_penghasilan']; ?>" name="nama_ibu_penghasilan" type="text" class="form-control" id="nama_ibu_penghasilan">
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- WALI -->
                                            <div class="tab-pane fade" id="pills-wali" role="tabpanel" aria-labelledby="pills-wali-tab">

                                                <div class="form-group row">
                                                    <label for="wali_nama" class="col-sm-4 col-form-label">Nama Wali</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['wali_nama']; ?>" name="wali_nama" type="text" class="form-control" id="wali_nama">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="wali_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Wali</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['wali_tgl_lahir']; ?>" name="wali_tgl_lahir" type="date" class="form-control" id="wali_tgl_lahir">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="wali_pendidikan" class="col-sm-4 col-form-label">Pendidikan Wali</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_wali_pendidikan']; ?>" name="nama_wali_pendidikan" type="text" class="form-control" id="nama_wali_pendidikan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="wali_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Wali</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_wali_pekerjaan']; ?>" name="nama_wali_pekerjaan" type="text" class="form-control" id="nama_wali_pekerjaan">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="wali_penghasilan" class="col-sm-4 col-form-label">Penghasilan Wali</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_wali_penghasilan']; ?>" name="nama_wali_penghasilan" type="text" class="form-control" id="nama_wali_penghasilan">
                                                    </div>
                                                </div>

                                            </div>

                                            <!-- ASAL SEKOLAH -->
                                            <div class="tab-pane fade" id="pills-sekolah" role="tabpanel" aria-labelledby="pills-sekolah-tab">

                                                <div class="form-group row">
                                                    <label for="sekolah_nama" class="col-sm-4 col-form-label">Nama Sekolah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['sekolah_nama']; ?>" name="sekolah_nama" type="text" class="form-control" id="sekolah_nama">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="sekolah_jenis" class="col-sm-4 col-form-label">Jenis Sekolah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['nama_sekolah_jenis']; ?>" name="sekolah_jenis" type="text" class="form-control" id="sekolah_jenis">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="sekolah_alamat" class="col-sm-4 col-form-label">Alamat Sekolah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['sekolah_alamat']; ?>" name="sekolah_alamat" type="text" class="form-control mb-3" id="sekolah_alamat">
                                                        <input readonly value="<?= $data['sekolah_nm_wil']; ?>" name="sekolah_kecamatan" type="text" class="form-control" id="sekolah_kecamatan">
                                                    </div>
                                                </div>

                                                <div class="form-group row">
                                                    <label for="sekolah_kontak" class="col-sm-4 col-form-label">Kontak Sekolah</label>
                                                    <div class="col-sm-8">
                                                        <input readonly value="<?= $data['sekolah_kontak']; ?>" name="sekolah_kontak" type="text" class="form-control" id="sekolah_kontak">
                                                    </div>
                                                </div>
                                            </div>

                                            <?php if ($user['role'] != 'mahasiswa') : ?>

                                                <!-- AKM -->
                                                <div class="tab-pane fade" id="pills-akm" role="tabpanel" aria-labelledby="pills-akm-tab">

                                                </div>
                                                <!--  -->

                                                <!-- KRS -->
                                                <div class="tab-pane fade" id="pills-krs" role="tabpanel" aria-labelledby="pills-krs-tab">

                                                </div>
                                                <!--  -->

                                                <!-- KHS -->
                                                <div class="tab-pane fade" id="pills-khs" role="tabpanel" aria-labelledby="pills-khs-tab">

                                                </div>

                                            <?php endif; ?>

                                        </div>
                                    </div>
                                </div>

                                <?php
                                if ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                                    <div class="text-right mt-3 mb-3">
                                        <a href="<?= base_url($action); ?>" class="btn btn-block btn-primary">Perbaiki Profile</a>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="tab-pane fade" id="histori_pendidikan" role="tabpanel" aria-labelledby="pills-histori_pendidikan-tab">
                                <div class="mb-3">
                                    <a href='<?= base_url("mahasiswa/histori_edit?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id"); ?>' class="btn btn-primary btn-sm">
                                        <i class="far fa-edit"></i> Tambah data
                                    </a>
                                </div>
                                <table class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th scope="col">Aksi</th>
                                            <th scope="col">NIM</th>
                                            <th scope="col">Jenis Daftar</th>
                                            <th scope="col">Periode</th>
                                            <th scope="col">Tanggal Masuk</th>
                                            <th scope="col">PT</th>
                                            <th scope="col">Prodi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($histori as $row) { ?>

                                            <tr>
                                                <td scope="row">
                                                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                        <a href='<?= base_url("mahasiswa/histori_edit?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id&id=$row[id]"); ?>' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                            <i class="far fa-edit"></i>
                                                        </a>
                                                        <button onClick='hapus<?= $row['id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </div>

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
                                                                            window.location = '<?= base_url("mahasiswa/histori_hapus?kode_prodi=$getprodi&mulai_semester=$getsemester&nim=$nim&mahasiswa_id=$mahasiswa_id&id=$row[id]") ?>'
                                                                        }
                                                                    })
                                                                }
                                                            })
                                                        }
                                                    </script>
                                                </td>
                                                <td><?= $row['nim']; ?></td>
                                                <td><?= $row['jenis_pendaftaran']; ?></td>
                                                <td><?= $row['mulai_semester']; ?></td>
                                                <td><?= $row['tgl_masuk_kuliah']; ?></td>
                                                <td><?= $row['asal_pt']; ?></td>
                                                <td><?= $row['nama_prodi']; ?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                contact
                            </div>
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


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://rawgit.com/RobinHerbots/jquery.inputmask/3.x/dist/jquery.inputmask.bundle.js"></script>
<script src="<?= base_url('assets/admin') ?>/js/plugin/select2/select2.full.min.js"></script>

<script>
    $('#nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#ayah_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#ibu_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#wali_nik').inputmask({
        mask: '9999999999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#nisn').inputmask({
        mask: '9999999999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#npwp').inputmask({
        mask: '9',
        repeat: 15,
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $('#mulai_semester').inputmask({
        mask: '99999',
        definitions: {
            A: {
                validator: "[A-Za-z0-9 ]"
            },
        },
    });

    $("#input_mask_date_time").inputmask("datetime", {
        mask: "y-1-2 h:s:s",
        placeholder: "yyyy-mm-dd hh:mm:ss",
        separator: "-",
        hourFormat: 12
    });

    $("#jumlah_biaya_masuk").inputmask({
        prefix: 'Rp ',
        radixPoint: ',',
        groupSeparator: ".",
        alias: "numeric",
        autoGroup: true,
        digits: 0
    });

    $('#datemask').inputmask('dd/mm/yyyy', {
        'placeholder': 'dd/mm/yyyy'
    })
</script>

<script>
    $(document).ready(function() {
        $("#kecamatan").select2({
            theme: "bootstrap",
            ajax: {
                url: "<?= base_url('mhs_profil/getDataWilayah') ?>",
                type: "post",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        searchTerm: params.term // search term
                    };
                },
                processResults: function(response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }
        });

        var data = {
            id: <?= $data['kecamatan']; ?>,
            text: '<?= $data['nm_wil']; ?>'
        };

        var newOption = new Option(data.text, data.id, false, true);
        $('#kecamatan').append(newOption).trigger('change');
    });
</script>