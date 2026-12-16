<div class="card-header">
    <div class="row row-nav-line">
        <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-4" id="pills-tab" role="tablist">
            <li class="nav-item"> <a class="nav-link <?= $aksi_detail == '#' ? 'show active' : ''; ?>"" href=" <?= $aksi_detail ?>">Detail Kegiatan</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_pengajuan == '#' ? 'show active' : ''; ?>" href="<?= $aksi_pengajuan ?>" aria-selected="true">Pengajuan dan Persetujuan</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_konversi == '#' ? 'show active' : ''; ?>" href="<?= $aksi_konversi; ?>">Konversi Nilai</a> </li>
        </ul>
    </div>
</div>