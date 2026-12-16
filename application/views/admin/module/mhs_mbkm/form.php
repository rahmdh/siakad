<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<script>
    function newWindow(url) {
        popupWindow = window.open(
            url,
            'popUpWindow', 'height=600,width=1200,left=30,top=50,resizable=yes,scrollbars=yes,toolbar=yes,menubar=no,location=no,directories=no,status=yes')
    }
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title">
                        <?= $table; ?>
                    </h4>
                </div>
            </div>
            <div class="card-body px-0">
                <form action="<?= base_url($action); ?>" method="post">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-right" style="width: 2%;"></th>
                                    <th>Judul</th>
                                    <th>Mitra</th>
                                    <th style="width: 20%;">Jadwal</th>
                                    <th>SKS</th>
                                    <th>Kuota</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $jenis = 0;
                                foreach ($data as $row) : ?>
                                    <?php if ($row['jenis'] != $jenis) :
                                        $jenis = $row['jenis'];  ?>
                                        <tr class="bg-primary text-light p-1">
                                            <td colspan="10" style="height: 40px;"><?= $row['jenis_aktivitas']; ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td>
                                            <?php
                                            // if ($row['kapasitas'] > $row['jadwal_terisi']) :
                                            ?>
                                            <div class="form-check">
                                                <label class="form-check-label mr-0">
                                                    <input name="aktivitas_id[]" class="form-check-input  single-checkbox" type="checkbox" value="<?= $row['aktivitas_id'] ?>">
                                                    <span class="form-check-sign"></span>
                                                </label>
                                                <input type="hidden" name="nim" id="" value="<?= $user['username']; ?>">
                                            </div>
                                            <?php
                                            // endif; 
                                            ?>
                                        </td>

                                        <td><?= $row['judul']; ?></td>
                                        <td><?= $row['nama_mitra']; ?></td>
                                        <td><?= date_indo($row['start']); ?> - <?= date_indo($row['end']); ?></td>
                                        <td><?= $row['total_sks'] ?></td>
                                        <td><?= $row['total_mahasiswa'] . '/' . $row['kapasitas'] ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-primary text-light" onClick="JavaScript:newWindow('<?= base_url('mhs_mbkm/detail?id=' . $row['aktivitas_id']); ?>')">Detail</a>
                                        </td>
                                    </tr>
                                <?php
                                endforeach; ?>
                            </tbody>

                        </table>
                    </div>

                    <div class="text-right">
                        <a href="<?= base_url($kembali); ?>" class="btn btn-sm btn-secondary mt-1" data-dismiss="modal">&LeftArrow; Kembali</a>
                        <button type="submit" class="btn btn-sm btn-primary mr-3 mt-1" onclick="return confirm('Anda yakin dengan kegiatan yang anda input ini?')">Simpan MBKM</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>