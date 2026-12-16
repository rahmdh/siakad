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
                    <h4 class="card-title">
                        <?= $table; ?> <br>
                        <small class="badge badge-primary text-wrap">Catatan: Lakukan pengecekan KRS terlebih dahulu pada kolom aksi</small>
                    </h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="basic-datatables" class="display table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Prodi</th>
                                <th>Semester</th>
                                <th>SKS yang diajukan</th>
                                <th>Status</th>
                                <th style="width: 5%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($pa as $row) :
                                if ($row['status_ajuan'] == 1 or empty($row['status_ajuan'])) :
                                    $status_ajuan = '<div class="badge badge-danger text-wrap">Belum Ajukan</div>';
                                elseif ($row['status_ajuan'] == 2) :
                                    $status_ajuan = '<div class="badge badge-primary text-wrap">Butuh Persetujuan</div>';
                                elseif ($row['status_ajuan'] == 3) :
                                    $status_ajuan = '<div class="badge badge-dark text-wrap">Ditolak Oleh PA</div>';
                                elseif ($row['status_ajuan'] == 4) :
                                    $status_ajuan = '<div class="badge badge-success text-wrap">KRS Disetujui</div>';
                                elseif ($row['status_ajuan'] == 5) :
                                    $status_ajuan = '<div class="badge badge-warning text-wrap">Persetujuan KRS Dibatalkan</div>';
                                endif;

                                $total_sks = $this->M_Krs->total_sks($row['nim'], $user['semester']);
                                if (empty($total_sks['total_sks'])) :
                                    $total_sks['total_sks'] = 0;
                                endif;
                                $semester_ke = $this->M_Mahasiswa->getSemester($row['nim'], $user['semester']);
                            ?>
                                <tr>
                                    <td><?= $no; ?></td>
                                    <td><?= $row['nim']; ?></td>
                                    <td><?= $row['nama']; ?></td>
                                    <td><?= $row['nama_prodi']; ?></td>
                                    <td><?= $semester_ke; ?></td>
                                    <td><?= $total_sks['total_sks']; ?></td>
                                    <td><?= $status_ajuan; ?></td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button data-id="<?= $row['nim']; ?>" class="btn btn-secondary userinfo" data-toggle="tooltip" data-placement="top" title="Cek KRS">
                                                <i class="fas fa-search"></i> Cek KRS
                                            </button>
                                            <a href="<?= base_url('mahasiswa/view/' . $row['mahasiswa_id'] . '?nim=' . $row['nim']); ?>" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Lihat Profile Mahasiswa">
                                                <i class="far fa-user"></i> Profile
                                            </a>
                                        </div>

                                        <script>
                                            function hapus<?= $row['nim']; ?>() {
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
                                                                window.location = '<?= base_url() ?>pa/hapus_mhs/<?= $row['nim']; ?>'
                                                            }
                                                        })
                                                    }
                                                })
                                            }
                                        </script>
                                    </td>
                                </tr>
                            <?php
                                $no++;
                            endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<!-- <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script> -->

<!--   Core JS Files   -->
<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<!-- <script src='bootstrap/js/bootstrap.bundle.min.js' type='text/javascript'></script> -->
<script type='text/javascript'>
    $(document).ready(function() {
        $('.userinfo').click(function() {
            var userid = $(this).data('id');

            // AJAX request
            $.ajax({
                url: '<?= base_url('dosen_pa/ajax'); ?>',
                type: 'post',
                data: {
                    userid: userid
                },
                success: function(response) {
                    // Add response in Modal body
                    $('.modal-detail').html(response);

                    // Display Modal
                    $('#empModal').modal('show');
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    console.log(xhr);
                    console.log(ajaxOptions);
                    console.log(thrownError);
                }
            });
        });
    });
</script>


<!-- Modal -->
<div class="modal fade" id="empModal" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Pengajuan KRS Mahasiswa</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body modal-detail">
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>