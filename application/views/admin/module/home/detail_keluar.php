<div class="container">
    <div class="page-inner">

        <?php if ($prodi == 'all') :
            echo "<h4>Data keseluruhan program studi</h4>";
        else : ?>
            <h4>Data program studi <?= $program_studi['nama_prodi']; ?></h4>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">Grafik Jumlah Mahasiswa Keluar per Periode</div>
            <div class="card-body">

                <div class="chart-container mb-3">
                    <canvas class="chartx" id="keluarChart"></canvas>
                </div>

            </div>
            <div class="card-footer">
                <a href="<?= base_url('app'); ?>" class="btn btn-sm btn-danger">Kembali</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Mahasiswa keluar
    <?php
    $semester_keluar = array();
    $lulus = array();
    $mutasi = array();
    $do = array();
    $undur_diri = array();
    $putus = array();
    $wafat = array();
    $hilang = array();
    $tahun = '';
    // print_r($total_mhs_keluar_per_periode);
    // die();
    foreach ($total_mhs_keluar_per_periode as $row) :
        if ($tahun != $row['semester_keluar']) :
            array_push($semester_keluar, $row['semester_keluar']);
        endif;
        if ($row['jk_id'] == '1') :
            array_push($lulus, $row['total']);
        // array_push($mutasi, 0);
        // array_push($do, 0);
        // array_push($undur_diri, 0);
        // array_push($putus, 0);
        // array_push($wafat, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '2') :
            array_push($mutasi, $row['total']);
        // array_push($lulus, 0);
        // array_push($do, 0);
        // array_push($undur_diri, 0);
        // array_push($putus, 0);
        // array_push($wafat, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '3') :
            array_push($do, $row['total']);
        // array_push($lulus, 0);
        // array_push($mutasi, 0);
        // array_push($undur_diri, 0);
        // array_push($putus, 0);
        // array_push($wafat, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '4') :
            array_push($undur_diri, $row['total']);
        // array_push($lulus, 0);
        // array_push($mutasi, 0);
        // array_push($do, 0);
        // array_push($putus, 0);
        // array_push($wafat, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '5') :
            array_push($putus, $row['total']);
        // array_push($lulus, 0);
        // array_push($mutasi, 0);
        // array_push($do, 0);
        // array_push($undur_diri, 0);
        // array_push($wafat, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '6') :
            array_push($wafat, $row['total']);
        // array_push($lulus, 0);
        // array_push($mutasi, 0);
        // array_push($do, 0);
        // array_push($undur_diri, 0);
        // array_push($putus, 0);
        // array_push($hilang, 0);
        elseif ($row['jk_id'] == '7') :
            array_push($hilang, $row['total']);
        // array_push($lulus, 0);
        // array_push($mutasi, 0);
        // array_push($do, 0);
        // array_push($undur_diri, 0);
        // array_push($putus, 0);
        // array_push($wafat, 0);
        endif;
        $tahun = $row['semester_keluar'];
    endforeach;
    ?>

    const data_keluar = {
        labels: [
            <?php foreach ($semester_keluar as $row) :
                echo $row . ',';
            endforeach; ?>
        ],
        datasets: [{
                label: 'Lulus',
                data: [<?php foreach ($lulus as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(255, 99, 132, 0.5)'
            },
            {
                label: 'Mutasi',
                data: [<?php foreach ($mutasi as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            },
            {
                label: 'Dikeluarkan(DO)',
                data: [<?php foreach ($do as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            },
            {
                label: 'Mengundurkan diri',
                data: [<?php foreach ($undur_diri as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            },
            {
                label: 'Putus Sekolah',
                data: [<?php foreach ($putus as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            },
            {
                label: 'Wafat',
                data: [<?php foreach ($wafat as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            },
            {
                label: 'Hilang',
                data: [<?php foreach ($hilang as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                // backgroundColor: 'rgba(54, 162, 235, 0.5)'
            }
        ]
    };

    // Configurasi Chart
    const config_keluar = {
        type: 'bar',
        data: data_keluar,
        options: {
            plugins: {
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            var label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            label += context.parsed.y;
                            return label;
                        },
                        afterLabel: function(context) {
                            var sum = 0;
                            context.chart.data.datasets.forEach(function(dataset) {
                                sum += dataset.data[context.dataIndex];
                            });
                            if (context.datasetIndex === context.chart.data.datasets.length - 1) {
                                return 'Total: ' + sum;
                            }
                        }

                    }
                }
            },
            responsive: true,
            maintainAspectRatio: false, // Menonaktifkan aspek rasio default
            scales: {
                x: {
                    stacked: true,
                },
                y: {
                    stacked: true
                }
            }
        }
    };

    // Inisialisasi Chart
    var keluarChart = new Chart(
        document.getElementById('keluarChart'),
        config_keluar
    );
</script>