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

        <div class="row">
            <div class="col-md-8">
                <div class="card card-with-nav">
                    <?php $this->load->view('admin/module/mhs_profil/lihat/card-header'); ?>

                    <div class="card-body">
                        <div class="tab-content mt-2 mb-3" id="pills-tabContent">

                            <?php foreach ($khssemester as $row) :
                                $show = '';
                                if (isset($edom)) :
                                    $cek_edom = $this->M_Edom->getByPeriode($row['semester']);
                                    if (!empty($cek_edom)) :
                                        $show = 'show';
                                    endif;
                                endif;
                            ?>
                                <div id="accordion">
                                    <div class="card mb-2">
                                        <div class="card-header" id="heading<?= $row['semester']; ?>">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapse<?= $row['semester']; ?>" aria-expanded="true" aria-controls="collapse<?= $row['semester']; ?>">
                                                    Kartu Hasil Studi (<?= $row['keterangan']; ?>)
                                                </button>
                                                <a href="<?= base_url('mhs_khs/cetak/' . $row['nim'] . '/' . $row['semester']); ?>" class="btn btn-sm btn-dark float-right" target="_blank">Cetak KHS</a>
                                            </h5>
                                        </div>

                                        <div id="collapse<?= $row['semester']; ?>" class="collapse <?= $show; ?>" aria-labelledby="heading<?= $row['semester']; ?>" data-parent="#accordion">
                                            <div class="card-body">

                                                <table class="table table-bordered datadiri">
                                                    <tbody>
                                                        <tr class="bg-light p-1 text-center">
                                                            <td colspan="4" style="height: 60px;"><b>KHS Periode </b></td>
                                                        </tr>

                                                        <tr>
                                                            <th style="width:20%;"><b>Nama Mahasiswa</b></th>
                                                            <td style="width:30%;"><?= $data['nama'] . ' - ' . $data['nim']; ?></td>
                                                            <td><b>Periode</b></td>
                                                            <td><?= $row['semester']; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th><b>Program Studi</b></th>
                                                            <td><?= $data['nama_prodi']; ?></td>
                                                            <th><b>Semester</b></th>
                                                            <?php
                                                            $semester_ke = $this->M_Mahasiswa->getSemester($row['nim'], $row['semester']);
                                                            ?>
                                                            <td><?= $semester_ke; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <hr>

                                                <?php if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') : ?>
                                                    <form action="<?= base_url($action); ?>" method="post">
                                                        <input type="hidden" name="tes" value="tes">
                                                    <?php endif; ?>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr role="row">
                                                                    <th rowspan="2" style="text-align: center; vertical-align: middle;">No.</th>
                                                                    <th rowspan="2" style="text-align: center; vertical-align: middle;">Matakuliah</th>
                                                                    <th rowspan="2" style="text-align: center; vertical-align: middle;">Dosen Pengampu</th>
                                                                    <th rowspan="2" style="text-align: center; vertical-align: middle;">SKS</th>
                                                                    <th colspan="3" style="text-align: center;">Nilai</th>
                                                                    <th rowspan="2" style="text-align: center; vertical-align: middle; ">SKS * Indeks</th>
                                                                </tr>
                                                                <tr>
                                                                    <th>Angka</th>
                                                                    <th>Huruf</th>
                                                                    <th>Indeks</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <?php
                                                                $khs = $this->M_Khs->get($row['nim'], $row['semester']);
                                                                $no = 1;
                                                                foreach ($khs as $row1) : ?>
                                                                    <tr>
                                                                        <td><?= $no; ?></td>
                                                                        <td>
                                                                            <?= $row1['kode_mk'] . ' - ' . $row1['nama_mk'] . ' (Kelas ' . $row1['nama_kelas'] . ')'; ?>
                                                                            <br>
                                                                            <?php
                                                                            if ((isset($edom)) and ($edom > 0) and (!empty($cek_edom))) : ?>
                                                                                <a class="btn btn-xs btn-primary mb-2 text-white" href="<?= base_url('mhs_khs/edom?edom=' . $cek_edom['uniqid'] . '&jadwal=' . $row1['jadwal_id'] . '&krs=' . $row1['krs_id']); ?>">Isi EDOM</a>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td><?= $row1['nama_dosen'] . ' (' . $row1['nidn'] . ')'; ?></td>
                                                                        <td><?= $row1['total_sks']; ?></td>
                                                                        <td>
                                                                            <?php if (($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') and $row1['nama_dosen'] != 'NILAI KONVERSI') : ?>
                                                                                <input type="text" style="width:80px;" class="form-control" name="nilai_angka[]" id="nilai_angka" value="<?= $row1['nilai_angka']; ?>" required>
                                                                                <input type="hidden" name="krs_id[]" value="<?= $row1['krs_id']; ?>" readonly>
                                                                            <?php else : ?>
                                                                                <?= $row1['nilai_angka']; ?>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td><?= $row1['nilai_huruf']; ?></td>
                                                                        <td><?= $row1['nilai_indeks']; ?></td>
                                                                        <td><?= $row1['nilai_indeks'] * $row1['total_sks']; ?></td>
                                                                    </tr>
                                                                <?php
                                                                    $no++;
                                                                endforeach; ?>

                                                                <?php if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') : ?>
                                                                    <tr>
                                                                        <td colspan="8" class="text-right"><button type="submit" class="btn btn-sm btn-primary">Simpan</button></td>
                                                                    </tr>
                                                                <?php endif; ?>

                                                                <?php
                                                                // $total_sks = $this->M_Krs->total_sks($row['nim'], $row['semester']);
                                                                // $total_sks_keseluruhan = $this->M_Krs->total_sks_keseluruhan($row['nim'], $row['semester']);
                                                                // $totalMutu = $this->M_Khs->getTotalMutu($row['nim'], $row['semester']);
                                                                // $totalMutuKeseluruhan = $this->M_Khs->getTotalMutuKeseluruhan($row['nim'], $row['semester']);

                                                                // $ips = ROUND($totalMutu['total_mutu'] / $total_sks['total_sks'], 2);
                                                                // $ipk = ROUND($totalMutuKeseluruhan['total_mutu'] / $total_sks_keseluruhan['total_sks'], 2);
                                                                $m_ips = $this->M_Data->ips($row['nim'], $row['semester']);
                                                                $m_ipk = $this->M_Data->ipk($row['nim'], $row['semester']);

                                                                if (empty($m_ips)) :
                                                                    $ips = 0;
                                                                    $sks_semester = 0;
                                                                else :
                                                                    $ips = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
                                                                    $sks_semester = $m_ips['total_sks'];
                                                                endif;

                                                                if (empty($m_ipk)) :
                                                                    $ipk = 0;
                                                                    $sks_total = 0;
                                                                else :
                                                                    $ipk = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
                                                                    $sks_total = $m_ipk['total_sks'];
                                                                endif;
                                                                ?>
                                                                <tr>
                                                                    <td colspan="3"><b>Total SKS</b></td>
                                                                    <td colspan="1"><?= $m_ips['total_sks']; ?></td>
                                                                    <td colspan="3"></td>
                                                                    <td style="text-align: right;"><?= $m_ips['total_mutu']; ?></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="7" style="text-align: right;"><b>IPS ( Indeks Prestasi Semester )</b></td>
                                                                    <td style="text-align: right;"><b><?= $ips; ?></b></td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="7" style="text-align: right;"><b>IPK ( Indeks Prestasi Kumulatif )</b></td>
                                                                    <td style="text-align: right;"><b><?= $ipk; ?></b></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <?php if ($this->session->userdata('role') == 'superadmin' || $this->session->userdata('role') == 'akademik') : ?>
                                                    </form>
                                                <?php endif; ?>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>


                            <a class="btn btn-dark ml-auto" href="<?= base_url('mhs_khs/transkip/' . $data['nim']); ?>" target="_blank">
                                <i class="fa fa-print"></i>
                                Cetak Transkip Nilai
                            </a>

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