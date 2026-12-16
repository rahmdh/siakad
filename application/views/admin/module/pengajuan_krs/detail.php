<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Detail Pengajuan Pembukaan KRS</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Pengajuan</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Nama Mahasiswa</th>
                            <td><?= html_escape($mahasiswa['nama']); ?></td>
                        </tr>
                        <tr>
                            <th width="200">Foto Mahasiswa</th>
                            <?php if (empty($mahasiswa['foto'])) :
                                $img = base_url('assets/working.png');
                            else :
                                $img = base_url('assets/profile/' . $mahasiswa['foto']);
                            endif; ?>
                            <td><img src="<?= $img; ?>" style="width:200px;"/></td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td><?= html_escape($pengajuan['nim']); ?></td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>
                                <?= !empty($mahasiswa['nama_prodi'])
                                    ? html_escape($mahasiswa['nama_prodi'])
                                    : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Periode</th>
                            <td><?= html_escape($pengajuan['periode']); ?></td>
                        </tr>
                        <tr>
                            <th>Dosen PA</th>
                            <td>
                                <?= !empty($pa['nama_dosen'])
                                    ? html_escape($pa['nama_dosen'])
                                    : '-'; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <td>
                                <?= date('d-m-Y H:i', strtotime($pengajuan['date_diajukan'])); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Alasan</th>
                            <td>
                                <?= nl2br(html_escape($pengajuan['alasan'])); ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Surat Pengajuan</th>
                            <td>
                                <?php if (!empty($pengajuan['file_surat'])): ?>
                                    <a
                                        href="<?= base_url('uploads/pengajuan_krs/' . $pengajuan['file_surat']); ?>"
                                        target="_blank"
                                        class="btn btn-info">
                                        <i class="fa fa-file"></i> Lihat Surat
                                    </a>
                                <?php else: ?>
                                    Tidak ada dokumen.
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if ($pengajuan['status'] == 'diajukan'): ?>
                                    <span class="badge badge-warning">
                                        Menunggu Verifikasi
                                    </span>
                                <?php elseif ($pengajuan['status'] == 'disetujui'): ?>
                                    <span class="badge badge-success">
                                        Disetujui
                                    </span>
                                <?php elseif ($pengajuan['status'] == 'ditolak'): ?>
                                    <span class="badge badge-danger">
                                        Ditolak
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <?php if ($pengajuan['status'] == 'diajukan'): ?>
                        <hr>

                        <h4>Verifikasi Pengajuan</h4>

                        <form
                            action="<?= base_url('pengajuan_krs/setujui/' . $pengajuan['id']); ?>"
                            method="post">
                            <div class="form-group">
                                <label>Tanggal Mulai Pembukaan</label>
                                <input
                                    type="datetime-local"
                                    name="tgl_mulai"
                                    class="form-control"
                                    value="<?= date('Y-m-d\TH:i'); ?>"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>
                                    Durasi Pembukaan KRS
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="input-group">
                                    <input
                                        type="number"
                                        name="durasi_hari"
                                        id="durasi_hari"
                                        class="form-control"
                                        min="1"
                                        max="30"
                                        value="3"
                                        required>

                                    <div class="input-group-append">
                                        <span class="input-group-text">Hari</span>
                                    </div>
                                </div>

                                <small class="text-muted">
                                    Maksimal 30 hari.
                                </small>
                            </div>

                            <div class="form-group">
                                <label>Catatan Admin</label>
                                <textarea
                                    name="catatan_admin"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Catatan tambahan jika diperlukan"></textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-success"
                                onclick="return confirm('Apakah pengajuan ini benar-benar akan disetujui?');">
                                <i class="fa fa-check"></i> Setujui Pengajuan
                            </button>
                        </form>

                        <hr>

                        <form
                            action="<?= base_url('pengajuan_krs/tolak/' . $pengajuan['id']); ?>"
                            method="post">
                            <div class="form-group">
                                <label>
                                    Alasan Penolakan
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea
                                    name="catatan_admin"
                                    class="form-control"
                                    rows="3"
                                    required
                                    placeholder="Masukkan alasan pengajuan ditolak"></textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Apakah pengajuan ini benar-benar akan ditolak?');">
                                <i class="fa fa-times"></i> Tolak Pengajuan
                            </button>
                        </form>
                    <?php endif; ?>

                    <?php if ($pengajuan['status'] == 'disetujui'): ?>
                        <hr>

                        <div class="alert alert-success">
                            <b>Pengajuan telah disetujui.</b>
                            <br><br>
                            Masa pembukaan KRS:
                            <br>
                            <b>
                                <?= date('d-m-Y H:i', strtotime($pengajuan['tgl_mulai'])); ?>
                                s/d
                                <?= date('d-m-Y H:i', strtotime($pengajuan['tgl_akhir'])); ?>
                            </b>
                        </div>
                    <?php endif; ?>

                    <?php
                    if ($pengajuan['status'] == 'ditolak'):
                    ?>
                        <hr>

                        <div class="alert alert-danger">
                            <b>Alasan Penolakan:</b>
                            <br>
                            <?= nl2br(html_escape($pengajuan['catatan_admin'])); ?>
                        </div>
                    <?php else: ?>
                        <hr>

                        <div class="alert alert-info">
                            <b>Catatan Admin:</b>
                            <br>
                            <?= !empty($pengajuan['catatan_admin'])
                                ? nl2br(html_escape($pengajuan['catatan_admin']))
                                : '-'; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer">
                    <a
                        href="<?= base_url('pengajuan_krs'); ?>"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>