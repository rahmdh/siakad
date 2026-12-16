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
                    <h4 class="card-title">Pilih Periode Terlebih Dahulu</h4>
                    <a href="<?= base_url($action_form); ?>" class="btn btn-sm btn-primary btn-round ml-auto">
                        <i class="fa fa-plus"></i>
                        Tambahkan Data
                    </a>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="get">
                <div class="card-body">
                    <div class="row">
                        <?php if ($this->session->userdata('role') == 'superadmin' or $this->session->userdata('role') == 'akademik' or $this->session->userdata('role') == 'fakultas') : ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kode_prodi">Program Studi *</label>
                                    <select name="kode_prodi" class="form-control" id="kode_prodi">
                                        <option value="all">Tampilkan semua prodi</option>
                                        <?php
                                        foreach ($prodi as $row) :
                                            $option = '';
                                            if (isset($kode_prodi)) :
                                                $option = option($kode_prodi, $row['kode_prodi']);
                                            endif; ?>
                                            <option <?= $option; ?> value="<?= $row['kode_prodi']; ?>"><?= $row['nama_prodi']; ?></option>
                                        <?php
                                        endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="periode">Periode *</label>
                                <select name="periode" class="form-control" id="periode" required>
                                    <option value="">Tampilkan semua periode</option>
                                    <?php
                                    foreach ($list_periode as $row_periode) :
                                        $option1 = '';
                                        if (isset($periode)) :
                                            $option1 = option($periode, $row_periode['periode']);
                                        endif; ?>
                                        <option <?= $option1; ?> value="<?= $row_periode['periode']; ?>"><?= $row_periode['periode']; ?></option>
                                    <?php
                                    endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <?php if (isset($kode_prodi) or isset($periode)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title"><?= $table; ?></h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="mytable" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 5%;">Aksi</th>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Jenis</th>
                                    <th>Mitra</th>
                                    <th>Jadwal</th>
                                    <th>SKS</th>
                                    <th>Kuota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($data as $row) :
                                    if ($user['role'] == 'dosen') :
                                        $uri1 = 'dosen_mbkm';
                                        $att = "periode=$periode&id=$row[aktivitas_id]";
                                    else :
                                        $uri1 = 'mbkm';
                                        $att = "periode=$periode&kode_prodi=$kode_prodi&id=$row[aktivitas_id]";
                                    endif;

                                    if ($row['total_mahasiswa'] > 0  and ($row['total_mahasiswa'] == $row['total_konversi']) and ($row['total_mk'] == $row['total_mk_nt'])) :
                                        $total = "<span class='badge badge-success'>$row[total_mahasiswa] / $row[kapasitas]</span>";
                                    else :
                                        $total = "<span class='badge badge-default'>$row[total_mahasiswa] / $row[kapasitas]</span>";
                                    endif;
                                ?>
                                    <tr>
                                        <td class="text-center">

                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href='<?= base_url("$uri1/detail_kegiatan?$att"); ?>' class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                                <?php if (($user['role'] != 'prodi' and $user['role'] != 'dosen') or ($user['account_id'] == $row['account_created'])) : ?>
                                                    <a href='<?= base_url("$uri1/edit_kegiatan?$att"); ?>' class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Edit Data">
                                                        <i class="far fa-edit"></i>
                                                    </a>
                                                    <button onClick='hapus<?= $row['aktivitas_id']; ?>()' class="btn btn-sm btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                    <script>
                                                        function hapus<?= $row['aktivitas_id']; ?>() {
                                                            Swal.fire({
                                                                title: 'Apakah anda yakin?',
                                                                text: "Akun yang dihapus tidak akan bisa dikembalikan lagi!",
                                                                icon: 'warning',
                                                                showCancelButton: true,
                                                                confirmButtonColor: '#3085d6',
                                                                cancelButtonColor: '#d33',
                                                                confirmButtonText: 'Yes, delete it!'
                                                            }).then((result) => {
                                                                if (result.value == true) {
                                                                    Swal.fire({
                                                                        title: 'Apakah anda yakin?',
                                                                        text: "Data yang telah dihapus tidak akan bisa dikembalikan kembali!",
                                                                        icon: 'warning',
                                                                        showCancelButton: true,
                                                                        confirmButtonColor: '#3085d6',
                                                                        cancelButtonColor: '#d33',
                                                                        confirmButtonText: 'Ya, saya yakin!'
                                                                    }).then((result) => {
                                                                        if (result.value == true) {
                                                                            window.location = '<?= base_url() ?>mbkm/hapus_kegiatan?periode=<?= $periode; ?>&kode_prodi=<?= $kode_prodi; ?>&id=<?= $row['aktivitas_id']; ?>'
                                                                        }
                                                                    })
                                                                }
                                                            })
                                                        }
                                                    </script>
                                                <?php endif; ?>
                                            </div>

                                        </td>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['jenis_aktivitas']; ?></td>
                                        <td><?= $row['nama_mitra']; ?></td>
                                        <td><?= date_indo($row['start']); ?> - <?= date_indo($row['end']); ?></td>
                                        <td><?= $row['total_sks'] ?></td>
                                        <td><?= $total; ?></td>
                                    </tr>
                                <?php
                                    $no++;
                                endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>