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

        <?php if ($user['role'] == 'dosen') : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Pilih Program Studi Terlebih Dahulu</h4>
                    </div>
                </div>
                <form action="<?= base_url($action); ?>" method="get">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mulai_semester">Periode Perkuliahan *</label>
                                    <select name="mulai_semester" class="form-control" id="mulai_semester">
                                        <option value="all">Tampilkan semua periode perkuliahan</option>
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
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php if (isset($kode_prodi) or isset($mulai_semester)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title"><?= $table; ?> periode <?= $mulai_semester; ?>
                            <br>
                            <?php if (isset($dosen)) : ?>
                                <small>
                                    Nama: <?= $dosen['nama']; ?><br>
                                    NIDN: <?= $dosen['nidn']; ?><br>
                                </small>
                            <?php endif; ?>
                        </h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Action</th>
                                    <th>No</th>
                                    <th>Matakuliah</th>
                                    <th>Program Studi</th>
                                    <th>Jumlah Mahasiswa</th>
                                    <th>Periode</th>
                                    <th>Jadwal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($data as $row) :
                                    $terisi = $this->db->query("
                                        SELECT COUNT(krs.jadwal_id) terisi FROM krs WHERE jadwal_id = '" . $row['jadwal_id'] . "'
                                        ")->row_array();
                                ?>
                                    <tr>
                                        <td>
                                            <?php if ($user['role'] == 'dosen') :
                                                $url = base_url("dosen_edom/edom?jadwal_id=$row[jadwal_id]&semester=$row[semester]");
                                            else :
                                                $url = base_url("edom/evaluasi_detail?nidn=$row[nidn]&prodi=$kode_prodi&jadwal_id=$row[jadwal_id]&semester=$row[semester]");
                                            endif; ?>

                                            <?php if (empty($terisi['terisi'])) : ?>
                                                <a class="btn btn-sm btn-primary text-light" href="<?= $url; ?>">lihat edom</a>
                                            <?php else : ?>
                                                <a class="btn btn-sm btn-primary text-light" onClick="JavaScript:newWindow('<?= $url; ?>')">lihat edom</a>
                                            <?php endif; ?>


                                        </td>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                                        <td><?= $row['nama_prodi']; ?></td>
                                        <td><?= $terisi['terisi']; ?></td>
                                        <td><?= $row['semester']; ?></td>
                                        <td><?= hari($row['hari']) . ', ' . substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3); ?></td>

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


        <?php if ($user['role'] != 'dosen') : ?>
            <a href="<?= $kembali; ?>" class="btn btn-md btn-danger">Kembali</a>
        <?php endif; ?>

    </div>
</div>