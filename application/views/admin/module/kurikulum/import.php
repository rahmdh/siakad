<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
?>

<script src="<?= base_url('assets/admin/'); ?>js/core/jquery.3.2.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>
<script>
    $(document).ready(function() {
        $("#kosong").hide();
    });
</script>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $table; ?></h4>
                </div>
            </div>
            <div class="card-body">

                <form method="post" action="<?= base_url('kurikulum/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-kurikulum.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('kurikulum') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('kurikulum/import');
                    }

                    echo "<form method='post' action='" . base_url("kurikulum/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='prodi_tdk_ketemu'></span> prodi yang tidak ditemukan.<br>
                            Ada <span id='nama_ketemu'></span> nidn yang telah ada di siakad.<br>
                            Ada <span id='prodi_mulai'></span> kurikulum yang kode prodi dan mulai semesternya sudah ada di siakad.<br>
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='5'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>Nama kurikulum</th>
                                <th>Mulai berlaku</th>
                                <th>SKS wajib</th>
                                <th>SKS pilihan</th>
                                <th>Kode Prodi</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $prodi_mulai = 0;
                    $prodi_tdk_ketemu = 0;
                    $nama_ketemu = 0;
                    $semua_nidn = array();

                    foreach ($sheet as $row) {
                        $nama = $row['A'];
                        $mulai_berlaku = $row['B'];
                        $sks_wajib = $row['C'];
                        $sks_pilihan = $row['D'];
                        $kode_prodi = $row['E'];

                        if ($nama == "" && $mulai_berlaku == "" && $sks_wajib == "" && $sks_pilihan == "" && $kode_prodi == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_prodi = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->num_rows();
                            $cek_nama = $this->db->query('select * from kurikulum where nama = "' . $nama . '"')->num_rows();
                            $cek_prodi_mulai = $this->db->query('select * from kurikulum where kode_prodi = "' . $kode_prodi . '" and mulai_berlaku = "' . $mulai_berlaku . '"')->num_rows();

                            $nama_td = (!empty($nama) and $cek_nama == 0) ? "" : " style='background: #E07171;'";
                            $mulai_berlaku_td = (!empty($mulai_berlaku) and $cek_prodi_mulai == 0) ? "" : " style='background: #E07171;'";
                            $sks_wajib_td = (!empty($sks_wajib)) ? "" : " style='background: #E07171;'";
                            $sks_pilihan_td = (!empty($sks_pilihan)) ? "" : " style='background: #E07171;'";
                            $kode_prodi_td = (!empty($kode_prodi) and $cek_prodi == 1 and $cek_prodi_mulai == 0) ? "" : " style='background: #E07171;'";

                            if ($nama == "" && $mulai_berlaku == "" && $sks_wajib == "" && $sks_pilihan == "" && $kode_prodi == "") {
                                $kosong++;
                            }

                            if ($cek_prodi == 0) :
                                $prodi_tdk_ketemu++;
                            endif;

                            if ($cek_nama == 1) :
                                $nama_ketemu++;
                            endif;

                            if ($cek_prodi_mulai == 1) :
                                $prodi_mulai++;
                            endif;

                            if ($kosong > 0 or $cek_nama > 0 or $prodi_tdk_ketemu > 0 or $prodi_mulai > 0) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nama_td . ">" . $nama . "</td>";
                            echo "<td" . $mulai_berlaku_td . ">" . $mulai_berlaku . "</td>";
                            echo "<td" . $sks_wajib_td . ">" . $sks_wajib . "</td>";
                            echo "<td" . $sks_pilihan_td . ">" . $sks_pilihan . "</td>";
                            echo "<td" . $kode_prodi_td . ">" . $kode_prodi . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $status = "";
                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $cek_nama > 0 or $prodi_tdk_ketemu > 0 or $prodi_mulai > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#prodi_tdk_ketemu").html('<?php echo $prodi_tdk_ketemu; ?>');
                                $("#nama_ketemu").html('<?php echo $nama_ketemu; ?>');
                                $("#prodi_mulai").html('<?php echo $prodi_mulai; ?>');

                                $("#kosong").show();
                            });
                        </script>
                    <?php
                    } else {
                        echo "<hr>";
                    ?>
                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>
                <?php
                        echo "<a href='" . base_url("kurikulum") . "' style='margin-left:10px;'>Cancel</a>";
                    }
                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>