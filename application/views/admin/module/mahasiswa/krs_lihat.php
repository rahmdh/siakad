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
                                $semester_ke = $this->M_Mahasiswa->getSemester($row['nim'], $row['semester']);
                            ?>
                                <div id="accordion">
                                    <div class="card mb-2">
                                        <div class="card-header" id="heading<?= $row['semester']; ?>">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link" data-toggle="collapse" data-target="#collapse<?= $row['semester']; ?>" aria-expanded="true" aria-controls="collapse<?= $row['semester']; ?>">
                                                    Kartu Rencana Studi (<?= $row['keterangan']; ?>)
                                                </button>

                                                <a href="<?= base_url('mhs_krs/cetak/' . $row['nim'] . '/' . $row['semester']); ?>" class="btn btn-sm btn-dark float-right" target="_blank">Cetak KRS</a>
                                            </h5>
                                        </div>

                                        <div id="collapse<?= $row['semester']; ?>" class="collapse" aria-labelledby="heading<?= $row['semester']; ?>" data-parent="#accordion">
                                            <div class="card-body">

                                                <table class="table table-bordered datadiri">
                                                    <tbody>
                                                        <tr class="bg-light p-1 text-center">
                                                            <td colspan="4" style="height: 60px;"><b>KRS Periode </b></td>
                                                        </tr>

                                                        <tr>
                                                            <th style="width:20%;"><b>Nama Mahasiswa</b></th>
                                                            <td style="width:30%;"><?= $data['nama'] . ' - ' . $data['nim']; ?></td>
                                                            <td><b>Periode</b></td>
                                                            <td><?= $this->session->userdata('periode'); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th><b>Program Studi</b></th>
                                                            <td><?= $data['nama_prodi']; ?></td>
                                                            <th><b>Semester</b></th>
                                                            <td><?= $semester_ke; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <hr>

                                                <div class="table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th>No</th>
                                                                <th>Kelas</th>
                                                                <th>Dosen Pengampu</th>
                                                                <th>SKS</th>
                                                                <th style="width: 25%;">Jadwal</th>
                                                                <?php if ($user['role'] == 'superadmin') : ?>
                                                                    <th>Aksi</th>
                                                                <?php endif; ?>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $khs = $this->M_Khs->get($row['nim'], $row['semester']);
                                                            $no = 1;
                                                            foreach ($khs as $row1) : ?>
                                                                <tr>
                                                                    <td><?= $no; ?></td>
                                                                    <td><?= $row1['kode_mk'] . ' - ' . $row1['nama_mk'] . ' (Kelas ' . $row1['nama_kelas'] . ')'; ?></td>
                                                                    <td><?= $row1['nama_dosen'] . ' (' . $row1['nidn'] . ')'; ?></td>
                                                                    <td><?= $row1['total_sks']; ?></td>
                                                                    <?php
                                                                    if (!empty($row1['nama_ruang']) or !empty($row1['hari']) or !empty($row1['start']) or !empty($row1['end'])) : ?>
                                                                        <td><?= $row1['nama_ruang'] . '<br>' . hari($row1['hari']) . ', ' . substr($row1['start'], 0, -3) . ' - ' . substr($row1['end'], 0, -3); ?></td>
                                                                    <?php else : ?>
                                                                        <td>-</td>
                                                                    <?php endif; ?>
                                                                    <?php if ($user['role'] == 'superadmin') : ?>
                                                                        <td class="text-right">
                                                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                                                <button onClick='hapus<?= $row1['krs_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                                                    <i class="far fa-trash-alt"></i>
                                                                                </button>
                                                                            </div>

                                                                            <?php
                                                                            if ($user['role'] == 'mahasiswa') : ?>
                                                                                <script>
                                                                                    function hapus<?= $row1['krs_id']; ?>() {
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
                                                                                                        window.location = '<?= base_url() ?>mhs_krs/hapus/<?= $row1['krs_id']; ?>'
                                                                                                    }
                                                                                                })
                                                                                            }
                                                                                        })
                                                                                    }
                                                                                </script>
                                                                            <?php elseif ($user['role'] == 'superadmin' || $user['role'] == 'akademik') : ?>
                                                                                <script>
                                                                                    function hapus<?= $row1['krs_id']; ?>() {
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
                                                                                                        window.location = '<?= base_url("mahasiswa/hapus_krs?mahasiswa_id=$mahasiswa_id&nim=$nim&krs_id=$row1[krs_id]&kode_prodi=$getprodi&mulai_semester=$getsemester&dosen=$row1[nama_dosen]") ?>'
                                                                                                    }
                                                                                                })
                                                                                            }
                                                                                        })
                                                                                    }
                                                                                </script>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                    <?php endif; ?>
                                                                </tr>
                                                            <?php
                                                                $no++;
                                                            endforeach; ?>

                                                            <?php
                                                            $m_ips = $this->M_Data->ips($data['nim'], $row['semester']);
                                                            if (empty($m_ips)) :
                                                                $sks_semester = 0;
                                                            else :
                                                                $sks_semester = $m_ips['total_sks'];
                                                            endif;
                                                            ?>

                                                            <tr class="bg-light p-1 text-center">
                                                                <td colspan="6"><b>Total SKS yang diajukan adalah <?= $sks_semester; ?> SKS</b></td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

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