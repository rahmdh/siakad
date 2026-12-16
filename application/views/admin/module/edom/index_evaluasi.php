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

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Pilih Program Studi Terlebih Dahulu</h4>
                </div>
            </div>
            <form action="<?= base_url($aksi); ?>" method="get">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mulai_semester">Periode Perkuliahan *</label>
                                <select name="mulai_semester" class="form-control" id="mulai_semester" required>
                                    <option value="">Pilih salah satu periode perkuliahan</option>
                                    <?php
                                    foreach ($periode as $row) :
                                        $option1 = '';
                                        if (isset($mulai_semester)) :
                                            $option1 = option($mulai_semester, $row['periode']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row['periode']; ?>"><?= $row['periode']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <?php if ($user['role'] != 'prodi') : ?>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_prodi">Program Studi *</label>
                                    <select name="kode_prodi" class="form-control" id="kode_prodi">
                                        <option value="all">Tampilkan semua prodi</option>
                                        <?php
                                        foreach ($prodi as $row) :
                                            $option = '';
                                            if (isset($kode_prodi)) :
                                                $option = option($kode_prodi, $row['kode_prodi']);
                                            endif; ?>
                                            <option <?= $option; ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <?php if (isset($kode_prodi) or isset($mulai_semester)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title"><?= $table; ?></h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center">Action</th>
                                    <th>No</th>
                                    <th>Dosen</th>
                                    <th>Jumlah Kelas</th>
                                    <th>Program Studi</th>
                                    <th>Sangat Baik</th>
                                    <th>Baik</th>
                                    <th>Kurang</th>
                                    <th>Sangat Kurang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($data as $row) : ?>
                                    <tr>
                                        <td>
                                            <a class="btn btn-sm btn-primary text-light" href='<?= base_url("edom/evaluasi?nidn=$row[nidn]&mulai_semester=$mulai_semester&kode_prodi=$kode_prodi"); ?>'>lihat Jadwal</a>
                                        </td>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['nama_dosen'] . " ($row[nidn])"; ?></td>
                                        <td><?= $row['total_kelas']; ?></td>
                                        <td><?= $row['nama_prodi']; ?></td>
                                        <td><?= $row['sb_persen']; ?>%</td>
                                        <td><?= $row['b_persen']; ?>%</td>
                                        <td><?= $row['k_persen']; ?>%</td>
                                        <td><?= $row['sk_persen']; ?>%</td>
                                        </td>
                                    </tr>
                                <?php
                                    $no++;
                                endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>