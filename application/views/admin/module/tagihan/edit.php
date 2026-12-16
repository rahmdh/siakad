<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
                    <h4 class="card-title"><?= $form; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="no_bayar">No Bayar *</label>
                        <input value="<?= $data['no_bayar']; ?>" name="no_bayar" type="number" class="form-control" id="no_bayar" placeholder="Isikan dengan no pembayaran" maxlength="12" required>
                    </div>
                    <div class="form-group">
                        <label for="semester">Periode *</label>
                        <select name="semester" class="form-control" id="semester">
                            <option value="">Isi dengan salah satu periode dibawah ini</option>
                            <?php
                            foreach ($periode as $row) :
                                $option = '';
                                if (isset($data['semester'])) :
                                    $option = option($data['semester'], $row['semester']);
                                endif; ?>
                                <option <?= $option; ?> value="<?= $row['semester']; ?>"><?= $row['semester']; ?></option>
                            <?php
                            endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="start">Jadwal *</label>
                        <?php
                        $start = ubahFormatSebaliknya($data['start']);
                        $end = ubahFormatSebaliknya($data['end']);
                        ?>
                        <input value="<?= $start . ' - ' . $end; ?>" name="jadwal" type="text" class="form-control" id="reservationtime" required>
                        <!-- <div class="row">
                            <div class="col-5"><input value="<?= $data['start']; ?>" name="start" type="datetime" class="form-control" id="start" required></div>
                            <div class="col-2 py-2 text-center">
                                <span>Sampai dengan</span>
                            </div>
                            <div class="col-5"><input value="<?= $data['end']; ?>" name="end" type="datetime" class="form-control" id="end" required></div>
                        </div> -->
                    </div>
                    <div class="form-group">
                        <label for="total_nominal">Total nominal bayar *</label>
                        <input value="<?= $data['total_nominal']; ?>" name="total_nominal" type="number" class="form-control" id="total_nominal" placeholder="Isikan dengan total nominal pembayaran" required>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan *</label>
                        <input value="<?= $data['keterangan']; ?>" name="keterangan" type="text" class="form-control" id="keterangan" placeholder="Isikan dengan keterangan" required>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>