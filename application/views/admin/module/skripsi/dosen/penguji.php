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

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Judul Skripsi</th>
                                <th>Mulai</th>
                                <th>Jadwal</th>
                                <th>Pembimbing</th>
                                <th>Penguji</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) :
                                if (empty($row['jenis_keluar'])) :
                                    $x = 'Proses';
                                elseif ($row['jenis_keluar'] == '1') :
                                    $x = 'Selesai';
                                elseif ($row['jenis_keluar'] != '1') :
                                    $x = 'Tidak selesai';
                                endif;
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nim'] . ' - ' . $row['nama_mhs'] . ' ' . $row['nama_prodi']; ?></td>
                                    <td><?= $row['judul']; ?></td>
                                    <td><?= date_indo($row['start']) . ' (' . $row['periode']; ?>)</td>
                                    <td><?= date_indo($row['tanggal']) . ', ' . $row['mulai'] . ' - ' . $row['selesai'] ?></td>
                                    <td>
                                        Pembimbing 1: <?= $row['nama_dp1']; ?><br>
                                        Pembimbing 2: <?= $row['nama_dp2']; ?><br>
                                    </td>
                                    <td>
                                        Ketua: <?= $row['nama_ketua']; ?><br>
                                        Sekretaris: <?= $row['nama_sekretaris']; ?><br>
                                        Penguji 1: <?= $row['nama_du1']; ?><br>
                                        Penguji 2: <?= $row['nama_du2']; ?><br>
                                    </td>
                                    <td><?= $x; ?></td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>