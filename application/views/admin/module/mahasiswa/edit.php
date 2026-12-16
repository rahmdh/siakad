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

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $form; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <?php
                    if ($user['role'] == 'superadmin' || $user['role'] == 'akademik') :
                        $required = "required";
                    else :
                        $required = "readonly";
                    endif;
                    ?>

                    <!-- <div class="form-group row">
                        <label for="nim" class="col-sm-3 col-form-label">NIM mahasiswa *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['nim']; ?>" name="nim" type="number" class="form-control" id="nim" placeholder="Isikan dengan NIM mahasiswa" <?= $required; ?>>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label for="nama" class="col-sm-3 col-form-label">Nama mahasiswa *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="Isikan dengan nama mahasiswa" <?= $required; ?>>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="tmpt_lahir" class="col-sm-3 col-form-label">Tempat & Tanggal Lahir *</label>
                        <div class="col-sm-5">
                            <input value="<?= $data['tmpt_lahir']; ?>" name="tmpt_lahir" type="text" class="form-control" id="tmpt_lahir" placeholder="Isikan dengan tempat lahir mahasiswa" <?= $required; ?>>
                        </div>
                        <div class="col-sm-4">
                            <input value="<?= $data['tgl_lahir']; ?>" name="tgl_lahir" type="date" class="form-control" id="tgl_lahir" <?= $required; ?>>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="jenis_kelamin" class="col-sm-3 col-form-label">Jenis Kelamin *</label>
                        <div class="col-sm-9">
                            <select name="jenis_kelamin" class="form-control" id="exampleFormControlSelect1" <?= $required; ?>>
                                <option <?= option($data['jenis_kelamin'], '') ?> value="">Pilih salah satu</option>
                                <option <?= option($data['jenis_kelamin'], 'L') ?> value="L">Laki-laki</option>
                                <option <?= option($data['jenis_kelamin'], 'P') ?> value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nik" class="col-sm-3 col-form-label">Nomor Induk Kependudukan *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['nik']; ?>" name="nik" type="number" class="form-control" id="nik" id='input_mask' placeholder="NIK Wajib 16 karakter." required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="agama" class="col-sm-3 col-form-label">Agama *</label>
                        <div class="col-sm-9">
                            <select name="agama" class="form-control" id="agama" required>
                                <option <?= option($data['agama'], '') ?> value="">Pilih agama dibawah ini</option>
                                <?php
                                foreach ($agama as $row) : ?>
                                    <option <?= option($data['agama'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="nisn" class="col-sm-3 col-form-label">Nomor Induk Siswa Nasional* </label>
                        <div class="col-sm-9">
                            <input value="<?= $data['nisn']; ?>" name="nisn" type="number" class="form-control" id="nisn" placeholder="NISN Wajib 10 Karakter" required>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label for="jalur_pendaftaran" class="col-sm-3 col-form-label">Jalur Pendaftaran</label>
                        <div class="col-sm-9">
                            <select name="jalur_pendaftaran" class="form-control" id="jalur_pendaftaran">
                                <option <?= option($data['jalur_pendaftaran'], $row['id']) ?> value="">Pilih jalur pendaftaran dibawah ini</option>
                                <?php
                                foreach ($jalur_pendaftaran as $row) : ?>
                                    <option <?= option($data['jalur_pendaftaran'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label for="npwp" class="col-sm-3 col-form-label">Nomor Pokok Wajib Pajak</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['npwp']; ?>" name="npwp" type="number" class="form-control" id="npwp" placeholder="NPWP terdiri dari 15 (lima belas) digit">
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label for="kewarganegaraan" class="col-sm-3 col-form-label">Kewarganegaraan *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['kewarganegaraan']; ?>" name="kewarganegaraan" type="text" class="form-control" id="kewarganegaraan" required>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label for="kewarganegaraan" class="col-sm-3 col-form-label">Kewarganegaraan *</label>
                        <div class="col-sm-9">
                            <div class="select2-input">
                                <select id="kewarganegaraan" name="kewarganegaraan" class="form-control basic" required>
                                    <option value="">Pilih kewarganegaraan dibawah ini</option>
                                    <?php
                                    foreach ($kewarganegaraan as $row) : ?>
                                        <option <?= option($row['id'], $data['kewarganegaraan']); ?> value="<?= $row['id']; ?>"><?= $row['negara']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="form-group row">
                        <label for="jenis_pendaftaran" class="col-sm-3 col-form-label">Jenis Pendaftaran *</label>
                        <div class="col-sm-9">
                            <select name="jenis_pendaftaran" class="form-control" id="jenis_pendaftaran" required>
                                <option <?= option($data['jenis_pendaftaran'], $row['id']) ?> value="">Pilih jenis pendaftaran dibawah ini</option>
                                <?php
                                foreach ($jenis_pendaftaran as $row) : ?>
                                    <option <?= option($data['jenis_pendaftaran'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div> -->
                    <!-- <div class="form-group row">
                        <label for="tgl_masuk_kuliah" class="col-sm-3 col-form-label">Tgl Masuk Kuliah *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['tgl_masuk_kuliah']; ?>" name="tgl_masuk_kuliah" type="date" class="form-control" id="tgl_masuk_kuliah" required>
                        </div>
                    </div> -->
                    <!-- <div class="form-group row">
                        <label for="mulai_semester" class="col-sm-3 col-form-label">Mulai Semester *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['mulai_semester']; ?>" name="mulai_semester" type="text" class="form-control" id="mulai_semester" placeholder="Isi dengan tahun periode perkuliahan" <?= $required; ?>>
                        </div>
                    </div> -->
                    <div class="form-group row">
                        <label for="jalan" class="col-sm-3 col-form-label">Tempat Tinggal</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['jalan']; ?>" name="jalan" type="text" class="form-control" id="jalan" placeholder="Jalan">
                            <div class="row mt-3">
                                <div class="col-sm-6">
                                    <input value="<?= $data['rt']; ?>" name="rt" type="number" class="form-control" id="rt" placeholder="RT">
                                </div>
                                <div class="col-sm-6">
                                    <input value="<?= $data['rw']; ?>" name="rw" type="number" class="form-control" id="rw" placeholder="RW">
                                </div>
                            </div>
                            <input value="<?= $data['nama_dusun']; ?>" name="nama_dusun" type="text" class="form-control mt-3" id="nama_dusun" placeholder="Nama Dusun">

                            <input value="<?= $data['kelurahan']; ?>" name="kelurahan" type="text" class="form-control mt-3 mb-3" id="kelurahan" placeholder="Kelurahan *" required>



                            <select name="kecamatan" id='kecamatan' class="form-control" required>
                                <option value='0'>- Pilih kecamatan dibawah ini -</option>
                            </select>

                            <input value="<?= $data['kode_pos']; ?>" name="kode_pos" type="number" class="form-control mt-3" id="kode_pos" placeholder="Kode Pos" placeholder="Kode Pos terdiri dari 5 (lima) digit">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="jenis_tinggal" class="col-sm-3 col-form-label">Jenis Tempat Tinggal</label>
                        <div class="col-sm-9">
                            <select name="jenis_tinggal" class="form-control" id="jenis_tinggal">
                                <option <?= option($data['jenis_tinggal'], $row['id']) ?> value="">Pilih jenis tempat tinggal dibawah ini</option>
                                <?php
                                foreach ($jenis_tinggal as $row) : ?>
                                    <option <?= option($data['jenis_tinggal'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="alat_transportasi" class="col-sm-3 col-form-label">Kendaraan Transportasi</label>
                        <div class="col-sm-9">
                            <select name="alat_transportasi" class="form-control" id="alat_transportasi">
                                <option <?= option($data['alat_transportasi'], $row['id']) ?> value="">Pilih kendaraan transportasi dibawah ini</option>
                                <?php
                                foreach ($alat_transportasi as $row) : ?>
                                    <option <?= option($data['alat_transportasi'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="telp_rumah" class="col-sm-3 col-form-label">No Telp Rumah</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['telp_rumah']; ?>" name="telp_rumah" type="number" class="form-control" id="telp_rumah">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="no_hp" class="col-sm-3 col-form-label">No Hp Mahasiswa *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['no_hp']; ?>" name="no_hp" type="number" class="form-control" id="no_hp" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="email" class="col-sm-3 col-form-label">Alamat Email *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['email']; ?>" name="email" type="email" class="form-control" id="email" placeholder="mail@stainkepri.ac.id" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="kps" class="col-sm-3 col-form-label">Penerima KPS ? *</label>
                        <div class="col-sm-9">
                            <select name="kps" class="form-control" id="exampleFormControlSelect1" required>
                                <option <?= option($data['kps'], '') ?> value="">Pilih salah satu</option>
                                <option <?= option($data['kps'], '1') ?> value="1">Ya</option>
                                <option <?= option($data['kps'], '0') ?> value="0">Tidak</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="no_kps" class="col-sm-3 col-form-label">No KPS</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['no_kps']; ?>" name="no_kps" type="text" class="form-control" id="no_kps" placeholder="Wajib diisi apabila penerima KPS">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_nik" class="col-sm-3 col-form-label">NIK Ayah</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ayah_nik']; ?>" name="ayah_nik" type="number" class="form-control" id="ayah_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_nama" class="col-sm-3 col-form-label">Nama Ayah</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ayah_nama']; ?>" name="ayah_nama" type="text" class="form-control" id="ayah_nama">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_tgl_lahir" class="col-sm-3 col-form-label">Tanggal Lahir Ayah</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ayah_tgl_lahir']; ?>" name="ayah_tgl_lahir" type="date" class="form-control" id="ayah_tgl_lahir">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_pendidikan" class="col-sm-3 col-form-label">Pendidikan Ayah</label>
                        <div class="col-sm-9">
                            <select name="ayah_pendidikan" class="form-control" id="ayah_pendidikan">
                                <option <?= option($data['ayah_pendidikan'], $row['id']) ?> value="">Pilih pendidikan dibawah ini</option>
                                <?php
                                foreach ($pendidikan as $row) : ?>
                                    <option <?= option($data['ayah_pendidikan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_pekerjaan" class="col-sm-3 col-form-label">Pekerjaan Ayah</label>
                        <div class="col-sm-9">
                            <select name="ayah_pekerjaan" class="form-control" id="ayah_pekerjaan">
                                <option <?= option($data['ayah_pekerjaan'], $row['id']) ?> value="">Pilih pekerjaan dibawah ini</option>
                                <?php
                                foreach ($pekerjaan as $row) : ?>
                                    <option <?= option($data['ayah_pekerjaan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ayah_penghasilan" class="col-sm-3 col-form-label">Penghasilan Ayah</label>
                        <div class="col-sm-9">
                            <select name="ayah_penghasilan" class="form-control" id="ayah_penghasilan">
                                <option <?= option($data['ayah_penghasilan'], $row['id']) ?> value="">Pilih penghasilan dibawah ini</option>
                                <?php
                                foreach ($penghasilan as $row) : ?>
                                    <option <?= option($data['ayah_penghasilan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_nik" class="col-sm-3 col-form-label">NIK Ibu</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ibu_nik']; ?>" name="ibu_nik" type="number" class="form-control" id="ibu_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_nama" class="col-sm-3 col-form-label">Nama Ibu *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ibu_nama']; ?>" name="ibu_nama" type="text" class="form-control" id="ibu_nama" <?= $required; ?>>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_tgl_lahir" class="col-sm-3 col-form-label">Tanggal Lahir Ibu</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['ibu_tgl_lahir']; ?>" name="ibu_tgl_lahir" type="date" class="form-control" id="ibu_tgl_lahir">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_pendidikan" class="col-sm-3 col-form-label">Pendidikan Ibu</label>
                        <div class="col-sm-9">
                            <select name="ibu_pendidikan" class="form-control" id="ibu_pendidikan">
                                <option <?= option($data['ibu_pendidikan'], $row['id']) ?> value="">Pilih pendidikan dibawah ini</option>
                                <?php
                                foreach ($pendidikan as $row) : ?>
                                    <option <?= option($data['ibu_pendidikan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_pekerjaan" class="col-sm-3 col-form-label">Pekerjaan Ibu</label>
                        <div class="col-sm-9">
                            <select name="ibu_pekerjaan" class="form-control" id="ibu_pekerjaan">
                                <option <?= option($data['ibu_pekerjaan'], $row['id']) ?> value="">Pilih pekerjaan dibawah ini</option>
                                <?php
                                foreach ($pekerjaan as $row) : ?>
                                    <option <?= option($data['ibu_pekerjaan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="ibu_penghasilan" class="col-sm-3 col-form-label">Penghasilan Ibu</label>
                        <div class="col-sm-9">
                            <select name="ibu_penghasilan" class="form-control" id="ibu_penghasilan">
                                <option <?= option($data['ibu_penghasilan'], $row['id']) ?> value="">Pilih penghasilan dibawah ini</option>
                                <?php
                                foreach ($penghasilan as $row) : ?>
                                    <option <?= option($data['ibu_penghasilan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="wali_nama" class="col-sm-3 col-form-label">Nama Wali</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['wali_nama']; ?>" name="wali_nama" type="text" class="form-control" id="wali_nama">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="wali_tgl_lahir" class="col-sm-3 col-form-label">Tanggal Lahir Wali</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['wali_tgl_lahir']; ?>" name="wali_tgl_lahir" type="date" class="form-control" id="wali_tgl_lahir">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="wali_pendidikan" class="col-sm-3 col-form-label">Pendidikan Wali</label>
                        <div class="col-sm-9">
                            <select name="wali_pendidikan" class="form-control" id="wali_pendidikan">
                                <option <?= option($data['wali_pendidikan'], $row['id']) ?> value="">Pilih pendidikan dibawah ini</option>
                                <?php
                                foreach ($pendidikan as $row) : ?>
                                    <option <?= option($data['wali_pendidikan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="wali_pekerjaan" class="col-sm-3 col-form-label">Pekerjaan Wali</label>
                        <div class="col-sm-9">
                            <select name="wali_pekerjaan" class="form-control" id="wali_pekerjaan">
                                <option <?= option($data['wali_pekerjaan'], $row['id']) ?> value="">Pilih pekerjaan dibawah ini</option>
                                <?php
                                foreach ($pekerjaan as $row) : ?>
                                    <option <?= option($data['wali_pekerjaan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="wali_penghasilan" class="col-sm-3 col-form-label">Penghasilan Wali</label>
                        <div class="col-sm-9">
                            <select name="wali_penghasilan" class="form-control" id="wali_penghasilan">
                                <option <?= option($data['wali_penghasilan'], $row['id']) ?> value="">Pilih penghasilan dibawah ini</option>
                                <?php
                                foreach ($penghasilan as $row) : ?>
                                    <option <?= option($data['wali_penghasilan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <!-- ASAL SEKOLAH -->
                    <div class="form-group row">
                        <label for="sekolah_nama" class="col-sm-3 col-form-label">Asal Sekolah*</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['sekolah_nama']; ?>" name="sekolah_nama" type="text" class="form-control text-left" id="sekolah_nama" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sekolah_jenis" class="col-sm-3 col-form-label">Jenis Sekolah</label>
                        <div class="col-sm-9">
                            <select name="sekolah_jenis" class="form-control" id="sekolah_jenis">
                                <option <?= option($data['sekolah_jenis'], $row['id']) ?> value="">Pilih jenis sekolah dibawah ini</option>
                                <?php
                                foreach ($jenis_sekolah as $row) : ?>
                                    <option <?= option($data['sekolah_jenis'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sekolah_alamat" class="col-sm-3 col-form-label">Alamat Sekolah*</label>
                        <div class="col-sm-9">
                            <textarea name="sekolah_alamat" class="form-control text-left mb-3" id="sekolah_alamat" required><?= $data['sekolah_alamat']; ?></textarea>
                            <select name="sekolah_kecamatan" id='sekolah_kecamatan' class="form-control" required>
                                <option value='0'>- Pilih kecamatan dibawah ini -</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="sekolah_kontak" class="col-sm-3 col-form-label">No Telp Sekolah</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['sekolah_kontak']; ?>" name="sekolah_kontak" type="number" class="form-control text-left" id="sekolah_kontak">
                        </div>
                    </div>
                    <!--  -->
                    <!-- <div class="form-group row">
                        <label for="kode_prodi" class="col-sm-3 col-form-label">Program Studi *</label>
                        <div class="col-sm-9">
                            <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                <option <?= option($data['kode_prodi'], $row['id']) ?> value="">Pilih prodi dibawah ini</option>
                                <?php
                                foreach ($prodi as $row) : ?>
                                    <option <?= option($data['kode_prodi'], $row['kode_prodi']) ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div> -->
                    <!-- <div class="form-group row">
                        <label for="jenis_pembiayaan" class="col-sm-3 col-form-label">Jenis Pembiayaan</label>
                        <div class="col-sm-9">
                            <select name="jenis_pembiayaan" class="form-control" id="jenis_pembiayaan">
                                <option <?= option($data['jenis_pembiayaan'], '') ?> value="">Pilih Jenis Pembiayaan dibawah ini</option>
                                <?php
                                foreach ($jenis_pembiayaan as $row) : ?>
                                    <option <?= option($data['jenis_pembiayaan'], $row['id']) ?> value="<?= $row['id']; ?>"><?= $row['nama']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    </div> -->
                    <!-- <div class="form-group row">
                        <label for="jumlah_biaya_masuk" class="col-sm-3 col-form-label">Jumlah Biaya Masuk *</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['jumlah_biaya_masuk']; ?>" name="jumlah_biaya_masuk" type="text" class="form-control text-left" id="jumlah_biaya_masuk" required>
                        </div>
                    </div> -->
                    <!-- <hr>
                    <h5>Khusus untuk mahasiswa pindahan data dibawah wajib diisi</h5>
                    <div class="form-group row">
                        <label for="sks_diakui" class="col-sm-3 col-form-label">SKS Hasil Konversi</label>
                        <div class="col-sm-9">
                            <input value="<?= $data['sks_diakui']; ?>" name="sks_diakui" type="number" class="form-control" id="sks_diakui">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_pt" class="col-sm-3 col-form-label">Kode Asal PT <br>
                            <small>Cari di pddikti.kemdikbud.go.id</small>
                        </label>
                        <div class="col-sm-9">
                            <input value="<?= $data['asal_pt']; ?>" name="asal_pt" type="number" class="form-control" id="asal_pt">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="asal_prodi" class="col-sm-3 col-form-label">Kode Asal Prodi <br>
                            <small>Cari di pddikti.kemdikbud.go.id</small>
                        </label>
                        <div class="col-sm-9">
                            <input value="<?= $data['asal_prodi']; ?>" name="asal_prodi" type="number" class="form-control" id="asal_prodi">
                        </div>
                    </div> -->
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($back); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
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
                url: "<?= base_url('mahasiswa/getDataWilayah') ?>",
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
            id: '<?= $data['kecamatan']; ?>',
            text: '<?= $data['nm_wil']; ?>'
        };

        var newOption = new Option(data.text, data.id, false, true);
        $('#kecamatan').append(newOption).trigger('change');
    });
</script>

<script>
    $(document).ready(function() {
        $("#sekolah_kecamatan").select2({
            theme: "bootstrap",
            ajax: {
                url: "<?= base_url('mahasiswa/getDataWilayah') ?>",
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

        <?php
        if (!empty($data['sekolah_kecamatan'])) { ?>
            var data = {
                id: '<?= $data['sekolah_kecamatan']; ?>',
                text: '<?= $data['sekolah_nm_wil']; ?>'
            };
        <?php } else { ?>
            var data = {
                id: '0',
                text: '- Pilih kecamatan dibawah ini -'
            };
        <?php } ?>

        var newOption = new Option(data.text, data.id, false, true);
        $('#sekolah_kecamatan').append(newOption).trigger('change');
    });
</script>