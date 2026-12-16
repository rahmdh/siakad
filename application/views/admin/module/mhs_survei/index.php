<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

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
                                <th class="text-center" style="width: 5%;">Action</th>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Periode</th>
                                <th>Jadwal</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th class="text-center">Action</th>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Periode</th>
                                <th>Jadwal</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>status</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) :
                                $cek = $this->M_Survei->get_pertanyaan_belum($row['uniqid'], $user['username'])->num_rows();
                                if ($cek > 0) :
                                    $status = $row['status_survei'];
                                    $ket = 'isi';
                                else :
                                    $status = 'Done';
                                    $ket = 'lihat';
                                endif;
                            ?>
                                <tr>

                                    <td class="text-center">
                                        <a href="<?= base_url('mhs_survei/isi?surveiId=' . $row['uniqid']); ?>" class="btn btn-secondary btn-sm">
                                            <i class="far fa-eye"></i> <?= $ket; ?>
                                        </a>
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['periode']; ?></td>
                                    <td><?= shortdate_indo($row['start']) . ' - ' . shortdate_indo($row['end']) ?></td>
                                    <td></td>
                                    <td><span class="badge badge-primary"><?= $status; ?></span></td>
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