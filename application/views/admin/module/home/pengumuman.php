<div class="container">
    <div class="page-inner">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header"><?= $data['judul'] ?>
                        <br>
                        <div class="badge badge-primary text-wrap">
                            <?= date_indo($data['tgl']); ?>
                        </div>
                    </div>
                    <div class="card-body"><?= $data['isi'] ?></div>
                    <div class="card-footer text-right"><a href="<?= base_url('app'); ?>" class="btn btn-sm btn-danger">Kembali</a></div>
                </div>
            </div>
        </div>
    </div>
</div>