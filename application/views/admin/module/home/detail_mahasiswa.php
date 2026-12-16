<div class="container">
    <div class="page-inner">
        <?php if ($prodi == 'all') :
            echo "<h4>Data keseluruhan program studi</h4>";
        else : ?>
            <h4>Data program studi <?= $program_studi['nama_prodi']; ?></h4>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">Grafik Jumlah Mahasiswa per Periode</div>
            <div class="card-body">

                <div class="chart-container mb-3">
                    <canvas id="chartMhs"></canvas>
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">Grafik Jumlah Mahasiswa per Angkatan</div>
            <div class="card-body">

                <div class="chart-container mb-3">
                    <canvas id="chartJK"></canvas>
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
    <?php
    $aktif = array();
    $nonaktif = array();
    $cuti = array();
    $mbkm = array();
    foreach ($periode as $row) :
        if ($prodi == 'all') {
            $data['total_mhs_aktif'] = $this->M_Akm->get_aktif($row['semester'])->num_rows();
            $data['total_mhs_cuti'] = $this->M_Akm->get_cuti($row['semester'])->num_rows();
            $data['total_mhs_mbkm'] = $this->M_Akm->get_mbkm($row['semester'])->num_rows();
            $data['total_semua_mhs'] = $this->M_Akm->get_all($row['semester'])->num_rows();
        } else {
            $data['total_mhs_aktif'] = $this->M_Akm->get_aktif($row['semester'], $prodi)->num_rows();
            $data['total_mhs_cuti'] = $this->M_Akm->get_cuti($row['semester'], $prodi)->num_rows();
            $data['total_mhs_mbkm'] = $this->M_Akm->get_mbkm($row['semester'], $prodi)->num_rows();
            $data['total_semua_mhs'] = $this->M_Akm->get_all($row['semester'], null, $prodi)->num_rows();
        }
        $data['total_mhs_nonaktif'] = $data['total_semua_mhs'] - $data['total_mhs_aktif'] - $data['total_mhs_cuti'] - $data['total_mhs_mbkm'];
        array_push($aktif,  $data['total_mhs_aktif']);
        array_push($nonaktif,  $data['total_mhs_nonaktif']);
        array_push($cuti,  $data['total_mhs_cuti']);
        array_push($mbkm,  $data['total_mhs_mbkm']);
    endforeach;
    ?>
    const data1 = {
        labels: [
            <?php foreach ($periode as $row) :
                echo $row['semester'] . ',';
            endforeach; ?>
        ],
        datasets: [{
                label: 'Aktif',
                data: [<?php foreach ($aktif as $row) :
                            echo $row . ',';
                        endforeach; ?>]
            },
            {
                label: 'Nonaktif',
                data: [<?php foreach ($nonaktif as $row) :
                            echo $row . ',';
                        endforeach; ?>]
            },
            {
                label: 'Cuti',
                data: [<?php foreach ($cuti as $row) :
                            echo $row . ',';
                        endforeach; ?>]
            },
            {
                label: 'Kampus Merdeka',
                data: [<?php foreach ($mbkm as $row) :
                            echo $row . ',';
                        endforeach; ?>]
            }
        ]
    };

    // Configurasi Chart
    const config1 = {
        type: 'bar',
        data: data1,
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
    var chartMhs = new Chart(
        document.getElementById('chartMhs'),
        config1
    );
</script>

<script>
    <?php
    $mulai_semester = array();
    $pria = array();
    $wanita = array();
    $tahun = '';
    foreach ($total_mhs_per_periode_perjk as $row) :
        if ($tahun != $row['mulai_semester']) :
            array_push($mulai_semester, $row['mulai_semester']);
        endif;
        if ($row['jenis_kelamin'] == 'L') :
            array_push($pria, $row['total']);
        endif;
        if ($row['jenis_kelamin'] == 'P') :
            array_push($wanita, $row['total']);
        endif;
        $tahun = $row['mulai_semester'];
    endforeach;
    ?>

    const data = {
        labels: [
            <?php foreach ($mulai_semester as $row) :
                echo $row . ',';
            endforeach; ?>
        ],
        datasets: [{
                label: 'Laki - laki',
                data: [<?php foreach ($pria as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                backgroundColor: 'rgba(255, 99, 132, 0.5)'
            },
            {
                label: 'Perempuan',
                data: [<?php foreach ($wanita as $row) :
                            echo $row . ',';
                        endforeach; ?>],
                backgroundColor: 'rgba(54, 162, 235, 0.5)'
            }
        ]
    };

    // Configurasi Chart
    const config = {
        type: 'bar',
        data: data,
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
    var chartJK = new Chart(
        document.getElementById('chartJK'),
        config
    );
</script>