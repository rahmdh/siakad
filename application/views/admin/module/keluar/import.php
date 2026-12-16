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

                <form method="post" action="<?= base_url('keluar/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-keluar.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('keluar') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('keluar/import');
                    }

                    echo "<form method='post' action='" . base_url("keluar/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_data_ada'></span> mahasiswa yang sudah ada di data mahasiswa keluar.<br>
                            Ada <span id='jumlah_nim_kosong'></span> nim yang tidak ada di data mahasiswa.<br>
                            Ada <span id='jumlah_jenis_keluar_kosong'></span> Kode jenis keluar yang tidak ada di data jenis keluar.<br>
                            Ada <span id='jumlah_semester_kosong'></span> Periode tidak tersedia pada data periode perkuliahan.
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='10'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <th>Jenis Keluar</th>
                                <th>Tanggal Keluar</th>
                                <th>Semester Keluar</th>
                                <th>SK Yudisium</th>
                                <th>Tanggal SK Yudisium</th>
                                <th>IPK</th>
                                <th>No Ijazah</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nim_kosong = 0;
                    $jenis_keluar_kosong = 0;
                    $semester_kosong = 0;
                    $data_ada = 0;

                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $jenis_keluar = $row['B'];
                        $tgl_keluar = $row['C'];
                        $semester_keluar = $row['D'];
                        $sk_yudisium = $row['E'];
                        $tgl_sk_yudisium = $row['F'];
                        $ipk = $row['G'];
                        $no_ijazah = $row['H'];
                        $keterangan = $row['I'];

                        if ($nim == "" && $jenis_keluar == "" && $tgl_keluar == "" && $semester_keluar == "" && $sk_yudisium == "" && $tgl_sk_yudisium == "" && $ipk == "" && $no_ijazah == "" && $keterangan == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nim = $this->db->query('select * from mahasiswa_histori where nim = ' . $nim)->num_rows();
                            $cek_semester = $this->db->query('select * from periode where semester = ' . $semester_keluar)->num_rows();
                            $cek_jenis_keluar = $this->db->query('select * from jenis_keluar where id = ' . $jenis_keluar)->num_rows();
                            $cek_ada = $this->db->query('select * from keluar where nim = ' . $nim)->num_rows();

                            $nim_td = (!empty($nim) and $cek_nim == 1 and $cek_ada == 0) ? "" : " style='background: #E07171;'";
                            $jenis_keluar_td = (!empty($jenis_keluar) and $cek_jenis_keluar == 1) ? "" : " style='background: #E07171;'";
                            $tgl_keluar_td = (!empty($tgl_keluar)) ? "" : " style='background: #E07171;'";
                            $semester_keluar_td = (!empty($semester_keluar) and $cek_semester == 1) ? "" : " style='background: #E07171;'";

                            if ($nim == "" or $jenis_keluar == "" or $tgl_keluar == "" or $semester_keluar == "") {
                                $kosong++;
                            }
                            if ($cek_nim == 0) :
                                $nim_kosong++;
                            endif;
                            if ($cek_jenis_keluar == 0) :
                                $jenis_keluar_kosong++;
                            endif;
                            if ($cek_semester == 0) :
                                $semester_kosong++;
                            endif;
                            if ($cek_ada == 1) :
                                $data_ada++;
                            endif;

                            if ($nim == "" or $jenis_keluar == "" or $tgl_keluar == "" or $semester_keluar == "" or $cek_nim == 0 or $cek_semester == 0 or $cek_jenis_keluar == 0 or $cek_ada == 1) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td" . $jenis_keluar_td . ">" . $jenis_keluar . "</td>";
                            echo "<td" . $tgl_keluar_td . ">" . $tgl_keluar . "</td>";
                            echo "<td" . $semester_keluar_td . ">" . $semester_keluar . "</td>";
                            echo "<td>" . $sk_yudisium . "</td>";
                            echo "<td>" . $tgl_sk_yudisium . "</td>";
                            echo "<td>" . $ipk . "</td>";
                            echo "<td>" . $no_ijazah . "</td>";
                            echo "<td>" . $keterangan . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nim_kosong > 0 or $semester_kosong > 0 or $jenis_keluar_kosong > 0 or $data_ada > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#jumlah_data_ada").html('<?php echo $data_ada; ?>');
                                $("#jumlah_jenis_keluar_kosong").html('<?php echo $jenis_keluar_kosong; ?>');
                                $("#jumlah_semester_kosong").html('<?php echo $semester_kosong; ?>');

                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("keluar") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>