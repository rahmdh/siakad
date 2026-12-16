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
                    <h4 class="card-title"><?= $table; ?> <br>
                        <small>Judul: <?= $survei['nama']; ?></small><br>
                        <small>Periode: <?= $survei['periode']; ?></small><br>
                        <small>Jadwal: <?= date_indo($survei['start']) . ' s/d ' . date_indo($survei['end']); ?></small>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <canvas class="chartx" id="pie"></canvas>
                    </div>
                    <div class="col-md-8">
                        <div class="accordion" id="accordionExample">
                            <?php
                            $kategori_old = '';
                            $no = 1;
                            foreach ($result_all_detail as $row) : ?>
                                <?php if ($kategori_old != $row['kategori'] and $no > 1) :
                                    echo '          </div>
                                                </div>
                                            </div>';
                                endif;
                                ?>

                                <?php if ($kategori_old != $row['kategori']) :
                                    echo '
                                            
                                    <div class="card mb-1">
                                    <div class="card-header" id="heading' . $no . '">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left px-3" type="button" data-toggle="collapse" data-target="#collapse' . $no . '" aria-expanded="false" aria-controls="collapse' . $no . '">
                                                ' . $row['kategori'] . '
                                            </button>
                                        </h2>
                                    </div>
    
                                    <div id="collapse' . $no . '" class="collapse" aria-labelledby="heading' . $no . '" data-parent="#accordionExample">
                                        <div class="card-body">
                                    
                                    
                                    ';
                                endif; ?>

                                <?= $row['no'] . '. ' . $row['pertanyaan'] ?><br>
                                <div class="px-3">
                                    Sangat Baik - <?= $row['sangat_baik']; ?> Responden<br>
                                    Baik - <?= $row['baik']; ?> Responden<br>
                                    Kurang - <?= $row['kurang']; ?> Responden<br>
                                    Sangat Kurang - <?= $row['sangat_kurang']; ?> Responden</p>
                                </div>
                                <hr>

                            <?php
                                $kategori_old = $row['kategori'];
                                $no++;
                            endforeach;
                            echo '          </div>
                                        </div>
                                    </div>';
                            ?>
                        </div>

                    </div>

                    <div class="col-md-12 mt-5">
                        <hr>
                        <div class="text-center">
                            <h4>Daftar indikator yang memiliki kinerja buruk</h4>
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatables" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kategori</th>
                                        <th>Indikator</th>
                                        <th>Kurang</th>
                                        <th>Sangat Kurang</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    foreach ($result_all_detail as $row) :
                                        if ($row['kurang'] >= 1 or $row['sangat_kurang'] >= 1) :
                                    ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $row['kategori']; ?></td>
                                                <td><?= $row['pertanyaan']; ?></td>
                                                <td><?= $row['kurang']; ?></td>
                                                <td><?= $row['sangat_kurang']; ?></td>
                                            </tr>
                                    <?php
                                            $no++;
                                        endif;
                                    endforeach; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>

                    <!-- DAFTAR PRODI -->
                    <div class="col-md-12 mt-5">
                        <hr>
                        <div class="text-center">
                            <h4>Daftar Program Studi</h4>
                        </div>
                        <div class="table-responsive">
                            <table id="basic-datatables1" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Aksi</th>
                                        <th>No</th>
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
                                    foreach ($result_all_prodi as $row_prodi) :
                                    ?>
                                        <tr>
                                            <td>
                                                <a href="<?= base_url('survei/evaluasi_prodi?survei_id=' . $row_prodi['survei_id'] . '&prodi=' . $row_prodi['kode_prodi']); ?>" class="btn btn-secondary">
                                                    <i class="far fa-eye"></i> lihat hasil evaluasi
                                                </a>
                                            </td>
                                            <td><?= $no; ?></td>
                                            <td><?= $row_prodi['nama_prodi']; ?></td>
                                            <td><?= $row_prodi['sb_persen']; ?> %</td>
                                            <td><?= $row_prodi['b_persen']; ?> %</td>
                                            <td><?= $row_prodi['k_persen']; ?> %</td>
                                            <td><?= $row_prodi['sk_persen']; ?> %</td>
                                        </tr>
                                    <?php
                                        $no++;
                                    endforeach; ?>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="card-footer">
        <a class="btn btn-danger btn-block" href="<?= $kembali; ?>"> Kembali
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
$total_indikator = $result_all['sangat_baik'] + $result_all['baik'] + $result_all['kurang'] + $result_all['sangat_kurang'];
$persen_sb = ($result_all['sangat_baik'] / $total_indikator) * 100;
$persen_b = ($result_all['baik'] / $total_indikator) * 100;
$persen_k = ($result_all['kurang'] / $total_indikator) * 100;
$persen_sk = ($result_all['sangat_kurang'] / $total_indikator) * 100;
?>
<script>
    const data = {
        labels: [
            'Sangat baik', 'Baik', 'Kurang', 'Sangat kurang'
        ],
        datasets: [{
            // label: 'Total indikator',
            data: [<?= $persen_sb . ',' . $persen_b . ',' . $persen_k . ',' . $persen_sk; ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgb(255, 99, 132)',
                'rgb(54, 162, 235)',
                'rgb(255, 205, 86)'
            ],
            hoverOffset: 5
        }]
    };

    // Configurasi Chart
    const config = {
        type: 'pie',
        data: data,
        options: {
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            var label = context.dataset.label || '';
                            var label1 = context.label || '';
                            var value = context.formattedValue;
                            return value + ' %' + ' menilai ' + label1;
                        }
                    }
                }
            }
        }
    };

    // Inisialisasi Chart
    var pie = new Chart(
        document.getElementById('pie'),
        config
    );
</script>