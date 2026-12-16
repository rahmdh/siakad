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
                                Tata Cara Melakukan Penginputan KRS: <br>
                                1. Klik button "Input KRS" yang terletak di pojok kanan atas <br>
                                2. Pilih jadwal kelas yang diinginkan <br>
                                3. Klik button "Ajukan KRS ke Dosen PA" yang teletak di bagian bawah <br>
                                4. Kabarkan ke Dosen PA bahwa KRS sudah diajukan
                            </b>
                        </small>

                    </h4>
                    <a class="btn btn-dark btn-round ml-auto" href="<?= base_url('mhs_krs/view'); ?>">
                        <i class="fa fa-eye"></i>
                        List Data KRS Keseluruhan
                    </a>
                    <?php if (empty($cek_status) or $cek_status['status'] == 1 or $cek_status['status'] == 3 or $cek_status['status'] == 5) : ?>
                        <a class="btn btn-primary btn-round ml-2" href="<?= base_url($action); ?>">
                            <i class="fa fa-plus"></i>
                            Input KRS
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered datadiri">
                    <tbody>
                        <tr class="bg-light p-1 text-center">
                            <td colspan="4" style="height: 60px;"><b>Status KRS<br><?= $status; ?></b></td>
                        </tr>
                        <?php if (isset($cek_status['status']) and ($cek_status['status'] == 3 or $cek_status['status'] == 5)) : ?>
                            <hr>
                            <tr class="bg-light text-center">
                                <td colspan="4" style="height: unset;padding:10px 50px !important;" class="p-3 bg-light">
                                    <b>Pesan dari dosen PA</b>
                                    <blockquote class="blockquote m-0 border p-2 bg-primary-gradient text-light">
                                        <p class="mb-0"><?= $krs_tolak['alasan']; ?></p>
                                        <footer class="blockquote-footer text-light"><?= date_indo($krs_tolak['date_created']); ?></footer>
                                    </blockquote>
                                </td>
                            </tr>
                        <?php endif; ?>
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
                                <th>No</th>
                                <th>Kelas</th>
                                <th>Dosen Pengampu</th>
                                <th>SKS</th>
                                <th>Kuota</th>
                                <th>Terisi</th>
                                <th style="width: 25%;">Jadwal</th>
                                <?php if (empty($cek_status['status']) or $cek_status['status'] == 1 or $cek_status['status'] == 3 or $cek_status['status'] == 5) : ?>
                                    <th class="text-right" style="width: 5%;">Action</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $a = '';
                            $b = '';
                            foreach ($krs as $row) :
                                if ($row['kapasitas'] < ($row['terisi'])) :
                                    $a = "bg-danger text-light";
                                endif;
                                if ($row['kode_prodi'] != $mahasiswa['kode_prodi']) :
                                    $b = "bg-primary text-light";
                                endif; ?>


                                <tr class="<?= $a . ' ' . $b; ?>">
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                                    <td><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                                    <td><?= $row['total_sks']; ?></td>
                                    <td><?= $row['kapasitas']; ?></td>
                                    <td><?= $row['terisi']; ?></td>
                                    <td><?= $row['nama_ruang'] . '<br>' . hari($row['hari']) . ', ' . substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3); ?></td>
                                    <?php if (empty($cek_status['status']) or $cek_status['status'] == 1 or $cek_status['status'] == 3 or $cek_status['status'] == 5) : ?>
                                        <td class="text-right">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button onClick='hapus<?= $row['krs_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <script>
                                                function hapus<?= $row['krs_id']; ?>() {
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
                                                                    window.location = '<?= base_url() ?>mhs_krs/hapus?krs_id=<?= $row['krs_id']; ?>'
                                                                }
                                                            })
                                                        }
                                                    })
                                                }
                                            </script>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                            <tr class="bg-light p-1 text-center">
                                <td colspan="8"><b>Total SKS yang diajukan adalah <?= $total_sks['total_sks']; ?> SKS</b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6>*Segera pilih kelas yang diingingkan dan lakukan pengajuan KRS sebelum kuota kelas terpenuhi <br>
                    *KRS yang berwarna biru merupakan kelas MBKM
                </h6>

                <?php if ((empty($cek_status['status']) or $cek_status['status'] == 1 or $cek_status['status'] == 3 or $cek_status['status'] == 5) and $total_sks['total_sks'] != 0) : ?>
                    <button onClick='ajukan()' class="btn btn-primary">
                        <i class="fas fa-arrow-up"></i>
                        Ajukan KRS Ke Dosen PA
                    </button>
                    <script>
                        function ajukan() {
                            Swal.fire({
                                title: 'Apakah anda yakin?',
                                text: "Setelah pengajuan, KRS anda akan langsung dikirim ke dosen PA anda!",
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Ya, ajukan KRS!'
                            }).then((result) => {
                                if (result.value == true) {
                                    Swal.fire({
                                        title: 'Apakah anda yakin?',
                                        text: "Setelah pengajuan, anda tidak bisa mengambil KRS lagi sampai dengan pengecekan dari dosen PA anda selesai!",
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#3085d6',
                                        cancelButtonColor: '#d33',
                                        confirmButtonText: 'Ya, saya yakin!'
                                    }).then((result) => {
                                        if (result.value == true) {
                                            window.location = '<?= base_url('mhs_krs/ajukan'); ?>'
                                        }
                                    })
                                }
                            })
                        }
                    </script>
                <?php endif; ?>
                <?php if (!empty($pa['no_hp'])) : ?>
                    <a href="https://wa.me/<?= $pa['no_hp']; ?>?text=Assalamualaikum%2C%0AIzin%20bapak%2Fibu%20perkenalkan%0Anama%20saya%20..%0ANIM%20..%0ASaya%20ingin%20berkonsultasi%20terkait%20pengajuan%20KRS%20saya." class="btn btn-success" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        Hubungi Dosen PA
                    </a>
                <?php else : ?>
                    <button onClick='wa()' class="btn btn-success">
                        <i class="fab fa-whatsapp"></i>
                        Hubungi Dosen PA
                    </button>
                    <script>
                        function wa() {
                            Swal.fire({
                                title: 'Sorry',
                                html: "<p style='margin:0px;'>Sayang sekali, Dosen PA anda belum mencantumkan No Whatsappnya di SIAKAD &#128532 </p>",
                            })
                        }
                    </script>
                <?php endif; ?>

                <?php if (isset($cek_status) and $cek_status['status'] == 4 and $total_sks['total_sks'] != 0) : ?>
                    <a href="<?= base_url('mhs_krs/cetak'); ?>" class="btn btn-primary" target="_blank">
                        <i class="fas fa-print"></i>
                        Print KRS
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>