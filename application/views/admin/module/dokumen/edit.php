<!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/5fdrlidcs4vaam51cm3boo7vdhahgvyhhtg7a9o5gewdvqbe/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
<script>
    tinymce.init({
        selector: 'textarea',
        // plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage advtemplate ai mentions tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss markdown',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [{
                value: 'First.Name',
                title: 'First Name'
            },
            {
                value: 'Email',
                title: 'Email'
            },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
    });
</script>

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
            <?= form_open_multipart(base_url($action)); ?>
            <div class="card-body">
                <div class="form-group">
                    <label for="judul">Judul *</label>
                    <input value="<?= $data['judul']; ?>" name="judul" type="text" class="form-control" id="judul" placeholder="Judul" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan *</label>
                    <textarea name="keterangan" class="form-control" id="keterangan"><?= $data['keterangan']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="tgl">Tanggal *</label>
                    <input value="<?= $data['tgl']; ?>" name="tgl" type="date" class="form-control" id="tgl" placeholder="Isikan dengan Tanggal" required>
                </div>
                <div class="form-group">
                    <label for="file">File *</label> <br>
                    <a href="<?= base_url("assets/doc/$data[nama_file]"); ?>" class="btn btn-sm btn-primary">Unduh File Lama</a>
                    <hr>
                    <input name="dokumen" type="file" class="form-control-file" id="file">
                </div>
                <div class="form-check">
                    <label class="form-check-label">
                        <input name="status" class="form-check-input" type="checkbox" <?= check_active($data['status']); ?>>
                        <span class="form-check-sign">Aktif ?</span>
                    </label>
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