<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php if ($this->session->userdata('role') != 'prodi') : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Pilih Program Studi Terlebih Dahulu</h4>
                        <a href="<?= base_url('jadwal/import') ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Import Data
                        </a>
                    </div>
                </div>
                <form action="<?= base_url($action); ?>" method="get">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="kode_prodi">Program Studi *</label>
                            <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                <option value="">Pilih prodi dibawah ini</option>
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
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <?php
        if (isset($kode_prodi)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">
                            Jadwal Perkuliahan Program Studi <?= $data_prodi['nama_prodi']; ?>
                        </h4>
                        <?php if ($this->session->userdata('role') != 'prodi') : ?>
                            <a href="<?= base_url($action_form); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                                <i class="fa fa-plus"></i>
                                Tambahkan Data
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                        <th class="text-center" style="width: 5%;">Aksi</th>
                                    <?php endif; ?>
                                    <th>Matakuliah</th>
                                    <th>Dosen Pengampu</th>
                                    <th>Kelas</th>
                                    <th>Ruangan</th>
                                    <th>Waktu</th>
                                    <th>Kapasitas Kelas</th>
                                    <th>MBKM</th>
                                    <th>E-Learning</th>
                                    <th>RPS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $semester = 0;
                                foreach ($data as $row) : ?>
                                    <?php if ($row['semester'] != $semester) :
                                        $semester = $row['semester'];  ?>
                                        <tr class="bg-warning p-1">
                                            <td colspan="10">Semester <?= $row['semester']; ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                            <td class="text-right">
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                    <a href="<?= base_url('dosen_jadwal/cetak_mhs?jadwal_id=' . $row['jadwal_id'] . '&mk_id=' . $row['mk_id'] . '&nama_kelas=' . $row['nama_kelas'] . '&kode_prodi=' . $row['kode_prodi'] . '&semester=' . $row['periode'] . '&nidn=' . $row['nidn']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Cetak Absensi Mahasiswa" target="_blank">
                                                        <i class="fas fa-print"></i>
                                                    </a>

                                                    <a href="<?= base_url('dosen_jadwal/cetak_dosen?jadwal_id=' . $row['jadwal_id'] . '&mk_id=' . $row['mk_id'] . '&nama_kelas=' . $row['nama_kelas'] . '&kode_prodi=' . $row['kode_prodi'] . '&semester=' . $row['periode'] . '&nidn=' . $row['nidn']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Cetak Absensi Dosen" target="_blank">
                                                        <i class="fas fa-print"></i>
                                                    </a>

                                                    <a href="<?= base_url('jadwal/edit/' . $row['jadwal_id']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    <button onClick='hapus<?= $row['jadwal_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                </div>

                                                <script>
                                                    function hapus<?= $row['jadwal_id']; ?>() {
                                                        Swal.fire({
                                                            title: 'Apakah anda yakin?',
                                                            text: "Akun yang dihapus tidak akan bisa dikembalikan lagi!",
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#3085d6',
                                                            cancelButtonColor: '#d33',
                                                            confirmButtonText: 'Yes, delete it!'
                                                        }).then((result) => {
                                                            if (result.value == true) {
                                                                Swal.fire({
                                                                    title: 'Apakah anda yakin?',
                                                                    text: "Data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Ya, saya yakin!'
                                                                }).then((result) => {
                                                                    if (result.value == true) {
                                                                        window.location = '<?= base_url() ?>jadwal/hapus/<?= $row['jadwal_id']; ?>'
                                                                    }
                                                                })
                                                            }
                                                        })
                                                    }
                                                </script>
                                            </td>
                                        <?php endif; ?>
                                        <td><?= $row['nama_mk'] . ' - ' . $row['kode_mk'] . ' - ' . $row['total_sks'] . ' SKS'; ?></td>
                                        <td><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                                        <td><?= $row['nama_kelas']; ?></td>
                                        <td><?= $row['nama_ruang']; ?></td>
                                        <td><?= hari($row['hari']) . ', ' . $row['start'] . ' s/d ' . $row['end']; ?></td>
                                        <td><?= $row['kapasitas'] . ' (' . $row['jadwal_terisi'] . ')'; ?></td>
                                        <td><?= status_mbkm($row['mbkm']) ?></td>
                                        <td>
                                            <?php if ($row['link'] !== null) : ?>
                                                <a href="<?= $row['link']; ?>" class="btn btn-primary btn-link pl-0" target="_blank">
                                                    Link</a>
                                                <br>
                                                <small>Token: <?= $row['token']; ?></small>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['rps'] !== null) : ?>
                                                <a href="<?= base_url('assets/rps/' . $row['rps']) ?>" class="btn btn-primary btn-sm btn-round ml-auto" target="_blank"><i class="fa fa-download"></i>
                                                    Unduh Data</a>
                                            <?php else : ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                    </tr>
                                <?php
                                endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php
        endif; ?>
    </div>
</div>