<div class="row mb-3">
    <div class="col-md-6">
        <div class="mb-3 text-center">
            <h3>Mahasiswa dalam Angka Periode Saat Ini</h3>
        </div>

        <div class="card card-stats card-primary card-round mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-5">
                        <div class="icon-big text-center">
                            <i class="flaticon-users"></i>
                        </div>
                    </div>
                    <div class="col-7 col-stats">
                        <div class="numbers">
                            <p class="card-category">Total Mahasiswa</p>
                            <h4 class="card-title"><?= $total_semua_mhs; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="<?= base_url('app/detail_mahasiswa?prodi=' . $prodi); ?>" class="btn btn-block btn-danger btn-round ml-auto">
                    <i class="fa fa-eye"></i> Lihat Detail
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card card-stats card-secondary card-round mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5">
                                <div class="icon-big text-center">
                                    <i class="flaticon-users"></i>
                                </div>
                            </div>
                            <div class="col-7 col-stats">
                                <div class="numbers">
                                    <p class="card-category">Laki-Laki</p>
                                    <h4 class="card-title"><?= $laki; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-stats card-warning card-round mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-5">
                                <div class="icon-big text-center">
                                    <i class="flaticon-users"></i>
                                </div>
                            </div>
                            <div class="col-7 col-stats">
                                <div class="numbers">
                                    <p class="card-category">Perempuan</p>
                                    <h4 class="card-title"><?= $perempuan; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <a class="card card-stats card-danger card-round mb-3" href="<?= base_url('app/detail_keluar?prodi=' . $prodi); ?>">
            <div class="card-body">
                <div class="row">
                    <div class="col-5">
                        <div class="icon-big text-center">
                            <i class="flaticon-users"></i>
                        </div>
                    </div>
                    <div class="col-7 col-stats">
                        <div class="numbers">
                            <p class="card-category">Total Mahasiswa Keluar</p>
                            <h4 class="card-title"><?= $keluar; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <div class="chart-container mb-3">
            <canvas class="chartx" id="mahasiswaChart"></canvas>
        </div>
    </div>

</div>


<script>
    $(document).ready(function() {
        const ctx = document.getElementById('mahasiswaChart').getContext('2d');

        // Data awal untuk Pie Chart
        let initialData = {
            labels: ['Aktif', 'Nonaktif', 'Cuti', 'Kampus Merdeka'],
            datasets: [{
                label: 'Jumlah Mahasiswa: ',
                data: [<?= $total_mhs_aktif . ',' . $total_mhs_nonaktif . ',' . $total_mhs_cuti . ',' . $total_mhs_mbkm; ?>],
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#FF6384'],
                borderWidth: 1
            }]
        };

        let config = {
            type: 'pie',
            data: initialData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Detail jumlah mahasiswa saat ini'
                    }
                }
            },
        };

        let mahasiswaChart = new Chart(ctx, config);

        $('#prodiSelect').change(function() {
            const prodi = $(this).val();
            if (prodi) {
                updateChartData(prodi);
            }
        });

        function updateChartData(prodi) {
            $.ajax({
                url: '<?= base_url('app/getDataByProdi'); ?>', // Ganti dengan URL yang sesuai
                type: 'POST',
                data: {
                    prodi: prodi
                },
                success: function(response) {
                    const newData = JSON.parse(response);

                    // Perbarui data chart
                    mahasiswaChart.data.datasets[0].data = newData;
                    mahasiswaChart.update();
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }
    });
</script>