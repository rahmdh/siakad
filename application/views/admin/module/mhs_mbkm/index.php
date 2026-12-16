<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<style>
    .datadiri td,
    .datadiri th {
        height: 40px;
    }
</style>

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

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?> <br>
                        <small>
                            <b>
                                Tata Cara Melakukan Pengajuan Kurikulum Merdeka: <br>
                                1. Klik button "Input MBKM" yang terletak di pojok kanan atas <br>
                                2. Pilih salah satu kegiatan MBKM yang ditawarkan <br>
                                3. Klik button "Ajukan MBKM ke Dosen Pembimbing Kegiatan" yang teletak di bagian bawah <br>
                                4. Kabarkan ke Dosen Pembimbing Kegiatan MBKM bahwa MBKM sudah diajukan
                            </b>
                        </small>

                    </h4>
                    <a class="btn btn-primary btn-round ml-auto" href="<?= base_url($action); ?>">
                        <i class="fa fa-plus"></i>
                        Input MBKM
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered datadiri">
                    <tbody>
                        <tr class="bg-light p-1 text-center">
                            <td colspan="4" style="height: 60px;"><b>Status MBKM<br>
                                    <?php if (!empty($aktivitas['status_apt'])) :
                                        if ($aktivitas['status_apt'] == 'ajukan') :
                                            echo "<span class='badge badge-primary'>$aktivitas[status_apt]</span>";
                                        elseif ($aktivitas['status_apt'] == 'tolak') :
                                            echo "<span class='badge badge-danger'>$aktivitas[status_apt]</span><br>";
                                            echo "<small class='fw-200'>Oleh $aktivitas[nama_akun]</small>";
                                        elseif ($aktivitas['status_apt'] == 'setuju') :
                                            echo "<span class='badge badge-success'>$aktivitas[status_apt]</span><br>";
                                            echo "<small class='fw-200'>Oleh $aktivitas[nama_akun]</small>";
                                        endif;
                                    endif;
                                    ?>
                                </b>
                            </td>
                        </tr>
                        <tr>
                            <th style="width:20%;"><b>Nama Mahasiswa</b></th>
                            <td style="width:30%;"><?= $mahasiswa['nama'] . ' - ' . $mahasiswa['nim']; ?></td>
                            <td><b>Periode</b></td>
                            <td><?= $this->session->userdata('periode'); ?></td>
                        </tr>
                        <tr>
                            <th><b>Program Studi</b></th>
                            <td><?= $mahasiswa['nama_prodi']; ?></td>
                            <th><b>IPS Lalu</b></th>
                            <td><?= $ipslalu; ?></td>
                        </tr>
                        <tr>
                            <th><b>Semester</b></th>
                            <td><?= $semester; ?></td>
                            <td><b>Batas SKS</b></td>
                            <td><?= $batas; ?></td>
                        </tr>
                    </tbody>
                </table>
                <hr>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jenis Program</th>
                                <th>Program Studi</th>
                                <th>Program</th>
                                <th>Mitra</th>
                                <th>Kuota</th>
                                <th>Jadwal</th>
                                <th>Dosen Pembimbing Lapangan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($aktivitas as $row) :
                                if (isset($row['nama_dpl2'])) :
                                    $x = ' dan ' . $row['nama_dpl2'];
                                endif;

                                if ($row['status_apt'] == '') :
                                    $status =  "-";
                                elseif ($row['status_apt'] == 'ajukan') :
                                    $status =  "<span class='badge badge-primary'>$row[status_apt]</span>";
                                elseif ($row['status_apt'] == 'tolak') :
                                    $status =  "<span class='badge badge-danger'>ditolak</span><hr>";
                                    $status .=  "<small class='fw-200'>Oleh $row[nama_akun]</small>";
                                elseif ($row['status_apt'] == 'setuju') :
                                    $status =  "<span class='badge badge-success'>disetujui</span><hr>";
                                    $status .=  "<small class='fw-200'>Oleh $row[nama_akun]</small>";
                                endif;
                            ?>
                                <tr>
                                    <td><?= $row['jenis_aktivitas']; ?></td>
                                    <td><?= $row['nama_prodi']; ?></td>
                                    <td><?= $row['judul'] . ' | ' . $row['total_sks']; ?> SKS</td>
                                    <td><?= $row['nama_mitra'] . ' (' . $row['alamat_mitra'] . ')'; ?></td>
                                    <td><?= $row['total_mahasiswa'] . '/' . $row['kapasitas'] ?></td>
                                    <td><?= date_indo($row['start']) . ' S/D ' . date_indo($row['end']); ?></td>
                                    <td><?= $row['nama_dpl1']; ?>
                                        <?= isset($x) ? $x : ''; ?>
                                    </td>
                                    <td><?= $status; ?></td>
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic example">
                                            <a onClick="JavaScript:newWindow('<?= base_url('mhs_mbkm/detail?id=' . $row['aktivitas_id']); ?>')" class="btn btn-sm btn-secondary text-light" data-toggle="tooltip" data-placement="top" title="Lihat Data">
                                                <i class="far fa-eye"></i>
                                            </a>
                                            <?php if (($row['status_apt'] != 'ajukan' and  $row['status_apt'] != 'setuju')) : ?>
                                                <a onClick="ajukan<?= $row['aktivitas_id']; ?>()" class="btn btn-sm btn-secondary text-light" data-toggle="tooltip" data-placement="top" title="Ajukan">
                                                    <i class="fas fa-arrow-up"></i>
                                                </a>
                                                <script>
                                                    function ajukan<?= $row['aktivitas_id']; ?>() {
                                                        Swal.fire({
                                                            title: 'Apakah anda yakin?',
                                                            text: "Pengajuan anda akan langsung dikirim ke dosen pembimbing lapangan kegiatan ini!",
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#3085d6',
                                                            cancelButtonColor: '#d33',
                                                            confirmButtonText: 'Ya, ajukan!'
                                                        }).then((result) => {
                                                            if (result.value == true) {
                                                                Swal.fire({
                                                                    title: 'Apakah anda yakin?',
                                                                    text: "Setelah pengajuan, anda tidak bisa mengambil kegiatan MBKM lagi sampai dengan pengecekan dari dosen pembimbing lapangan anda selesai!",
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Ya, saya yakin!'
                                                                }).then((result) => {
                                                                    if (result.value == true) {
                                                                        window.location = '<?= base_url('mhs_mbkm/ajukan?id=' . $row['aktivitas_id']); ?>'
                                                                    }
                                                                })
                                                            }
                                                        })
                                                    }
                                                </script>
                                            <?php endif; ?>

                                            <?php if (!empty($row) and ($row['status_apt'] != 'ajukan' and  $row['status_apt'] != 'setuju')) : ?>
                                                <button onClick='hapus<?= $row['aktivitas_id']; ?>()' class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>

                                                <script>
                                                    function hapus<?= $row['aktivitas_id']; ?>() {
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
                                                                        window.location = '<?= base_url() ?>mhs_mbkm/hapus?id=<?= $row['aktivitas_id']; ?>'
                                                                    }
                                                                })
                                                            }
                                                        })
                                                    }
                                                </script>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h6>*Segera pilih kegiaitan MBKM yang ditawarkan, lalu lakukan pengajuan sebelum kuota MBKM terpenuhi</h6>

            </div>
        </div>
    </div>
</div>