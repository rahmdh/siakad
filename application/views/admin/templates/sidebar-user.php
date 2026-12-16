<?php
$img = empty($user['foto']) ? base_url('assets/working.png') : base_url('assets/profile/' . $user['foto']);
?>
<div class="user">
	<div class="avatar-sm float-left mr-2">
		<img src="<?= $img; ?>" alt="..." class="avatar-img rounded-circle">
	</div>
	<div class="info">
		<a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
			<span><?= $user['username']; ?>
				<span class="user-level"><?= $user['role']; ?></span>
				<span class="caret"></span>
			</span>
		</a>
		<div class="collapse in" id="collapseExample">
			<ul class="nav">
				<li>
					<a href="<?= base_url(
									$user['role'] == 'mahasiswa' ? 'mhs_profil' : ($user['role'] == 'dosen' ? 'dosen_profil' : 'app/profile')
								); ?>">
						<span class="link-collapse">Edit Profile</span>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>