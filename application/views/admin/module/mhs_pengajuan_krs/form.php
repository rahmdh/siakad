<div class="container">
    <div class="page-inner">

        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Pengajuan Pembukaan Periode KRS</h3>
            </div>

            <form
                action="<?= base_url('mhs_pengajuan_krs/simpan'); ?>"
                method="post"
                enctype="multipart/form-data">
                <div class="card-body">

                    <div class="alert alert-warning">
                        <b>
                            <i class="fa fa-exclamation-triangle"></i>
                            Perhatian
                        </b>
                        <br><br>
                        <!--Pastikan surat permohonan telah ditandatangani-->
                        <!--oleh mahasiswa dan Dosen PA sebelum diupload.-->
                        Pastikan dokumen pendukung telah disiapkan, berupa surat permohonan yang telah ditandatangani oleh mahasiswa dan Dosen PA. <br>Khusus bagi mahasiswa yang mengalami kendala akibat penolakan KRS oleh Dosen PA di luar periode input KRS, dapat melampirkan screenshot menu <b>“Kartu Rencana Studi”</b> yang menampilkan mata kuliah yang telah diinput beserta alasan penolakan dari Dosen PA.
                    </div>

                    <?php if (!empty($pengajuan) && $pengajuan['status'] == 'ditolak'): ?>
                        <div class="alert alert-danger">
                            <b>Pengajuan Sebelumnya Ditolak</b>
                            <br>
                            Anda dapat mengajukan kembali untuk periode
                            ini dengan memperbaiki alasan dan/atau
                            dokumen pengajuan.

                            <?php if (!empty($pengajuan['catatan_admin'])): ?>
                                <br><br>
                                <b>Catatan Admin:</b>
                                <br>
                                <?= nl2br(html_escape($pengajuan['catatan_admin'])); ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nama Mahasiswa</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= html_escape($mahasiswa['nama']); ?>"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>NIM</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= html_escape($user['username']); ?>"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>Program Studi</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?=
                                    !empty($mahasiswa['nama_prodi'])
                                        ? html_escape($mahasiswa['nama_prodi'])
                                        : (
                                            !empty($mahasiswa['prodi'])
                                            ? html_escape($mahasiswa['prodi'])
                                            : '-'
                                        );
                                    ?>"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>Periode</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= html_escape($user['semester']); ?>"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>Dosen PA</label>
                        <input
                            type="text"
                            class="form-control"
                            value="<?= !empty($pa['nama_dosen']) ? html_escape($pa['nama_dosen']) : '-'; ?>"
                            readonly>
                    </div>

                    <div class="form-group">
                        <label>
                            Alasan Pengajuan
                            <span class="text-danger">*</span>
                        </label>

                        <textarea
                            name="alasan"
                            class="form-control"
                            rows="6"
                            required
                            placeholder="Jelaskan alasan mengapa Anda terlambat melakukan penginputan KRS..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>
                            Surat Pengajuan
                            <span class="text-danger">*</span>
                        </label>

                        <div class="mb-2">
                            <a
                                href="<?= base_url('mhs_pengajuan_krs/template'); ?>"
                                class="btn btn-success">
                                <i class="fa fa-download"></i>
                                Download Template Surat
                            </a>
                        </div>

                        <input
                            type="file"
                            name="file_surat"
                            class="form-control"
                            accept=".pdf,.jpg,.jpeg,.png"
                            required>

                        <small class="text-muted">
                            Format file: PDF, JPG, JPEG, PNG. Maksimal 500Kb. Silahkan sesuaikan ukuran file sebelum diupload.
                        </small>
                    </div>

                    <div class="alert alert-secondary">
                        <b>Persyaratan Pengajuan:</b>

                        <ol class="mb-0 mt-2">
                            <li>
                                Periode penginputan KRS normal telah berakhir.
                            </li>
                            <li>
                                Pembayaran UKT telah memenuhi persyaratan.
                            </li>
                            <li>
                                Surat permohonan telah ditandatangani mahasiswa.
                            </li>
                            <li>
                                Surat permohonan telah ditandatangani Dosen PA.
                            </li>
                            <li>
                                Dokumen diupload dalam format PDF, JPG, JPEG, atau PNG.
                            </li>
                        </ol>
                    </div>

                </div>

                <div class="card-footer">
                    <a
                        href="<?= base_url('mhs_pengajuan_krs'); ?>"
                        class="btn btn-secondary">
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i>
                        Ajukan Pengajuan
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>