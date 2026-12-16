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
                    <h4 class="card-title">Pilih Program Studi Terlebih Dahulu</h4>
                    <?php if ($this->session->userdata('role') != 'prodi') : ?>
                        <a href="<?= base_url($action_update); ?>" class="btn btn-sm btn-warning btn-round ml-auto">
                            <i class="fa fa-plus"></i>
                            Update Data
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($this->session->userdata('role') != 'prodi') : ?>
                <form action="<?= base_url($action); ?>" method="get">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="kode_prodi">Program Studi *</label>
                            <select name="kode_prodi" class="form-control" id="kode_prodi" required>
                                <option value="">Pilih prodi dibawah ini</option>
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
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-sm btn-primary">Filter</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <?php
        if (isset($kode_prodi)) : ?>
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">
                            Dosen Pembimbing Akademik di Program Studi <?= $data_prodi['nama_prodi']; ?>
                        </h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="basic-datatables" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Registrasi Dosen</th>
                                    <th>Nama Dosen</th>
                                    <th class="text-right" style="width: 5%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($data as $row) : ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $row['nama_dosen']; ?></td>
                                        <td><?= $row['nidn']; ?></td>
                                        <td class="text-right">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <a href="<?= base_url('pa/view/' . $row['nidn'] . '?kode_prodi=' . $getprodi); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Data">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                                <?php if ($user['role'] != 'prodi') : ?>
                                                    <button onClick='hapus<?= $row['pa_id']; ?>()' class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Hapus Data">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>

                                            <?php if ($user['role'] != 'prodi') : ?>
                                                <script>
                                                    function hapus<?= $row['pa_id']; ?>() {
                                                        Swal.fire({
                                                            title: 'Apakah anda yakin?',
                                                            text: "Data dosen yang dihapus tidak akan bisa dikembalikan lagi!",
                                                            icon: 'warning',
                                                            showCancelButton: true,
                                                            confirmButtonColor: '#3085d6',
                                                            cancelButtonColor: '#d33',
                                                            confirmButtonText: 'Yes, delete it!'
                                                        }).then((result) => {
                                                            if (result.value == true) {
                                                                Swal.fire({
                                                                    title: 'Apakah anda yakin?',
                                                                    text: "Data yang berkaitan seperti jadwal, krs, dll juga akan ikut terhapus!",
                                                                    icon: 'warning',
                                                                    showCancelButton: true,
                                                                    confirmButtonColor: '#3085d6',
                                                                    cancelButtonColor: '#d33',
                                                                    confirmButtonText: 'Ya, saya yakin!'
                                                                }).then((result) => {
                                                                    if (result.value == true) {
                                                                        window.location = '<?= base_url() ?>pa/hapus/<?= $row['pa_id']; ?>?kode_prodi=<?= $getprodi; ?>'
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
        <?php
        endif; ?>
    </div>
</div>