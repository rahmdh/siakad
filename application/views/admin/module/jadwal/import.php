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

                <form method="post" action="<?= base_url('jadwal/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-jadwal.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('jadwal') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('jadwal/import');
                    }

                    echo "<form method='post' action='" . base_url("jadwal/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                                Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                                Ada <span id='jumlah_kode_mk_kosong'></span> Kode Mk yang tidak ada di data matakuliah.<br>
                                Ada <span id='jumlah_nidn_kosong'></span> No regis dosen yang tidak ada di data dosen.<br>
                                Ada <span id='jumlah_kelas_kosong'></span> nama kelas yang tidak ada di data kelas.
                                Ada <span id='jumlah_ruang_kosong'></span> nama ruang yang tidak ada di data ruang.
                                Ada <span id='jumlah_hari_kosong'></span> kode hari yang tidak sesuai.<br>
                                Ada <span id='jumlah_kode_prodi_kosong'></span> nama kode prodi yang tidak ada di data prodi.
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='12'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>Kode MK</th>
                                <th>Nama MK</th>
                                <th>Noreg Dosen</th>
                                <th>Nama Dosen</th>
                                <th>Kelas</th>
                                <th>Ruang</th>
                                <th>Hari</th>
                                <th>Jam Mulai</th>
                                <th>Jam Berakhir</th>
                                <th>Prodi</th>
                                <th>Semester</th>
                                <th>Kapasitas</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $kp = null;
                    $kode_mk_kosong = 0;
                    $nidn_kosong = 0;
                    $kelas_kosong = 0;
                    $ruang_kosong = 0;
                    $hari_kosong = 0;
                    $kode_prodi_kosong = 0;


                    foreach ($sheet as $row) {
                        $kode_mk = $row['A'];
                        $nidn = $row['B'];
                        $kelas = $row['C'];
                        $ruang = $row['D'];
                        $hari = $row['E'];
                        $start = $row['F'];
                        $end = $row['G'];
                        $kode_prodi = $row['H'];
                        $semester = $row['I'];
                        $kapasitas = $row['J'];

                        if ($kode_mk == "" && $nidn == "" && $kelas == "" && $ruang == "" && $hari == "" && $start == "" && $end == "" && $kode_prodi == "" && $semester == "" && $kapasitas == "")
                            continue;

                        if ($numrow > 1) {
                            if ($kp != $kode_prodi) {
                                $cek_kode_prodi = $this->M_Prodi->getByKode($kode_prodi);
                                if ($cek_kode_prodi !== null and $user['role'] == 'fakultas' and ($cek_kode_prodi['kode_fakultas']  != $user['fakultas'])) :
                                    $cek_kode_prodi = null;
                                endif;

                                if ($cek_kode_prodi) {
                                    $kurikulum = $this->M_Kurikulum->get_kurikulum($kode_prodi);
                                    if ($kurikulum) {
                                        $kurikulum_id =  $kurikulum['kurikulum_id'];
                                    }
                                }
                            }
                            if (isset($kurikulum_id)) {
                                $cek_kode_mk = $this->M_Mk->getByKodeMK($kode_mk, $kurikulum_id);
                            }
                            $cek_ruang = $this->M_Ruang->getByNama($ruang);
                            $cek_nidn = $this->M_Dosen->getByNidn($nidn);
                            $cek_kelas = $this->M_Kelas->getByNama($kelas);
                            $cek_hari = $this->db->query('select * from hari where id = ' . $hari)->row_array();

                            $kode_mk_td = (!empty($kode_mk) and !empty($cek_kode_mk)) ? "" : " style='background: #E07171;'";
                            $nidn_td = (!empty($nidn) and !empty($cek_nidn)) ? "" : " style='background: #E07171;'";
                            $kelas_td = (!empty($kelas) and !empty($cek_kelas)) ? "" : " style='background: #E07171;'";
                            $ruang_td = (!empty($ruang) and !empty($cek_ruang)) ? "" : " style='background: #E07171;'";
                            $hari_td = (!empty($hari) and !empty($cek_hari)) ? "" : " style='background: #E07171;'";
                            $start_td = (!empty($start)) ? "" : " style='background: #E07171;'";
                            $end_td = (!empty($end)) ? "" : " style='background: #E07171;'";
                            $kode_prodi_td = (!empty($kode_prodi) and $cek_kode_prodi !== null) ? "" : " style='background: #E07171;'";
                            $semester_td = (!empty($semester)) ? "" : " style='background: #E07171;'";
                            $kapasitas_td = (!empty($kapasitas)) ? "" : " style='background: #E07171;'";

                            if ($kode_mk == "" or $nidn == "" or $kelas == "" or $ruang == "" or $hari == "" or $start == "" or $end == "" or $kode_prodi == "" or $semester == "" or $kapasitas == "") {
                                $kosong++;
                            }
                            if (empty($cek_kode_mk)) :
                                $kode_mk_kosong++;
                            endif;
                            if (empty($cek_nidn)) :
                                $nidn_kosong++;
                            endif;
                            if (empty($cek_kelas)) :
                                $kelas_kosong++;
                            endif;
                            if (empty($cek_ruang)) :
                                $ruang_kosong++;
                            endif;
                            if (empty($cek_hari)) :
                                $hari_kosong++;
                            endif;
                            if ($cek_kode_prodi !== null) :
                                $kode_prodi_kosong++;
                            endif;

                            if ($kode_mk == "" or $nidn == "" or $kelas == "" or $ruang == "" or $hari == "" or $start == "" or $end == "" or $kode_prodi == "" or $semester == "" or $kapasitas == "" or empty($cek_kode_mk) or empty($cek_nidn) or empty($cek_kelas) or empty($cek_ruang) or empty($cek_hari) or $cek_kode_prodi !== null) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $kode_mk_td . ">" . $kode_mk . "</td>";
                            echo "<td" . $kode_mk_td . ">" . $nama_mk = isset($cek_kode_mk) ? $cek_kode_mk['nama_mk'] : '' . "</td>";
                            echo "<td" . $nidn_td . ">" . $nidn . "</td>";
                            echo "<td" . $nidn_td . ">" . $nama_dosen = isset($cek_nidn) ? $cek_nidn['nama'] : '' . "</td>";
                            echo "<td" . $kelas_td . ">" . $kelas . "</td>";
                            echo "<td" . $ruang_td . ">" . $ruang . "</td>";
                            echo "<td>" . $hari . "</td>";
                            echo "<td>" . $start . "</td>";
                            echo "<td>" . $end . "</td>";
                            echo "<td" . $kode_prodi_td . ">" . $nama_prodi = isset($cek_kode_prodi) ? $cek_kode_prodi['nama_prodi'] : ''  . "</td>";
                            echo "<td>" . $semester . "</td>";
                            echo "<td>" . $kapasitas . "</td>";
                            echo "</tr>";
                        }

                        $kp = $kode_prodi;
                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $kode_mk_kosong > 0 or $nidn_kosong > 0 or $kelas_kosong > 0 or $ruang_kosong > 0 or $hari_kosong > 0 or $kode_prodi_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_kode_mk_kosong").html('<?php echo $kode_mk_kosong; ?>');
                                $("#jumlah_nidn_kosong").html('<?php echo $nidn_kosong; ?>');
                                $("#jumlah_kelas_kosong").html('<?php echo $kelas_kosong; ?>');
                                $("#jumlah_ruang_kosong").html('<?php echo $ruang_kosong; ?>');
                                $("#jumlah_hari_kosong").html('<?php echo $hari_kosong; ?>');
                                $("#jumlah_kode_prodi_kosong").html('<?php echo $kode_prodi_kosong; ?>');
                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("jadwal") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>