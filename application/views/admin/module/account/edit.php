<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input value="<?= $account['username']; ?>" name="username" type="text" class="form-control" id="username" placeholder="Username login" readonly>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input name="password" type="password" class="form-control" placeholder="Kosongkan saja apabila tidak ingin mengganti password">
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama User *</label>
                        <input value="<?= $account['nama']; ?>" name="nama" type="text" class="form-control" id="nama" placeholder="Nama pengguna account" required <?= ($account['role'] == 'mahasiswa' or $account['role'] == 'dosen') ? "readonly" : "" ?>>
                    </div>

                    <?php if ($account['role'] == 'dosen' or $account['role'] == 'mahasiswa') : ?>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input value="<?= $account['email']; ?>" name="email" type="text" class="form-control" id="email" placeholder="Email pengguna account" readonly>
                        </div>
                        <div class="form-group">
                            <label for="role">Hak akses</label>
                            <input value="<?= $account['role']; ?>" name="role" type="text" class="form-control" id="role" readonly>
                        </div>
                    <?php else : ?>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input value="<?= $account['email']; ?>" name="email" type="text" class="form-control" id="email" placeholder="Email pengguna account">
                        </div>
                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Hak Akses</label>
                            <select name="role" class="form-control" id="exampleFormControlSelect1">
                                <option <?= option($account['role'], 'superadmin') ?> value="superadmin">superadmin</option>
                                <option <?= option($account['role'], 'akademik') ?> value="akademik">akademik</option>
                                <option <?= option($account['role'], 'prodi') ?> value="prodi">prodi</option>
                                <option <?= option($account['role'], 'keuangan') ?> value="keuangan">keuangan</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="prodi">Program Studi</label>
                            <select name="prodi" class="form-control" id="prodi">
                                <option value="">Wajib dipilih jika rolenya prodi</option>
                                <?php
                                foreach ($prodi as $row) : ?>
                                    <option <?= option($account['prodi'], $row['kode_prodi']) ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                <?php
                                endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-check">
                        <label class="form-check-label">
                            <input name="status" class="form-check-input" type="checkbox" <?= check_active($account['status']); ?>>
                            <span class="form-check-sign">Aktif ?</span>
                        </label>
                    </div>
                </div>
                <div class="card-footer">
                    <?php
                    if ($account['role'] == 'dosen') :
                        $back = "_dosen";
                    elseif ($account['role'] == 'mahasiswa') :
                        $back = "_mahasiswa";
                    else :
                        $back = "";
                    endif;
                    ?>
                    <a href="<?= base_url('account/index' . $back); ?>" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>