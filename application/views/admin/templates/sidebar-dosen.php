<li class="nav-item <?= ($title == 'Profil Dosen') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_profil'); ?>">
		<i class="far fa-id-card"></i>
		<p>Profil Dosen</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Penasehat Akademik') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_pa'); ?>">
		<i class="fas fa-book-reader"></i>
		<p>Penasehat Akademik</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Jadwal Mengajar') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_jadwal'); ?>">
		<i class="fas fa-chalkboard-teacher"></i>
		<p>Jadwal Mengajar</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Penilaian Mahasiswa') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_nilai/index?mulai_semester=' . $user['semester'] . '&kode_prodi=all'); ?>">
		<i class="fas fa-marker"></i>
		<p>Penilaian Mahasiswa</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Evaluasi Dosen oleh Mahasiswa') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_edom/index?mulai_semester=menu&kode_prodi=all'); ?>">
		<i class="fas fa-marker"></i>
		<p>Edom</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Daftar Bimbingan Tugas Akhir') ? 'active' : '' ?>">
	<a href="<?= base_url('skripsi/pembimbing'); ?>">
		<i class="far fa-id-card"></i>
		<p>Daftar Bimbingan Tugas Akhir</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Jadwal Sidang Tugas Akhir') ? 'active' : '' ?>">
	<a href="<?= base_url('skripsi/jadwal_uji'); ?>">
		<i class="far fa-id-card"></i>
		<p>Jadwal Sidang Tugas Akhir</p>
	</a>
</li>

<li class="nav-item <?= ($title == 'Merdeka Belajar Kampus Merdeka') ? 'active' : '' ?>">
	<a href="<?= base_url('dosen_mbkm'); ?>">
		<i class="fas fa-money-bill-wave"></i>
		<p>Kampus Merdeka</p>
	</a>
</li>