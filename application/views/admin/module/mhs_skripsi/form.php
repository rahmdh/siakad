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
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">
                        <ul class="list-group list-group-bordered">
                            <li class="list-group-item active">Detail Skripsi</li>
                            <li class="list-group-item">Jadwal Ujian</li>
                        </ul>
                    </div>
                    <div class="col-md-9">
                        <form action="<?= base_url($action); ?>" method="post">

                            <div class="form-group">
                                <label for="nim">Mahasiswa *</label>
                                <input name="nim" type="text" class="form-control" value="<?= $user['nama'] . ' - ' . $user['username']; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="judul">Judul Skripsi *</label>
                                <input name="judul" type="text" class="form-control" id="judul" placeholder="Judul" value="<?= !empty($data['judul']) ? $data['judul'] : set_value('judul'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="tgl_pengajuan">Tanggal pengajuan *</label>
                                <input name="tgl_pengajuan" type="date" class="form-control" id="tgl_pengajuan" placeholder="Isikan dengan Tanggal" value="<?= !empty($data['tgl_pengajuan']) ? $data['tgl_pengajuan'] : set_value('tgl_pengajuan'); ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-5 pr-0">
                                    <div class="form-group">
                                        <label for="start">Tanggal mulai *</label>
                                        <input name="start" type="date" class="form-control" id="start" value="<?= !empty($data['start']) ? $data['start'] : set_value('start'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="periode">Periode mulai *</label>
                                        <!-- <select name="periode" class="form-control" id="periode">
                                            <option value="">Isi dengan periode dibawah ini</option>
                                            <?php
                                            foreach ($periode as $row) :
                                                $option1 = '';
                                                if (isset($data['periode'])) :
                                                    $option1 = option($data['periode'], $row['semester']);
                                                endif; ?>
                                                <option <?= $option1; ?> value="<?= $row['semester']; ?>"><?= $row['keterangan']; ?></option>
                                            <?php
                                            endforeach; ?>
                                        </select> -->
                                        <input name="periode" type="text" class="form-control" id="periode" placeholder="periode" readonly value="<?= $user['semester']; ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="row">
                                <div class="col-md-5 pr-0">
                                    <div class="form-group">
                                        <label for="end">Tanggal selesai</label>
                                        <input name="end" type="date" class="form-control" id="end">
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="form-group">
                                        <label for="periode">Periode selesai</label>
                                        <select name="periode" class="form-control" id="periode">
                                            <option value="">Isi dengan periode dibawah ini</option>
                                            <?php
                                            foreach ($periode as $row) :
                                                $option1 = '';
                                                if (isset($data['periode'])) :
                                                    $option1 = option($data['periode'], $row['semester']);
                                                endif; ?>
                                                <option <?= $option1; ?> value="<?= $row['semester']; ?>"><?= $row['keterangan']; ?></option>
                                            <?php
                                            endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div> -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin mengirim formulir?')">Ajukan</button>
                                <a href="<?= $kembali; ?>" class="btn btn-danger">Kembali</a>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>

    </div>
</div>