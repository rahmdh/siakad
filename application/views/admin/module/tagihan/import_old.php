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

                <form method="post" action='<?= base_url("tagihan/import_form?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs"); ?>' enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-tagihan.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href='<?= base_url("tagihan/index?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs") ?>'>Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect("tagihan/import?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs");
                    }

                    echo "<form method='post' action='" . base_url("tagihan/import_action?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_nim_kosong'></span> nim yang tidak ada di data mahasiswa.<br>
                            Ada <span id='jumlah_semester_kosong'></span> Periode tidak tersedia pada data periode perkuliahan.<br>
                            Ada <span id='jumlah_periode_kosong'></span> Periode dibuat tidak tersedia pada data periode perkuliahan.
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='8'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>No Bayar</th>
                                <th>Semester</th>
                                <th>Nominal Bayar</th>
                                <th>Keterangan</th>
                                <th>Periode dibuat</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nim_kosong = 0;
                    $semester_kosong = 0;
                    $periode_kosong = 0;

                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $no_bayar = $row['A'];
                        if ($no_bayar !== null) {
                            $no_bayar = substr($no_bayar, -4);
                        }
                        $semester = $row['B'];
                        $total_nominal = $row['C'];
                        $keterangan = $row['D'];
                        $periode = $row['E'];

                        if ($nim == "" && $no_bayar == "" && $semester == "" && $total_nominal == "" && $keterangan == "" && $periode == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nim = $this->db->query('select * from mahasiswa_histori mh where mh.nim = ' . $nim)->num_rows();
                            $mhs['nama'] = '';

                            if ($cek_nim) :
                                $mhs = $this->M_Mahasiswa->getByNim($nim);
                            endif;

                            $cek_semester = $this->db->query('select * from periode where semester = ' . $semester)->num_rows();
                            $cek_periode = $this->db->query('select * from periode where semester = ' . $periode)->num_rows();

                            $nim_td = (!empty($nim) and $cek_nim == 1) ? "" : " style='background: #E07171;'";
                            $no_bayar_td = (!empty($no_bayar) and $cek_nim == 1) ? "" : " style='background: #E07171;'";
                            $semester_td = (!empty($semester) and $cek_semester == 1) ? "" : " style='background: #E07171;'";
                            $total_nominal_td = (!empty($total_nominal)) ? "" : " style='background: #E07171;'";
                            $periode_td = (!empty($periode) and $cek_periode == 1) ? "" : " style='background: #E07171;'";

                            if ($nim == "" or $total_nominal == "" or $semester == "" or $periode == "") {
                                $kosong++;
                            }
                            if ($cek_nim == 0) :
                                $nim_kosong++;
                            endif;
                            if ($cek_semester == 0) :
                                $semester_kosong++;
                            endif;
                            if ($cek_periode == 0) :
                                $periode_kosong++;
                            endif;

                            if ($nim == "" or $total_nominal == "" or $semester == "" or $cek_nim == 0 or $cek_semester == 0 or $cek_periode == 0) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td>" . $mhs['nama'] . "</td>";
                            echo "<td" . $no_bayar_td . ">" . $no_bayar . "" . $semester . "</td>";
                            echo "<td" . $semester_td . ">" . $semester . "</td>";
                            echo "<td" . $total_nominal_td . ">" . $total_nominal . "</td>";
                            echo "<td>" . $keterangan . "</td>";
                            echo "<td" . $periode_td . ">" . $periode . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nim_kosong > 0 or $semester_kosong > 0 or $periode_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#jumlah_semester_kosong").html('<?php echo $semester_kosong; ?>');
                                $("#jumlah_periode_kosong").html('<?php echo $periode_kosong; ?>');
                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("tagihan/index?kode_prodi=$kode_prodi&periode_buat=$periode_buat&status_mhs=$status_mhs") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>
