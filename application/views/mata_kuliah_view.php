<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pilih Mata Kuliah</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
</head>

<body>
    <div class="container">
        <h2 class="mt-5">Pilih Mata Kuliah</h2>
        <div class="form-group">
            <label for="mataKuliahSelect">Mata Kuliah:</label>
            <select id="mataKuliahSelect" class="form-control select2">
                <option value="">Pilih Mata Kuliah</option>
                <?php foreach ($mata_kuliah as $mk) : ?>
                    <option value="<?= $mk['mk_id'] ?>" data-kode="<?= $mk['kode_mk'] ?>" data-nama="<?= $mk['nama_mk'] ?>" data-sks="<?= $mk['total_sks'] ?>">
                        <?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <h3>Mata Kuliah yang Dipilih:</h3>
        <ul id="selectedMataKuliah" class="list-group">
            <!-- Mata kuliah yang dipilih akan ditampilkan di sini -->
        </ul>
        <h4 class="mt-4">Total SKS: <span id="totalSKS">0</span></h4>
        <button id="saveButton" class="btn btn-primary mt-3">Simpan</button>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();

            $('#mataKuliahSelect').on('change', function() {
                var selectedOption = $(this).find('option:selected');
                var id = selectedOption.val();
                var kode = selectedOption.data('kode');
                var nama = selectedOption.data('nama');
                var sks = selectedOption.data('sks');

                if (id) {
                    var listItem = `<li class="list-group-item d-flex justify-content-between align-items-center" data-id="${id}" data-sks="${sks}">
                ${kode} - ${nama}
                <button class="btn btn-danger btn-sm remove-mk">Hapus</button>
            </li>`;
                    $('#selectedMataKuliah').append(listItem);
                    updateTotalSKS();
                }
            });

            $('#selectedMataKuliah').on('click', '.remove-mk', function() {
                $(this).parent().remove();
                updateTotalSKS();
            });

            function updateTotalSKS() {
                var totalSKS = 0;
                $('#selectedMataKuliah li').each(function() {
                    totalSKS += parseInt($(this).data('sks'));
                });
                $('#totalSKS').text(totalSKS);
            }

            $('#saveButton').on('click', function() {
                var selectedMataKuliah = [];
                $('#selectedMataKuliah li').each(function() {
                    selectedMataKuliah.push($(this).data('id'));
                });

                $.ajax({
                    url: '<?= site_url('mk/save') ?>',
                    method: 'POST',
                    data: {
                        mata_kuliah: selectedMataKuliah
                    },
                    success: function(response) {
                        alert('Data berhasil disimpan!');
                        $('#selectedMataKuliah').empty();
                        $('#totalSKS').text('0');
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat menyimpan data.');
                    }
                });
            });
        });
    </script>
</body>

</html>