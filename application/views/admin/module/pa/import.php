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

                <form method="post" action="<?= base_url('pa/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-pa.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('pa') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('pa/import');
                    }

                    echo "<form method='post' action='" . base_url("pa/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_nidn_kosong'></span> no registrasi yang tidak ada di data dosen.<br>
                            Ada <span id='jumlah_nim_kosong'></span> nim yang tidak ada di data mahasiswa.<br>
                            Ada <span id='jumlah_nim_ada'></span> nim yang sudah ada di data dosen PA.<br>
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='5'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>No Registrasi</th>
                                <th>NIM</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nidn_kosong = 0;
                    $nim_kosong = 0;
                    $pa_kosong = 0;

                    foreach ($sheet as $row) {
                        $nidn = $row['A'];
                        $nim = $row['B'];

                        if ($nim == "" && $nidn == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nidn = $this->db->query('select * from dosen where nidn = ' . $this->db->escape($nidn))->num_rows();
                            $cek_nim = $this->db->query('select * from mahasiswa_histori where nim = ' . $this->db->escape($nim))->num_rows();
                            $cek_pa = $this->db->query('select * from pa where nim = ' . $this->db->escape($nim))->num_rows();

                            $nidn_td = (!empty($nidn) and $cek_nidn == 1) ? "" : " style='background: #E07171;'";
                            $nim_td = (!empty($nim) and $cek_nim == 1 and $cek_pa == 0) ? "" : " style='background: #E07171;'";

                            if ($nidn == "" or $nim == "") {
                                $kosong++;
                            }
                            if ($cek_nidn == 0) :
                                $nidn_kosong++;
                            endif;
                            if ($cek_nim == 0) :
                                $nim_kosong++;
                            endif;
                            if ($cek_pa == 1) :
                                $pa_kosong++;
                            endif;

                            if ($nidn == "" or $nim == "" or $cek_nidn == 0 or $cek_nim == 0 or $cek_pa == 1) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nidn_td . ">" . $nidn . "</td>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nidn_kosong > 0 or $nim_kosong > 0 or $pa_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nidn_kosong").html('<?php echo $nidn_kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#jumlah_nim_ada").html('<?php echo $pa_kosong; ?>');

                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("pa") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>