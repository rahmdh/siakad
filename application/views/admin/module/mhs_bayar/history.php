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
            <div class="card-body bg-danger text-light">
                Jadwal Pembayaran <b><?= date_indo($jadwalBAYAR['tgl_mulai_bayar']) ?> s/d <?= date_indo($jadwalBAYAR['tgl_akhir_bayar']) ?></b>
            </div>
        </div>


        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?>
                        <br>
                        <small>*Apabila ada pertanyaan atau keluhan terkait nominal pembayaran bisa langsung menghubungi ke pihak keuangan (Bu Arina Manasikana)</small>
                    </h4>

                    <!-- <a class="btn btn-danger btn-round ml-auto" href="#">
                        UNPAID
                    </a> -->
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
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
                            foreach ($data as $row) :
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

            <div class="card-footer">
                <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-danger">Kembali</a>
            </div>

        </div>

    </div>
</div>