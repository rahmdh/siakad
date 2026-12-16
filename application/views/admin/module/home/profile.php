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
            <?= form_open_multipart(base_url($action)); ?>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-3">
                        <?php if (empty($account['foto'])) :
                            $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
                        else :
                            $img = base_url('assets/profile/' . $account['foto']);
                        endif; ?>
                        <!-- <img src="<?= $img; ?>" alt="" class=" w-100"> -->
                        <div class="input-file input-file-image">
                            <img class="img-upload-preview" width="100%" src="<?= $img; ?>" alt="preview">
                            <input type="file" class="form-control form-control-file" id="uploadImg2" name="uploadImg2" accept="image/*">
                            <label for="uploadImg2" class="label-input-file btn btn-sm btn-block btn-black">
                                <span class="btn-label">
                                    <i class="fa fa-file-image"></i>
                                </span>
                                Upload Image
                            </label>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="form-group">
                            <label for="nama">Nama Account *</label>
                            <input value="<?= $account['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="Isikan dengan nama account" required>
                        </div>
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input value="<?= $account['username']; ?>" type="text" class="form-control" id="username" readonly>
                        </div>
                        <div class="form-group">
                            <label for="password1">Password Anda *</label>
                            <input name="password1" type="password" class="form-control" id="password1" placeholder="*********" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input value="<?= $account['email']; ?>" name="email" type="text" class="form-control" id="email" placeholder="Isikan dengan email" required>
                        </div>

                        <hr>
                        <div class="form-group">
                            <label for="password2">Password Baru Anda *</label>
                            <input name="password2" type="password" class="form-control" id="password2" placeholder="*********">
                        </div>
                        <div class="form-group">
                            <label for="password3">Konfirmasi Password Baru Anda *</label>
                            <input name="password3" type="password" class="form-control" id="password3" placeholder="*********">
                        </div>
                    </div>
                </div>

            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
            </form>
        </div>
    </div>
</div>