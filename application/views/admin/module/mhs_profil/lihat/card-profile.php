<?php if (empty($data['foto'])) :
    $img = 'https://img2.pngdownload.id/20180809/wtw/kisspng-graduation-ceremony-vector-graphics-graduate-unive-graduation-icon-png-image-peoplepng-com-5b6cf58a4b3767.1416271715338674023081.jpg';
else :
    $img = base_url('assets/profile/' . $data['foto']);
endif; ?>

<!-- <div class="sticky-top" style="z-index:0;top: 130px;"> -->
<div class="card card-profile sticky-card">
    <div class="card-header" style="background-image: url('../assets/img/blogpost.jpg')">
        <div class="profile-picture">
            <div class="avatar avatar-xxl">
                <img src="<?= $img; ?>" alt="..." class="avatar-img rounded-circle">
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="user-profile text-center">
            <div class="name"><?= $data['nama']; ?></div>
            <div class="job">Lahir di <?= $data['tmpt_lahir'] . ', ' . date_indo($data['tgl_lahir']); ?></div>
            <div class="desc"><?= jk($data['jenis_kelamin']) . ', beragama ' . agama($data['agama']) . ' dan memiliki ibu kandung bernama ' . $data['ibu_nama']; ?></div>
            <div class="social-media">
                <a class="btn btn-info btn-twitter btn-sm btn-link" href="#">
                    <span class="btn-label just-icon"><i class="flaticon-twitter"></i> </span>
                </a>
                <a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#">
                    <span class="btn-label just-icon"><i class="flaticon-google-plus"></i> </span>
                </a>
                <a class="btn btn-primary btn-sm btn-link" rel="publisher" href="#">
                    <span class="btn-label just-icon"><i class="flaticon-facebook"></i> </span>
                </a>
                <a class="btn btn-danger btn-sm btn-link" rel="publisher" href="#">
                    <span class="btn-label just-icon"><i class="flaticon-dribbble"></i> </span>
                </a>
            </div>
            <!-- <div class="view-profile">
                                <a href="#" class="btn btn-secondary btn-block">View Full Profile</a>
                            </div> -->
        </div>
    </div>
    <div class="card-footer">
        <?php if ($user['role'] == 'dosen') : ?>
            <a href="<?= base_url("dosen_pa"); ?>" class="btn btn-block btn-danger">Kembali</a>
        <?php else : ?>
            <a href="<?= base_url("mahasiswa/index?kode_prodi=$getprodi&mulai_semester=$getsemester&status_mhs=$status_mhs"); ?>" class="btn btn-block btn-danger">Kembali</a>
        <?php endif; ?>
    </div>
</div>
<!-- </div> -->