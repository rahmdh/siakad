<div class="card-header">
    <div class="row row-nav-line">
        <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-4" id="pills-tab" role="tablist">
            <li class="nav-item"> <a class="nav-link <?= $aksi_detail == '#' ? 'show active' : ''; ?>"" href=" <?= $aksi_detail ?>">Detail Mahasiswa</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_histori == '#' ? 'show active' : ''; ?>" href="<?= $aksi_histori ?>" aria-selected="true">Histori Pendidikan</a> </li>
            <?php
            if ($data['jenis_pendaftaran'] == 2 or $data['status_akm'] == 'M' or !empty($transfer)) { ?>
                <li class="nav-item"> <a class="nav-link <?= $aksi_transfer == '#' ? 'show active' : ''; ?>" href="<?= $aksi_transfer; ?>">Nilai Transfer</a> </li>
            <?php } ?>
            <li class="nav-item"> <a class="nav-link <?= $aksi_krs == '#' ? 'show active' : ''; ?>" href="<?= $aksi_krs; ?>">KRS Mahasiswa</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_nilai == '#' ? 'show active' : ''; ?>" href="<?= $aksi_nilai; ?>">Histori Nilai</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_akm == '#' ? 'show active' : ''; ?>" href="<?= $aksi_akm; ?>">Aktivitas Perkuliahan</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_bayar == '#' ? 'show active' : ''; ?>" href="<?= $aksi_bayar; ?>">Riwayat Pembayaran UKT</a> </li>
            <!-- <li class="nav-item"> <a class="nav-link <?= $aksi_prestasi == '#' ? 'show active' : ''; ?>" href="<?= $aksi_prestasi; ?>">Prestasi</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_transkip == '#' ? 'show active' : ''; ?>" href="<?= $aksi_transkip; ?>">Transkip</a> </li>
            <li class="nav-item"> <a class="nav-link <?= $aksi_km == '#' ? 'show active' : ''; ?>" href="<?= $aksi_km; ?>">Kegiatan Kampus Merdeka</a> </li> -->
        </ul>
    </div>
</div>