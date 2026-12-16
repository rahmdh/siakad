<style>
    .sticky-card {
        position: -webkit-sticky;
        /* Untuk browser Safari */
        position: sticky;
        top: 0;
        /* Menempel pada bagian atas layar */
        z-index: 1000;
        /* Atur z-index sesuai kebutuhan */
    }
</style>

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

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>

        <div class="card card-with-nav">
            <?php $this->load->view('admin/module/mbkm/card-header'); ?>
            <div class="card-body">
                <div class="tab-content mt-2 mb-3" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div class="row justify-content-end mt-3">
                            <?php if ($data['jenis'] != '21') : ?>
                                <div class="col-md-12">

                                    <div class="form-group form-group-default">
                                        <label for="mataKuliahSelect">Matakuliah penyetaraan</label>
                                        <select id="mataKuliahSelect" class="form-control select2">
                                            <option value="">Pilih Mata Kuliah</option>
                                            <?php foreach ($mata_kuliah as $mk) : ?>
                                                <option value="<?= $mk['mk_id'] ?>" data-kode="<?= $mk['kode_mk'] ?>" data-nama="<?= $mk['nama_mk'] ?>" data-sks="<?= $mk['total_sks'] ?>">
                                                    <?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?> | <?= $mk['total_sks'] ?> SKS
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <hr>
                                    <h6>Mata Kuliah yang Dipilih:</h6>
                                    <ul id="selectedMataKuliah" class="list-group">
                                        <?php foreach ($selected_mata_kuliah as $smk) : ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?= $smk['mk_id'] ?>" data-sks="<?= $smk['total_sks'] ?>">
                                                <?= $smk['kode_mk'] ?> - <?= $smk['nama_mk'] ?>| <?= $smk['total_sks'] ?> SKS
                                                <button class="btn btn-danger btn-sm remove-mk">Hapus</button>
                                            </li>
                                        <?php endforeach; ?>
                                        <!-- Mata kuliah yang dipilih akan ditampilkan di sini -->
                                    </ul>
                                    <h6 class="mt-4">Total SKS: <span id="totalSKS">0</span></h6>
                                    <a class="btn btn-danger mt-3" href="<?= base_url($kembali); ?>">&laquo; Kembali</a>
                                    <button id="saveButton" class="btn btn-primary mt-3">Simpan</button>

                                </div>
                            <?php else : ?>
                                <div class="col-md-12">

                                    <form action="<?= base_url($action); ?>" method="post">
                                        <div class="row">

                                            <div class="col-md-2">
                                                <div class="form-group form-group-default">
                                                    <label for="mataKuliahSelect">Kode MK Asal</label>
                                                    <input type="text" class="form-control" name="asal_kode_mk" value="<?= isset($data['asal_kode_mk']) ? $data['asal_kode_mk'] : set_value('asal_kode_mk'); ?>" required>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group form-group-default">
                                                    <label for="mataKuliahSelect">Nama Matakuliah Asal</label>
                                                    <input type="text" class="form-control" name="asal_nama_mk" value="<?= isset($data['asal_nama_mk']) ? $data['asal_nama_mk'] : set_value('asal_nama_mk'); ?>" required>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group form-group-default">
                                                    <label for="mataKuliahSelect">SKS</label>
                                                    <input type="number" class="form-control" name="asal_sks" value="<?= isset($data['asal_sks']) ? $data['asal_sks'] : set_value('asal_sks'); ?>" required>
                                                </div>
                                            </div>



                                            <div class="col-md-4">
                                                <div class="form-group form-group-default">
                                                    <label for="mataKuliahSelect">Matakuliah Konversi</label>
                                                    <select id="mataKuliahSelect" class="form-control basic" name="mk_id">
                                                        <option value="">Pilih Mata Kuliah</option>
                                                        <?php foreach ($mata_kuliah as $mk) : ?>
                                                            <option value="<?= $mk['mk_id'] ?>" data-kode="<?= $mk['kode_mk'] ?>" data-nama="<?= $mk['nama_mk'] ?>" data-sks="<?= $mk['total_sks'] ?>">
                                                                <?= $mk['kode_mk'] ?> - <?= $mk['nama_mk'] ?> | <?= $mk['total_sks'] ?> SKS
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-12 text-right">
                                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                            </div>

                                        </div>
                                    </form>

                                </div>

                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <div class="card-title text-center">Daftar Matakuliah Konversi</div>
                                        </div>
                                        <div class="card-body">
                                            <table class="table mt-3">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">Kode MK Asal</th>
                                                        <th scope="col">Nama MK Asal</th>
                                                        <th scope="col">SKS Asal</th>
                                                        <th scope="col">Matakuliah Konversi</th>
                                                        <th scope="col">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    foreach ($selected_mata_kuliah as $row) { ?>
                                                        <tr>
                                                            <td><?= $no; ?></td>
                                                            <td><?= $row['asal_kode_mk'] ?></td>
                                                            <td><?= $row['asal_nama_mk'] ?></td>
                                                            <td><?= $row['asal_sks'] ?></td>
                                                            <td>
                                                                <?= $row['kode_mk'] ?> - <?= $row['nama_mk'] ?> | <?= $row['total_sks'] ?> SKS</td>
                                                            <td>
                                                                <a href="<?= base_url($action_hapus . '' . $row['hapus_id']) ?>" class="btn btn-sm btn-danger">Hapus</a>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $no++;
                                                    } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>
</div>

<?php if ($data['jenis'] != '21') : ?>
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
                    ${kode} - ${nama} | ${sks} SKS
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

            // Hitung SKS saat halaman dimuat
            updateTotalSKS();

            $('#saveButton').on('click', function() {
                Swal.fire({
                    title: 'Konfirmasi',
                    text: "Apakah Anda yakin ingin menyimpan data ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        var selectedMataKuliah = [];
                        $('#selectedMataKuliah li').each(function() {
                            selectedMataKuliah.push($(this).data('id'));
                        });

                        $.ajax({
                            url: '<?= site_url($action) ?>',
                            method: 'POST',
                            data: {
                                mata_kuliah: selectedMataKuliah
                            },
                            success: function(response) {
                                Swal.fire('Berhasil', 'Data berhasil disimpan!', 'success');

                                // Update list with the new data
                                $('#selectedMataKuliah').empty();
                                var mataKuliah = JSON.parse(response);
                                mataKuliah.forEach(function(mk) {
                                    var listItem = `<li class="list-group-item d-flex justify-content-between align-items-center" data-id="${mk.mk_id}" data-sks="${mk.total_sks}">
                                        ${mk.kode_mk} - ${mk.nama_mk} | ${mk.total_sks} SKS
                                        <button class="btn btn-danger btn-sm remove-mk">Hapus</button>
                                    </li>`;
                                    $('#selectedMataKuliah').append(listItem);
                                });

                                updateTotalSKS();
                            },
                            error: function() {
                                Swal.fire('Gagal', 'Terjadi kesalahan saat menyimpan data.', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
<?php endif; ?>