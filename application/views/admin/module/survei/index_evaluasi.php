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
                                <th>Keterangan</th>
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
                                <th>Keterangan</th>
                                <th>Periode</th>
                                <th>Jadwal</th>
                                <th>Jumlah Pertanyaan</th>
                                <th>status</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>

                                    <td class="text-right">
                                        <a href="<?= base_url('survei/evaluasi?survei_id=' . $row['uniqid']); ?>" class="btn btn-secondary">
                                            <i class="far fa-eye"></i> lihat hasil evaluasi
                                        </a>
                                    </td>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= limit_string($row['keterangan'], 30); ?></td>
                                    <td><?= $row['periode']; ?></td>
                                    <td><?= shortdate_indo($row['start']) . ' - ' . shortdate_indo($row['end']) ?></td>
                                    <td></td>
                                    <td><?= status($row['status']); ?></td>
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