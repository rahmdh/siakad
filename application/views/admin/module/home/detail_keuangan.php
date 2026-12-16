<div class="container">
    <div class="page-inner">

        <div class="card">
            <div class="card-header">Grafik Riwayat Pemasukan per Periode</div>
            <div class="card-body">

                <div class="chart-container mb-3">
                    <canvas class="chartx" id="Chart123"></canvas>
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
    $total_uang = array();
    foreach ($periode as $row) :
        $total = $this->M_Tagihan->get_total($row['semester']);
        $uang = $total['total_uang'] != '' ? $total['total_uang'] : 0;
        array_push($total_uang, $uang);
    // echo $uang . ',<br>';
    endforeach;
    ?>
    const data = {
        labels: [
            <?php foreach ($periode as $row) :
                echo $row['semester'] . ',';
            endforeach; ?>
        ],
        datasets: [{
            label: 'Total Uang Masuk',
            data: [<?php foreach ($total_uang as $row) :
                        echo $row . ',';
                    endforeach; ?>]
        }]
    };

    // Fungsi untuk memformat angka menjadi mata uang
    function formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        }).format(value);
    }

    // Configurasi Chart
    const config = {
        type: 'bar',
        data: data,
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return formatCurrency(value);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += formatCurrency(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            }
        },
    };

    // Inisialisasi Chart
    var Chart123 = new Chart(
        document.getElementById('Chart123'),
        config
    );
</script>