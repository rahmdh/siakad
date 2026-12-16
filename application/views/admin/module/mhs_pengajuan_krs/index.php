<div class="container">
    <div class="page-inner">

        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Pengajuan Pembukaan Periode KRS</h3>

                    <?php if (!empty($kelayakan) && $kelayakan['boleh']): ?>
                        <a href="<?= base_url('mhs_pengajuan_krs/tambah'); ?>" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Tambah Pengajuan
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">

                <?php if (!empty($kelayakan)): ?>
                    <?php if (!$kelayakan['boleh']): ?>
                        <div class="alert alert-warning">
                            <b>
                                <i class="fa fa-info-circle"></i> Informasi
                            </b>
                            <br>
                            <?= $kelayakan['pesan']; ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <b>
                                <i class="fa fa-check-circle"></i> Pengajuan Dapat Dilakukan
                            </b>
                            <br>
                            Anda memenuhi persyaratan untuk mengajukan pembukaan kembali periode input KRS.
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="alert alert-info">
                    <b>Informasi Pengajuan</b>
                    <br><br>

                    Gunakan menu ini apabila periode penginputan KRS
                    telah berakhir dan Anda belum dapat menyelesaikan
                    penginputan KRS.

                    <br><br>

                    Pengajuan wajib dilengkapi dengan surat permohonan
                    yang telah ditandatangani oleh mahasiswa dan Dosen PA.

                    <br><br>

                    Pengajuan hanya dapat dilakukan setelah periode KRS
                    normal ditutup dan pembayaran UKT telah memenuhi
                    persyaratan.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Periode</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Durasi</th>
                                <th>Masa Pembukaan</th>
                                <th>Status</th>
                                <th width="150">Dokumen</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (empty($pengajuan)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada pengajuan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>

                                <?php foreach ($pengajuan as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= html_escape($row['periode']); ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['date_diajukan'])): ?>
                                                <?= date('d-m-Y H:i', strtotime($row['date_diajukan'])); ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['durasi_hari'])): ?>
                                                <?= html_escape($row['durasi_hari']); ?> hari
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['tgl_mulai']) && !empty($row['tgl_akhir'])): ?>
                                                <?= date('d-m-Y H:i', strtotime($row['tgl_mulai'])); ?>
                                                <br>
                                                s/d
                                                <br>
                                                <?= date('d-m-Y H:i', strtotime($row['tgl_akhir'])); ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if ($row['status'] == 'diajukan'): ?>

                                                <span class="badge badge-warning">
                                                    Menunggu Verifikasi
                                                </span>

                                            <?php elseif ($row['status'] == 'disetujui'): ?>

                                                <?php
                                                $aktif =
                                                    !empty($row['tgl_mulai']) &&
                                                    !empty($row['tgl_akhir']) &&
                                                    date('Y-m-d H:i:s') >= $row['tgl_mulai'] &&
                                                    date('Y-m-d H:i:s') <= $row['tgl_akhir'];
                                                ?>

                                                <?php if ($aktif): ?>
                                                    <span class="badge badge-success">
                                                        Disetujui & Aktif
                                                    </span>

                                                    <br>

                                                    <small class="text-success">
                                                        KRS dapat diakses selama masa pembukaan.
                                                    </small>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">
                                                        Disetujui / Selesai
                                                    </span>
                                                <?php endif; ?>

                                                <?php if (!empty($row['catatan_admin'])): ?>
                                                    <br>

                                                    <small class="text-success">
                                                        <b>Catatan Admin:</b>
                                                        <?= nl2br(html_escape($row['catatan_admin'])); ?>
                                                    </small>
                                                <?php endif; ?>

                                            <?php elseif ($row['status'] == 'ditolak'): ?>

                                                <span class="badge badge-danger">
                                                    Ditolak
                                                </span>

                                                <?php if (!empty($row['catatan_admin'])): ?>
                                                    <br>

                                                    <small class="text-danger">
                                                        <b>Catatan Admin:</b>
                                                        <?= nl2br(html_escape($row['catatan_admin'])); ?>
                                                    </small>
                                                <?php endif; ?>

                                            <?php else: ?>

                                                <span class="badge badge-secondary">
                                                    <?= html_escape($row['status']); ?>
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($row['file_surat'])): ?>
                                                <a
                                                    href="<?= base_url('uploads/pengajuan_krs/' . $row['file_surat']); ?>"
                                                    target="_blank"
                                                    class="btn btn-sm btn-info">
                                                    <i class="fa fa-file"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>