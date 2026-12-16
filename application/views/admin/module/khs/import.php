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

                <form method="post" action="<?= base_url('khs/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-khs.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('khs') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('khs/import');
                    }

                    echo "<form method='post' action='" . base_url("khs/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_nim_kosong'></span> nim yang tidak ada di data mahasiswa.<br>
                            Ada <span id='jumlah_semester_kosong'></span> Periode tidak tersedia pada data periode perkuliahan.<br>
                            Ada <span id='jumlah_mk_kosong'></span> Matakuliah tidak tersedia pada data matakuliah.<br>
                            Ada <span id='jumlah_nidn_kosong'></span> dosen tidak tersedia pada data dosen.<br>
                            Ada <span id='jumlah_prodi_kosong'></span> Prodi tidak tersedia pada data Prodi.
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='5'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <th>Kode MK</th>
                                <th>Kelas</th>
                                <th>Semester</th>
                                <th>Nilai Angka</th>
                                <th>Prodi</th>
                                <th>No Reg Dosen</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nim_kosong = 0;
                    $semester_kosong = 0;
                    $mk_kosong = 0;
                    $prodi_kosong = 0;
                    $nidn_kosong = 0;

                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $kode_mk = $row['B'];
                        $nama_kelas = $row['C'];
                        $semester = $row['D'];
                        $nilai_angka = $row['E'];
                        $kode_prodi = $row['F'];
                        $nidn = $row['G'];

                        if ($nim == "" && $kode_mk == "" && $nama_kelas == "" && $semester == "" && $nilai_angka == "" && $kode_prodi == "" && $nidn == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nim = $this->db->query('select * from mahasiswa where nim = ' . $nim)->num_rows();
                            $cek_semester = $this->db->query('select * from periode where semester = ' . $semester)->num_rows();
                            // $cek_mk = $this->db->query('select * from matakuliah join kurikulum b on b.kurikulum_id = matakuliah.kurikulum_id where matakuliah.kode_mk = "' . $row['B'] . '" and b.kode_prodi = "' . $row['F'] . '"')->num_rows();
                            $cek_mk = $this->db->query('select * from matakuliah 
                            JOIN (
                                SELECT * FROM kurikulum WHERE kurikulum.mulai_berlaku <= "' . $row['D'] . '" AND kurikulum.kode_prodi = "' . $row['F'] . '" ORDER BY kurikulum.mulai_berlaku desc LIMIT 1
                                ) b ON b.kurikulum_id = matakuliah.kurikulum_id 
                            where matakuliah.kode_mk = "' . $row['B'] . '" and b.kode_prodi = "' . $row['F'] . '"')->num_rows();
                            $cek_kode_prodi = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->num_rows();
                            $cek_nidn = $this->db->query('select * from dosen where nidn = "' . $nidn . '"')->num_rows();

                            $nim_td = (!empty($nim) and $cek_nim == 1) ? "" : " style='background: #E07171;'";
                            $kode_mk_td = (!empty($kode_mk) and $cek_mk == 1) ? "" : " style='background: #E07171;'";
                            $nama_kelas_td = (!empty($nama_kelas)) ? "" : " style='background: #E07171;'";
                            $semester_td = (!empty($semester) and $cek_semester == 1) ? "" : " style='background: #E07171;'";
                            // $nilai_angka_td = (!empty($nilai_angka)) ? "" : " style='background: #E07171;'";
                            $kode_prodi_td = (!empty($kode_prodi) and $cek_kode_prodi == 1) ? "" : " style='background: #E07171;'";
                            $nidn_td = (!empty($nidn) and $cek_nidn == 1) ? "" : " style='background: #E07171;'";

                            if ($nim == "" && $kode_mk == "" && $nama_kelas == "" && $semester == "" && $kode_prodi == "" && $nidn == "") {
                                $kosong++;
                            }
                            if ($cek_nim == 0) :
                                $nim_kosong++;
                            endif;
                            if ($cek_semester == 0) :
                                $semester_kosong++;
                            endif;
                            if ($cek_mk == 0) :
                                $mk_kosong++;
                            endif;
                            if ($cek_kode_prodi == 0) :
                                $prodi_kosong++;
                            endif;
                            if ($cek_nidn == 0) :
                                $nidn_kosong++;
                            endif;

                            if ($nim == "" or $kode_mk == "" or $nama_kelas == "" or $semester == "" or  $kode_prodi == "" or $nidn == "" or $cek_nim == 0 or $cek_semester == 0 or $cek_mk == 0 or $cek_kode_prodi == 0 or $cek_nidn == 0) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td" . $kode_mk_td . ">" . $kode_mk . "</td>";
                            echo "<td>" . $nama_kelas . "</td>";
                            echo "<td" . $semester_td . ">" . $semester . "</td>";
                            echo "<td>" . $nilai_angka . "</td>";
                            echo "<td" . $kode_prodi_td . ">" . $kode_prodi . "</td>";
                            echo "<td" . $nidn_td . ">" . $nidn . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nim_kosong > 0 or $semester_kosong > 0 or $mk_kosong > 0 or $prodi_kosong > 0 or $nidn_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#jumlah_semester_kosong").html('<?php echo $semester_kosong; ?>');
                                $("#jumlah_mk_kosong").html('<?php echo $mk_kosong; ?>');
                                $("#jumlah_prodi_kosong").html('<?php echo $prodi_kosong; ?>');
                                $("#jumlah_nidn_kosong").html('<?php echo $nidn_kosong; ?>');

                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("khs") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>