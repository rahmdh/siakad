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

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $form; ?></h4>
                    <?php $ml = "ml-auto"; ?>
                    <?php if ($user['role'] == 'mahasiswa') : ?>
                        <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                            <i class="far fa-edit"></i>
                            Perbaiki Profile
                        </a>
                    <?php elseif ($user['role'] == 'superadmin' or $user['role'] == 'akademik') : ?>
                        <a href="<?= base_url($action); ?>" class="btn btn-sm btn-primary btn-round ml-3 ml-auto">
                            <i class="far fa-edit"></i>
                            Perbaiki Profile
                        </a>
                    <?php
                        $ml = "ml-2";
                    endif; ?>

                    <?php if ($user['role'] != 'mahasiswa') : ?>
                        <button type="button" class="btn btn-sm btn-primary btn-round <?= $ml; ?>" onclick="window.close();">
                            <i class="far fa-times-circle"></i> Tutup Tab
                        </button>
                    <?php endif; ?>

                </div>
            </div>
            <!-- <form action="<?= base_url($action); ?>" method="post"> -->
            <div class="card-body">

                <div class="row">
                    <div class="col-md-2">
                        <?php if (empty($data['foto'])) :
                            $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                        else :
                            $img = base_url('assets/profile/' . $data['foto']);
                        endif; ?>
                        <img src="<?= $img; ?>" alt="" class=" w-100">
                    </div>
                    <div class="col-md-10">
                        <div class="row">

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-5 border-bottom p-1 strong text-primary">NIM</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= $data['nim']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Nama Mahasiswa</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= $data['nama']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Nama Ibu Kandung</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= $data['ibu_nama']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Tempat Lahir</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= $data['tmpt_lahir']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Tanggal Lahir</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= date_indo($data['tgl_lahir']); ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Jenis Kelamin</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"> <?= jk($data['jenis_kelamin']); ?></div>

                                </div>
                            </div>

                            <div class="col-md-6 border-left">
                                <div class="row">
                                    <div class="col-5 border-bottom p-1 strong text-primary">Periode Masuk</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"><?= $data['keterangan']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Status</div>
                                    <div class="col-1">:</div>
                                    <?php if (!empty($keluar)) : ?>
                                        <div class="col-6 border-bottom p-1"> <?= $keluar['jkeluar']; ?></div>
                                    <?php else : ?>
                                        <div class="col-6 border-bottom p-1"> <?= akm($data['status_akm']); ?></div>
                                    <?php endif; ?>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Jenis Pendaftaran</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"> <?= $data['nama_jenispendaftaran']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Jalur Pendaftaran</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"> <?= $data['nama_jalurpendaftaran']; ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">Tanggal Masuk</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"> <?= date_indo($data['tgl_masuk_kuliah']); ?></div>

                                    <div class="col-5 border-bottom p-1 strong text-primary">UKT</div>
                                    <div class="col-1">:</div>
                                    <div class="col-6 border-bottom p-1"> <?= rupiah($data['ukt']); ?></div>
                                </div>
                            </div>


                            <div class="col-12 border-bottom p-1 strong text-light text-center bg-primary">Program Studi : <?= $data['nama_prodi']; ?></div>

                        </div>
                    </div>

                </div>

                <hr>

                <div class="row justify-content-end">
                    <div class="col-md-12">
                        <ul class="nav nav-pills mb-3 justify-content-center text-uppercase" id="pills-tab" role="tablist">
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
                            <?php if ($user['role'] == 'superadmin' or $user['role'] == 'akademik' or $user['role'] == 'keuangan' or $user['role'] == 'prodi') : ?>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('mahasiswa/akm/' . $data['mahasiswa_id'] . '/' . $data['nim'] . '?kode_prodi=' . $getprodi . '&mulai_semester=' . $getsemester); ?>')">AKM</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('mahasiswa/krs/' . $data['mahasiswa_id'] . '/' . $data['nim'] . '?kode_prodi=' . $getprodi . '&mulai_semester=' . $getsemester); ?>')">KRS</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('mahasiswa/khs/' . $data['mahasiswa_id'] . '/' . $data['nim'] . '?kode_prodi=' . $getprodi . '&mulai_semester=' . $getsemester); ?>')">KHS</a>
                                </li>
                            <?php elseif ($user['role'] == 'dosen') : ?>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('dosen_pa/akm/' . $data['mahasiswa_id'] . '/' . $data['nim']); ?>')">AKM</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('dosen_pa/krs/' . $data['mahasiswa_id'] . '/' . $data['nim']); ?>')">KRS</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" onClick="JavaScript:newWindow('<?= base_url('dosen_pa/khs/' . $data['mahasiswa_id'] . '/' . $data['nim']); ?>')">KHS</a>
                                </li>
                            <?php endif; ?>
                        </ul>

                        <?php if ($user['role'] == 'mahasiswa') : ?>
                            <div class="text-center mb-4">
                                <div class="badge badge-danger text-wrap">Data yang anda input akan menjadi acuan pelaporan data ke pusat. Oleh karena itu isilah dengan data yang baik dan benar.</div>
                            </div>
                        <?php endif; ?>

                        <!-- INFORMASI UMUM -->
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-umum" role="tabpanel" aria-labelledby="pills-umum-tab">

                                <div class="form-group row">
                                    <label for="nik" class="col-sm-4 col-form-label">Nomor Induk Kependudukan *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['nik']; ?>" name="nik" type="text" class="form-control" id="nik" id='input_mask' placeholder="NIK Wajib 16 karakter." required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="nisn" class="col-sm-4 col-form-label">Nomor Induk Siswa Nasional *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['nisn']; ?>" name="nisn" type="text" class="form-control" id="nisn" placeholder="NISN Wajib 10 Karakter">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="agama" class="col-sm-4 col-form-label">Agama *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= agama($data['agama']); ?>" name="agama" type="text" class="form-control" id="agama" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="npwp" class="col-sm-4 col-form-label">Nomor Pokok Wajib Pajak</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['npwp']; ?>" name="npwp" type="text" class="form-control" id="npwp" placeholder="NPWP terdiri dari 15 (lima belas) digit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="jalan" class="col-sm-4 col-form-label">Tempat Tinggal</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['jalan']; ?>" name="jalan" type="text" class="form-control" id="jalan" placeholder="Jalan">
                                        <div class="row mt-3">
                                            <div class="col-sm-6">
                                                <input readonly value="<?= $data['rt']; ?>" name="rt" type="number" class="form-control" id="rt" placeholder="RT">
                                            </div>
                                            <div class="col-sm-6">
                                                <input readonly value="<?= $data['rw']; ?>" name="rw" type="number" class="form-control" id="rw" placeholder="RW">
                                            </div>
                                        </div>
                                        <input readonly value="<?= $data['nama_dusun']; ?>" name="nama_dusun" type="text" class="form-control mt-3" id="nama_dusun" placeholder="Nama Dusun">

                                        <input readonly value="<?= $data['kelurahan']; ?>" name="kelurahan" type="text" class="form-control mt-3 mb-3" id="kelurahan" placeholder="Kelurahan *" required>

                                        <input readonly value="<?= $data['nm_wil']; ?>" name="nm_wil" type="text" class="form-control" id="nm_wil" required>

                                        <input readonly value="<?= $data['kode_pos']; ?>" name="kode_pos" type="number" class="form-control mt-3" id="kode_pos" placeholder="Kode Pos" placeholder="Kode Pos terdiri dari 5 (lima) digit">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="jenis_tinggal" class="col-sm-4 col-form-label">Jenis Tempat Tinggal</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['nama_jenistinggal']; ?>" name="nama_jenistinggal" type="text" class="form-control" id="nama_jenistinggal" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="alat_transportasi" class="col-sm-4 col-form-label">Kendaraan Transportasi</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['nama_alattransportasi']; ?>" name="nama_alattransportasi" type="text" class="form-control" id="nama_alattransportasi" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="telp_rumah" class="col-sm-4 col-form-label">No Telp Rumah</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['telp_rumah']; ?>" name="telp_rumah" type="number" class="form-control" id="telp_rumah">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="no_hp" class="col-sm-4 col-form-label">No Hp Mahasiswa *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['no_hp']; ?>" name="no_hp" type="number" class="form-control" id="no_hp" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="email" class="col-sm-4 col-form-label">Alamat Email *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['email']; ?>" name="email" type="email" class="form-control" id="email" placeholder="mail@stainkepri.ac.id" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="kps" class="col-sm-4 col-form-label">Penerima KPS ? *</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= kps($data['kps']); ?>" name="kps" type="text" class="form-control" id="kps" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="no_kps" class="col-sm-4 col-form-label">No KPS</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['no_kps']; ?>" name="no_kps" type="text" class="form-control" id="no_kps" placeholder="Wajib diisi apabila penerima KPS">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="jenis_pembiayaan" class="col-sm-4 col-form-label">Jenis Pembiayaan</label>
                                    <div class="col-sm-8">
                                        <input readonly value="<?= $data['nama_jenispembiayaan']; ?>" name="nama_jenispembiayaan" type="text" class="form-control" id="nama_jenispembiayaan" required>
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
                                <!-- <div class="form-group row">
                                        <label for="ibu_nama" class="col-sm-4 col-form-label">Nama Ibu *</label>
                                        <div class="col-sm-8">
                                            <input readonly value="<?= $data['ibu_nama']; ?>" name="ibu_nama" type="text" class="form-control" id="ibu_nama" required>
                                        </div>
                                    </div> -->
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

                            <!-- WALI -->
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

            </div>
            <!-- </form> -->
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