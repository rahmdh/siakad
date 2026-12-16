<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .chartx {
        height: 350px;
        /* Atur tinggi sesuai kebutuhan Anda */
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-3 pb-4">
            <div>
                <h2 class="pb-2 fw-bold">Dashboard</h2>
                <h5 class="op-7 mb-2">Resume Data Sistem Informasi Akademik (SIAKAD) Periode <?= $periode['keterangan']; ?></h5>
            </div>
        </div>

        <div class="card card-stats card-round card-warning">
            <div class="card-body font-weight-bold">
                Jadwal Penginputan Kartu Rencana Studi (KRS) : <?= date_indo($periode['tgl_mulai_krs']) . ' s/d ' . date_indo($periode['tgl_akhir_krs']); ?><br>
                Jadwal Penginputan Nilai Oleh Dosen YBS : <?= date_indo($periode['tgl_mulai_nilai']) . ' s/d ' . date_indo($periode['tgl_akhir_nilai']); ?><br>
                Jadwal Pembayaran UKT : <?= date_indo($periode['tgl_mulai_bayar']) . ' s/d ' . date_indo($periode['tgl_akhir_bayar']); ?>
                <br>
                <br>
                Silahkan lakukan penginputan data ataupun pembayaran UKT sesuai dengan jadwal yang sudah ditentukan, jika dilakukan diluar tanggal tersebut maka hal tersebut diluar tanggung jawab kampus.
                <br>
                Terimakasih
            </div>
        </div>

        <?php if ($user['role'] == 'superadmin' || $user['role'] == 'akademik' || $user['role'] == 'prodi' || $user['role'] == 'fakultas') : ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body ">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center bg-light">
                                        <i class="flaticon-profile-1 text-success"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category" style="font-size: 12px;">KRS Butuh Persetujuan Dosen</p>
                                        <h4 class="card-title"><?= !empty($dosen_belum_setujui) ? number_format($dosen_belum_setujui, 0) : 0; ?>
                                            <br>
                                            <a href="<?= base_url('app/dosen_belum_setujui') ?>" class="btn btn-sm btn-block btn-primary text-light">Lihat Detail</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center bg-light">
                                        <i class="flaticon-network text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category" style="font-size: 12px;">KRS Butuh Penilaian Dosen</p>
                                        <h4 class="card-title"><?= !empty($dosen_belum_nilai) ? number_format($dosen_belum_nilai, 0) : 0; ?>
                                            <br>
                                            <a href="<?= base_url('app/dosen_belum_nilai') ?>" class="btn btn-sm btn-block btn-primary text-light">Lihat Detail</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body ">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center bg-light">
                                        <i class="flaticon-profile-1 text-success"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category" style="font-size: 12px;">Mahasiswa belum input KRS</p>
                                        <h4 class="card-title"><?= !empty($mhs_belum_krs) ? number_format($mhs_belum_krs, 0) : 0; ?>
                                            <br>
                                            <a href="<?= base_url('app/mhs_belum_krs') ?>" class="btn btn-sm btn-block btn-primary text-light">Lihat Detail</a>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">Informasi Akademik</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($pengumuman as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td>
                                        <a href="<?= base_url('app/detail_pengumuman?id=' . $row['uniqid']) ?>" class="btn-link text-dark">
                                            <?= $row['judul']; ?>
                                            <br>
                                            <span class="text-primary"><?= date_indo($row['tgl']); ?> </span>
                                        </a>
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

        <?php if ($user['role'] == 'superadmin' || $user['role'] == 'akademik' || $user['role'] == 'keuangan' || $user['role'] == 'prodi') : ?>

            <div class="row mb-3">
                <?php if ($this->session->userdata('role') != 'prodi') : ?>
                    <div class="col-md-6 ml-auto mr-auto text-center">
                        <div class="form-group">
                            <label for="kode_prodi">Program Studi *</label>
                            <select name="kode_prodi" class="form-control" id="programStudiSelect">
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

            <!--  -->
            <div id="mahasiswaData">
                <!-- Data mahasiswa akan ditampilkan di sini -->
            </div>
            <script>
                $(document).ready(function() {
                    // Fungsi untuk mengambil dan menampilkan data mahasiswa
                    function getData(prodi) {
                        $.ajax({
                            url: "<?php echo base_url('app/getDataByProdi'); ?>",
                            type: "GET",
                            data: {
                                prodi: prodi
                            },
                            success: function(data) {
                                $('#mahasiswaData').html(data);
                            }
                        });
                    }

                    // Memanggil fungsi untuk mengambil data saat halaman dimuat
                    getData('all');

                    // Memanggil fungsi untuk mengambil data ketika opsi program studi dipilih
                    $('#programStudiSelect').change(function() {
                        var prodi = $(this).val();
                        getData(prodi);
                    });
                });
            </script>

            <!--  -->

            <?php if ($user['role'] == 'superadmin' || $user['role'] == 'keuangan') : ?>
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <h4 class="card-title">
                                Informasi Keuangan Periode Ini
                            </h4>
                            <a href="<?= base_url('app/detail_keuangan'); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                                <i class="fa fa-eye"></i> Riwayat
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-0">

                        <div class="row row-card-no-pd p-0 mb-0">
                            <div class="col-sm-6 col-md-4">
                                <div class="card card-stats card-round">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-3">
                                                <div class="icon-big text-center">
                                                    <i class="flaticon-coins text-success"></i>
                                                </div>
                                            </div>
                                            <div class="col-9 col-stats">
                                                <div class="numbers">
                                                    <p class="card-category">Pemasukan</p>
                                                    <h4 class="card-title"><?= rupiah($total_uang['total_uang']); ?></h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <div class="card card-stats card-round">
                                    <div class="card-body ">
                                        <div class="numbers">
                                            <p class="card-category">Total Tagihan</p>
                                            <h4 class="card-title"><?= $total_tagihan; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <div class="card card-stats card-round">
                                    <div class="card-body ">
                                        <div class="numbers">
                                            <p class="card-category">Paid</p>
                                            <h4 class="card-title"><?= $tagihan_paid; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <div class="card card-stats card-round">
                                    <div class="card-body ">
                                        <div class="numbers">
                                            <p class="card-category">Unpaid</p>
                                            <h4 class="card-title"><?= $tagihan_unpaid; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-2">
                                <div class="card card-stats card-round">
                                    <div class="card-body ">
                                        <div class="numbers">
                                            <p class="card-category">Reversal</p>
                                            <h4 class="card-title"><?= $tagihan_reversal; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endif; ?>


            <?php if ($user['role'] == 'superadmin' || $user['role'] == 'akademik') : ?>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-profile-1 text-success"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Fakultas</p>
                                            <h4 class="card-title"><?= $fakultas; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-network text-danger"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Program Studi</p>
                                            <h4 class="card-title"><?= $total_prodi; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-profile-1 text-success"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Dosen</p>
                                            <h4 class="card-title"><?= $total_dosen; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-profile-1 text-success"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Dokumen</p>
                                            <h4 class="card-title"><?= $dokumen; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-profile-1 text-success"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Pengumuman</p>
                                            <h4 class="card-title"><?= $pengumuman_tot; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card card-stats card-round">
                            <div class="card-body ">
                                <div class="row">
                                    <div class="col-5">
                                        <div class="icon-big text-center bg-light">
                                            <i class="flaticon-profile-1 text-success"></i>
                                        </div>
                                    </div>
                                    <div class="col-7 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Total Ruang Kelas</p>
                                            <h4 class="card-title"><?= $ruang; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="col-sm-12 col-md-12">
                        <div class="card card-stats card-round">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-2">
                                        <div class="icon-big text-center bg-light">
                                            <i class="fas fa-outdent"></i>
                                        </div>
                                    </div>
                                    <div class="col-2 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Wisudawan</p>
                                            <h4 class="card-title"><?= $total_wisuda; ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-2 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Dropout</p>
                                            <h4 class="card-title"><?= $total_do; ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-4 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">Mengundurkan Diri</p>
                                            <h4 class="card-title"><?= $total_undur; ?></h4>
                                        </div>
                                    </div>

                                    <div class="col-2 col-stats">
                                        <div class="numbers">
                                            <p class="card-category">DLL</p>
                                            <h4 class="card-title"><?= $total_keluar; ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endif; ?>

        <?php elseif ($user['role'] == 'keuangan') : ?>

        <?php elseif ($user['role'] == 'prodi') : ?>

            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round">
                    <div class="card-body ">
                        <div class="row">
                            <div class="col-5">
                                <div class="icon-big text-center bg-light">
                                    <i class="flaticon-users text-warning"></i>
                                </div>
                            </div>
                            <div class="col-7 col-stats">
                                <div class="numbers">
                                    <p class="card-category">Mahasiswa Aktif</p>
                                    <h4 class="card-title"><?= $total_mhs_aktif; ?></h4>
                                    <hr>
                                    <p class="card-category">Mahasiswa Nonaktif</p>
                                    <h4 class="card-title"><?= $total_mhs_nonaktif; ?></h4>
                                    <hr>
                                    <p class="card-category">Mahasiswa Cuti</p>
                                    <h4 class="card-title"><?= $total_mhs_cuti; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5">
                                <div class="icon-big text-center bg-light">
                                    <i class="flaticon-network text-danger"></i>
                                </div>
                            </div>
                            <div class="col-7 col-stats">
                                <div class="numbers">
                                    <p class="card-category">Total Wisudawan</p>
                                    <h4 class="card-title"><?= $total_wisuda; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5">
                                <div class="icon-big text-center bg-light">
                                    <i class="flaticon-network text-danger"></i>
                                </div>
                            </div>
                            <div class="col-7 col-stats">
                                <div class="numbers">
                                    <p class="card-category">Mahasiswa DO / Mengundurkan Diri</p>
                                    <h4 class="card-title"><?= $total_keluar; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas class="chartx" id="jkChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas class="chartx" id="keluarChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($user['role'] == 'dosen') : ?>
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body ">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center bg-light">
                                        <i class="flaticon-users text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Mahasiswa Bimbingan</p>
                                        <h4 class="card-title"><?= $total_mhs_pa['total_mhs']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="flaticon-network text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Mahasiswa belum ajukan KRS</p>
                                        <h4 class="card-title"><?= $belum_ajukan; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="flaticon-network text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Butuh pengecekan KRS</p>
                                        <h4 class="card-title"><?= $belum_disetujui; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="flaticon-network text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Mahasiswa yang ditolak KRSnya</p>
                                        <h4 class="card-title"><?= $total_mhs_pa['ditolak']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="flaticon-network text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Mahasiswa yang disetujui KRSnya</p>
                                        <h4 class="card-title"><?= $total_mhs_pa['disetujui']; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Jadwal Ajar Semester Ini</p>
                                        <h4 class="card-title"><?= $jadwal_mengajar; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($user['role'] == 'mahasiswa') : ?>
            <div class="row">
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">Jadwal Kuliah</p>
                                        <h4 class="card-title"><?= $jadwal; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">SKS yang telah ditempuh</p>
                                        <h4 class="card-title"><?= $sks_total; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="card card-stats card-round">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center  bg-light">
                                        <i class="fas fa-chalkboard-teacher text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 col-stats">
                                    <div class="numbers">
                                        <p class="card-category">IPK Terakhir </p>
                                        <h4 class="card-title"><?= $ipk; ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="col-12 text-right text-muted">
            *Data yang ditampilkan merupakan data pada periode yang aktif
        </div>
    </div>
</div>