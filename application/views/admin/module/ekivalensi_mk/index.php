<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

		<div class="card">
			<div class="card-body">
				<form action="<?= base_url($action); ?>" method="post">
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group">
								<label for="mk_lama">Matakuliah Kurikulum Lama *</label>
								<select name="mk_lama" class="form-control basic" id="mk_lama" required>
									<option value="">Pilih matakuliah dibawah ini</option>
									<?php foreach ($kl_mk as $row) : ?>
										<option value="<?= $row['mk_id']; ?>"><?= $row['kode_mk'].' - '.$row['nama_mk'].' - '.$row['total_sks'].' SKS'; ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="form-group">
								<label for="mk_baru">Matakuliah Kurikulum Baru *</label>
								<select name="mk_baru" class="form-control basic" id="mk_baru" required>
									<option value="">Pilih matakuliah dibawah ini</option>
									<?php foreach ($kb_mk as $row) : ?>
										<option value="<?= $row['mk_id']; ?>"><?= $row['kode_mk'].' - '.$row['nama_mk'].' - '.$row['total_sks'].' SKS'; ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
					</div>
					
					<div class="form-group">
						<button type="submit" class="btn btn-sm btn-primary btn-round ml-auto"><i class="fa fa-save"></i>
						Tambahkan Data</button>
					</div>
				</form>
			</div>
		</div>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?>
						<br>
						<small>
							Program Studi: <?= $ek['nama_prodi'] ?><br>
							Kurikulum Lama: <?= $ek['nama_kl'] ?><br>
							Kurikulum Baru: <?= $ek['nama_kb'] ?><br> 
						</small>
					</h4>
                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                        <a href="<?= base_url($back); ?>" class="btn btn-sm btn-danger btn-round ml-auto">
                            <i class="fa fa-arrow-left"></i>
                            Kembali
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
								<th>Matakuliah Lama</th>
                                <th>Matakuliah Baru</th>
                                <th>Date Modified</th>
                                <th class="text-right" style="width: 5%;">Action</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No</th>
								<th>Matakuliah Lama</th>
                                <th>Matakuliah Baru</th>
                                <th>Date Modified</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($data as $row) : ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['kode_mk_l'].' - '.$row['nama_mk_l'].' - '.$row['total_sks_mk_l'].' SKS'; ?></td>
                                    <td><?= $row['kode_mk_b'].' - '.$row['nama_mk_b'].' - '.$row['total_sks_mk_b'].' SKS'; ?></td>
                                    <td><?= $row['date_modified'] ?? $row['date_created']; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                                <button onClick='hapus<?= $row['id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                    <i class="far fa-trash-alt"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($this->session->userdata('role') != 'prodi') : ?>
                                            <script>
                                                function hapus<?= $row['id']; ?>() {
                                                    Swal.fire({
                                                        title: 'Apakah anda yakin?',
                                                        text: "Matakuliah yang dihapus tidak akan bisa dikembalikan lagi!",
                                                        icon: 'warning',
                                                        showCancelButton: true,
                                                        confirmButtonColor: '#3085d6',
                                                        cancelButtonColor: '#d33',
                                                        confirmButtonText: 'Yes, delete it!'
                                                    }).then((result) => {
                                                        if (result.value == true) {
                                                            Swal.fire({
                                                                title: 'Apakah anda yakin?',
                                                                text: "Data yang berkaitan akan ikut terhapus, dan data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#3085d6',
                                                                cancelButtonColor: '#d33',
                                                                confirmButtonText: 'Ya, saya yakin!'
                                                            }).then((result) => {
                                                                if (result.value == true) {
                                                                    window.location = '<?= base_url() ?>ekivalensi_mk/hapus/<?= $row['id']; ?>'
                                                                }
                                                            })
                                                        }
                                                    })
                                                }
                                            </script>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

