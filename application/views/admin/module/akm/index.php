<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?> <br>
                        <small><?= $data['nim'] . ' - ' . $data['nama'] . ' (' . $data['nama_prodi'] . ')'; ?></small>
                    </h4>
                    <a class="btn btn-primary btn-round ml-auto" href="JavaScript:window.close()">
                        <i class="far fa-times-circle"></i>
                        Tutup
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Semester</th>
                                <th scope="col">IPS</th>
                                <th scope="col">IPK</th>
                                <th scope="col">SKS Semester</th>
                                <th scope="col">SKS Total</th>
                                <th scope="col">Status</th>
                                <?php if ($user['role'] == 'keuangan' || $user['role'] == 'superadmin' || $user['role'] == 'akademik') : ?>
                                    <th scope="col">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($akm as $row) :
                                // $data['total_sks'] = $this->M_Krs->total_sks($row['nim'], $row['semester']);
                                // $total_sks_keseluruhan = $this->M_Krs->total_sks_keseluruhan($row['nim'], $row['semester']);
                                // $totalMutu = $this->M_Khs->getTotalMutu($row['nim'], $row['semester']);
                                // $totalMutuKeseluruhan = $this->M_Khs->getTotalMutuKeseluruhan($row['nim'], $row['semester']);
                                $m_ips = $this->M_Data->ips($row['nim'], $row['semester']);
                                $m_ipk = $this->M_Data->ipk($row['nim'], $row['semester']);

                                if (empty($m_ips)) :
                                    $ips = 0;
                                    $sks_semester = 0;
                                else :
                                    $ips = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
                                    $sks_semester = $m_ips['total_sks'];
                                endif;

                                if (empty($m_ipk)) :
                                    $ipk = 0;
                                    $sks_total = 0;
                                else :
                                    $ipk = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
                                    $sks_total = $m_ipk['total_sks'];
                                endif;
                            ?>
                                <tr>
                                    <th scope="row"><?= $no; ?></th>
                                    <td><?= $row['semester']; ?></td>
                                    <td><?= $ips; ?></td>
                                    <td><?= $ipk; ?></td>
                                    <td><?= $sks_semester ?></td>
                                    <td><?= $sks_total ?></td>
                                    <?php if ($user['role'] == 'keuangan' || $user['role'] == 'superadmin' || $user['role'] == 'akademik') : ?>
                                        <form action="<?= base_url($action); ?>" method="POST">
                                            <td>
                                                <select class="custom-select" name="status_akm">
                                                    <option <?= option($row['status_akm'], 'A'); ?> value="A">Aktif</option>
                                                    <option <?= option($row['status_akm'], 'C'); ?> value="C">Cuti</option>
                                                    <option <?= option($row['status_akm'], 'M'); ?> value="M">Kampus Merdeka (Pertukaran Pelajar)</option>
                                                    <option <?= option($row['status_akm'], 'N'); ?> value="N">Nonaktif</option>
                                                </select>
                                                <input type="hidden" name="semester" value="<?= $row['semester']; ?>">
                                            </td>
                                            <td>
                                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                            </td>
                                        </form>
                                    <?php else : ?>
                                        <td><?= akm($row['status_akm']); ?></td>
                                    <?php endif; ?>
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