<style>
    span.select2.select2-container.select2-container--bootstrap {
        width: 100% !important;
    }
</style>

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
            <!-- <form action="<?= base_url($action); ?>" method="post"> -->
            <?= form_open_multipart(base_url($action), array('id' => 'myForm')); ?>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-2">
                        <?php if (empty($data['foto'])) :
                            $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                        else :
                            $img = base_url('assets/profile/' . $data['foto']);
                        endif; ?>
                        <!-- <img src="<?= $img; ?>" alt="" class=" w-100"> -->
                        <div class="input-file input-file-image">
                            <img class="img-upload-preview" width="150" src="<?= $img; ?>" alt="preview">
                            <input type="file" class="form-control form-control-file" id="uploadImg2" name="uploadImg2" accept="image/*">
                            <label for="uploadImg2" class="label-input-file btn btn-sm btn-block btn-black">
                                <span class="btn-label">
                                    <i class="fa fa-file-image"></i>
                                </span>
                                Upload Image
                            </label>
                        </div>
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
                                    <div class="col-6 border-bottom p-1"> Aktif</div>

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
                            <div class="col-12 text-center my-2">
                                <small>Jika ingin mengganti data diatas, silahkan hubungi pihak akademik</small>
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
                                <a class="nav-link  active" id="pills-umum-tab" data-toggle="pill" href="#pills-umum" role="tab" aria-controls="pills-umum" aria-selected="true">Informasi Umum</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link " id="pills-ortu-tab" data-toggle="pill" href="#pills-ortu" role="tab" aria-controls="pills-ortu" aria-selected="false">Orang Tua</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link " id="pills-wali-tab" data-toggle="pill" href="#pills-wali" role="tab" aria-controls="pills-wali" aria-selected="false">Wali</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="pills-sekolah-tab" data-toggle="pill" href="#pills-sekolah" role="tab" aria-controls="pills-sekolah" aria-selected="false">Asal Sekolah</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link " id="pills-account-tab" data-toggle="pill" href="#pills-account" role="tab" aria-controls="pills-account" aria-selected="false">Account</a>
                            </li>
                        </ul>

                        <div class="text-center mb-4">
                            <div class="badge badge-danger text-wrap">Data yang anda input akan menjadi acuan pelaporan data ke pusat. Oleh karena itu isilah dengan data yang baik dan benar.</div>
                        </div>

                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-umum" role="tabpanel" aria-labelledby="pills-umum-tab">

                                <div class="form-group row">
                                    <label for="nik" class="col-sm-4 col-form-label">Nomor Induk Kependudukan *</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['nik']; ?>" name="nik" type="text" class="form-control" placeholder="NIK Wajib 16 karakter." required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="nisn" class="col-sm-4 col-form-label">Nomor Induk Siswa Nasional *</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['nisn']; ?>" name="nisn" type="text" class="form-control" placeholder="NISN Wajib 10 Karakter" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="agama" class="col-sm-4 col-form-label">Agama *</label>
                                    <div class="col-sm-8">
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
                                    <label for="npwp" class="col-sm-4 col-form-label">Nomor Pokok Wajib Pajak</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['npwp']; ?>" name="npwp" type="text" class="form-control" placeholder="NPWP terdiri dari 15 (lima belas) digit">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="jalan" class="col-sm-4 col-form-label">Tempat Tinggal</label>
                                    <div class="col-sm-8">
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

                                        <input value="<?= $data['kode_pos']; ?>" name="kode_pos" type="text" class="form-control mt-3" placeholder="Kode Pos" placeholder="Kode Pos terdiri dari 5 (lima) digit">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="jenis_tinggal" class="col-sm-4 col-form-label">Jenis Tempat Tinggal</label>
                                    <div class="col-sm-8">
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
                                    <label for="alat_transportasi" class="col-sm-4 col-form-label">Kendaraan Transportasi</label>
                                    <div class="col-sm-8">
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
                                    <label for="telp_rumah" class="col-sm-4 col-form-label">No Telp Rumah</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['telp_rumah']; ?>" name="telp_rumah" type="number" class="form-control" id="telp_rumah">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="no_hp" class="col-sm-4 col-form-label">No Hp Mahasiswa *</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['no_hp']; ?>" name="no_hp" type="number" class="form-control" id="no_hp" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="email" class="col-sm-4 col-form-label">Alamat Email *</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['email']; ?>" name="email" type="email" class="form-control" id="email" placeholder="mail@stainkepri.ac.id" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="kps" class="col-sm-4 col-form-label">Penerima KPS ? *</label>
                                    <div class="col-sm-8">
                                        <select name="kps" class="form-control" id="exampleFormControlSelect1" required>
                                            <option <?= option($data['kps'], '') ?> value="">Pilih salah satu</option>
                                            <option <?= option($data['kps'], '1') ?> value="1">Ya</option>
                                            <option <?= option($data['kps'], '0') ?> value="0">Tidak</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="no_kps" class="col-sm-4 col-form-label">No KPS</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['no_kps']; ?>" name="no_kps" type="text" class="form-control" id="no_kps" placeholder="Wajib diisi apabila penerima KPS">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="jenis_pembiayaan" class="col-sm-4 col-form-label">Jenis Pembiayaan</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['nama_jenispembiayaan']; ?>" name="jenis_pembiayaan" type="text" class="form-control" id="jenis_pembiayaan" readonly>

                                    </div>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="pills-ortu" role="tabpanel" aria-labelledby="pills-ortu-tab">

                                <div class="form-group row">
                                    <label for="ayah_nik" class="col-sm-4 col-form-label">NIK Ayah</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['ayah_nik']; ?>" name="ayah_nik" type="number" class="form-control" id="ayah_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ayah_nama" class="col-sm-4 col-form-label">Nama Ayah</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['ayah_nama']; ?>" name="ayah_nama" type="text" class="form-control" id="ayah_nama">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ayah_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Ayah</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['ayah_tgl_lahir']; ?>" name="ayah_tgl_lahir" type="date" class="form-control" id="ayah_tgl_lahir">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ayah_pendidikan" class="col-sm-4 col-form-label">Pendidikan Ayah</label>
                                    <div class="col-sm-8">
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
                                    <label for="ayah_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Ayah</label>
                                    <div class="col-sm-8">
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
                                    <label for="ayah_penghasilan" class="col-sm-4 col-form-label">Penghasilan Ayah</label>
                                    <div class="col-sm-8">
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
                                    <label for="ibu_nik" class="col-sm-4 col-form-label">NIK Ibu</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['ibu_nik']; ?>" name="ibu_nik" type="number" class="form-control" id="ibu_nik" placeholder="NIK terdiri dari 16 (enam belas) digit">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ibu_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Ibu</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['ibu_tgl_lahir']; ?>" name="ibu_tgl_lahir" type="date" class="form-control" id="ibu_tgl_lahir">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="ibu_pendidikan" class="col-sm-4 col-form-label">Pendidikan Ibu</label>
                                    <div class="col-sm-8">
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
                                    <label for="ibu_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Ibu</label>
                                    <div class="col-sm-8">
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
                                    <label for="ibu_penghasilan" class="col-sm-4 col-form-label">Penghasilan Ibu</label>
                                    <div class="col-sm-8">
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

                            </div>

                            <div class="tab-pane fade" id="pills-wali" role="tabpanel" aria-labelledby="pills-wali-tab">

                                <div class="form-group row">
                                    <label for="wali_nama" class="col-sm-4 col-form-label">Nama Wali</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['wali_nama']; ?>" name="wali_nama" type="text" class="form-control" id="wali_nama">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="wali_tgl_lahir" class="col-sm-4 col-form-label">Tanggal Lahir Wali</label>
                                    <div class="col-sm-8">
                                        <input value="<?= $data['wali_tgl_lahir']; ?>" name="wali_tgl_lahir" type="date" class="form-control" id="wali_tgl_lahir">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="wali_pendidikan" class="col-sm-4 col-form-label">Pendidikan Wali</label>
                                    <div class="col-sm-8">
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
                                    <label for="wali_pekerjaan" class="col-sm-4 col-form-label">Pekerjaan Wali</label>
                                    <div class="col-sm-8">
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
                                    <label for="wali_penghasilan" class="col-sm-4 col-form-label">Penghasilan Wali</label>
                                    <div class="col-sm-8">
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

                            </div>

                            <!-- WALI -->
                            <div class="tab-pane fade" id="pills-sekolah" role="tabpanel" aria-labelledby="pills-sekolah-tab">

                                <!-- ASAL SEKOLAH -->
                                <div class="form-group row">
                                    <label for="sekolah_nama" class="col-sm-3 col-form-label">Asal Sekolah*</label>
                                    <div class="col-sm-9">
                                        <input value="<?= $data['sekolah_nama']; ?>" name="sekolah_nama" type="text" class="form-control text-left" id="sekolah_nama" placeholder="EX: SMAN 1 TANJUNGPINANG">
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
                                        <textarea name="sekolah_alamat" class="form-control text-left mb-3" id="sekolah_alamat"><?= $data['sekolah_alamat']; ?></textarea>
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
                            </div>

                            <div class="tab-pane fade" id="pills-account" role="tabpanel" aria-labelledby="pills-account-tab">
                                <div class="form-group row">
                                    <label for="password" class="col-sm-4 col-form-label">Password Baru</label>
                                    <div class="col-sm-8">
                                        <input name="password2" type="password" class="form-control" placeholder="Isi apabila anda ingin mengganti password anda">
                                    </div>

                                    <label for="password_konfirm" class="col-sm-4 col-form-label">Konfirmasi Password Baru</label>
                                    <div class="col-sm-8">
                                        <input name="password3" type="password" class="form-control" placeholder="Wajib diisi apabila anda ingin mengganti password anda">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
            <div class="card-footer">
                <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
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

        <?php
        $cek_kecamatan = $this->db->query('select * from data_wilayah where id_wil = "' . $data['kecamatan'] . '"')->num_rows();
        if ($cek_kecamatan == 1) { ?>
            var data = {
                id: '<?= $data['kecamatan']; ?>',
                text: '<?= $data['nm_wil']; ?>'
            };
        <?php } else { ?>
            var data = {
                id: 0,
                text: '- Pilih kecamatan dibawah ini -'
            };
        <?php } ?>

        var newOption = new Option(data.text, data.id, false, true);
        $('#kecamatan').append(newOption).trigger('change');
    });
</script>

<script>
    $(document).ready(function() {
        $("#sekolah_kecamatan").select2({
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

        <?php
        if (!empty($data['sekolah_kecamatan'])) { ?>
            var data = {
                id: '<?= $data['sekolah_kecamatan']; ?>',
                text: '<?= $data['sekolah_nm_wil']; ?>'
            };
        <?php } else { ?>
            var data = {
                id: 0,
                text: '- Pilih kecamatan dibawah ini -'
            };
        <?php } ?>

        var newOption = new Option(data.text, data.id, false, true);
        $('#sekolah_kecamatan').append(newOption).trigger('change');
    });
</script>

<script>
    $("#myForm").submit(function(event) {
        var kecamatan = $("#kecamatan").val();
        var sekolah_kecamatan = $("#sekolah_kecamatan").val();
        var sekolah_nama = $(".sekolah_nama").val();
        var sekolah_alamat = $(".sekolah_alamat").val();
        var sekolah_jenis = $("#sekolah_jenis").val();
        if (kecamatan === "0") {
            alert("Lengkapi alamat terlebih dahulu!");
            event.preventDefault();
        } else if (sekolah_kecamatan === "0" || sekolah_nama === "" || sekolah_alamat === "" || sekolah_jenis === "") {
            alert("Lengkapi asal sekolah terlebih dahulu!");
            event.preventDefault();
        }
    });
</script>