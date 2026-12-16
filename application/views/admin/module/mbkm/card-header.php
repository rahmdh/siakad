<div class="card-header">
    <div class="row row-nav-line">
        <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-4" id="pills-tab" role="tablist">
            <li class="nav-item"> <a class="nav-link <?= $aksi_detail == '#' ? 'show active' : ''; ?>"" href=" <?= $aksi_detail ?>">Detail Kegiatan</a> </li>
            <?php if (isset($data)) : ?>
                <li class="nav-item"> <a class="nav-link <?= $aksi_penyetaraan == '#' ? 'show active' : ''; ?>" href="<?= $aksi_penyetaraan ?>" aria-selected="true">Penyetaraan Bobot SKS</a> </li>
                <!-- <li class="nav-item"> <a class="nav-link <?= $aksi_pengajuan == '#' ? 'show active' : ''; ?>" href="<?= $aksi_pengajuan ?>" aria-selected="true">Pengajuan dan Persetujuan</a> </li>
                <li class="nav-item"> <a class="nav-link <?= $aksi_konversi == '#' ? 'show active' : ''; ?>" href="<?= $aksi_konversi; ?>">Konversi Nilai</a> </li> -->
            <?php endif; ?>
        </ul>
    </div>
</div>