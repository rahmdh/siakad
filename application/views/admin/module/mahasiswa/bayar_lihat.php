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

                            <div class="table-responsive">

                                <table class="table table-bordered">

                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No Bayar</th>
                                            <!-- <th>Tagihan ID</th> -->
                                            <th>Jumlah Bayar</th>
                                            <th>UKT Periode</th>
                                            <th>Tanggal Bayar</th>
                                            <th>Status Bayar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        foreach ($bayar as $row) :
                                        ?>
                                            <tr>
                                                <td><?= $no; ?></td>
                                                <td><?= $row['nim'] . '' . $row['semester']; ?></td>
                                                <!-- <td><?= $row['tagihan_id']; ?></td> -->
                                                <td><?= rupiah($row['jumlah_bayar']); ?></td>
                                                <td><?= $row['semester']; ?></td>
                                                <td><?= $row['date_created']; ?></td>
                                                <td><?= $row['status_bayar']; ?></td>
                                                </td>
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
            <div class="col-md-4">
                <?php $this->load->view('admin/module/mhs_profil/lihat/card-profile'); ?>
            </div>
        </div>

    </div>
</div>