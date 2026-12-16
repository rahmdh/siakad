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

                <form method="post" action="<?= base_url('mk/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-mk.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('mk/index/' . $this->uri->segment(3)) ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('mk/import');
                    }

                    echo "<form method='post' action='" . base_url("mk/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='prodi_tdk_ketemu'></span> prodi yang tidak ditemukan.<br>
                            Ada <span id='jenismk_tdk_ketemu'></span> jenis mk yang tidak ditemukan.<br>
                            Ada <span id='kurikulum_kosong'></span> kurikulum yang belum ada di siakad.<br>
                            </div><br>";

                    echo "
                    <div class='table-responsive'>
                        <table id='basic-datatables' class='display table table-striped table-hover'>
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Nama MK</th>
                                <th>Jenis MK</th>
                                <th>SKS Tatap Muka</th>
                                <th>SKS Praktek</th>
                                <th>SKS Praktek Lapangan</th>
                                <th>SKS Simulasi</th>
                                <th>Metode Pembelajaran</th>
                                <th>Tanggal Mulai Efektif</th>
                                <th>Tanggal Akhir Efektif</th>
                                <th>Semester</th>
                                <th>Kurikulum</th>
                                <th>Wajib</th>
                                <th>Kode Prodi</th>
                            </tr>
                        </thead>
                        <tbody>";

                    $numrow = 1;
                    $kosong = 0;
                    $prodi_tdk_ketemu = 0;
                    $jenismk_tdk_ketemu = 0;
                    $kurikulum_kosong = 0;

                    foreach ($sheet as $row) {
                        // $cek_kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $row['N'] . '" and mulai_berlaku = "' . $row['L'] . '"')->row_array();
                        // $cek_kurikulum_num = $this->db->query('select * from kurikulum where kode_prodi = "' . $row['N'] . '" and mulai_berlaku = "' . $row['L'] . '"')->num_rows();

                        // if ($cek_kurikulum_num = 0) :
                        //     error('Tidak ditemukan kurikulum yang anda tuju. Mohon dibuat terlebih dahulu kurikulumnya');
                        //     redirect('kurikulum');
                        // endif;

                        // echo $cek_kurikulum['kurikulum_id'];
                        // $kurikulum_id = $cek_kurikulum['kurikulum_id'];
                        $kode_mk = $row['A'];
                        $nama_mk = $row['B'];
                        $jenis_mk = $row['C'];
                        $sks_tatapmuka = $row['D'];
                        $sks_praktek = $row['E'];
                        $sks_praktek_lapangan = $row['F'];
                        $sks_simulasi = $row['G'];
                        $metode_pembelajaran = $row['H'];
                        $tgl_mulai = $row['I'];
                        $tgl_akhir = $row['J'];
                        $semester = $row['K'];
                        $kurikulum = $row['L'];
                        $wajib = $row['M'];
                        $kode_prodi = $row['N'];

                        if ($kode_mk == "" && $nama_mk == "" && $jenis_mk == "" && $sks_tatapmuka == "" && $sks_praktek == "" && $sks_praktek_lapangan == "" && $sks_simulasi == "" && $metode_pembelajaran == "" && $tgl_mulai == "" && $tgl_akhir == "" && $semester == "" && $kurikulum == "" && $wajib == "" && $kode_prodi == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_prodi = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->num_rows();
                            $cek_jenis_mk = $this->db->query('select * from jenis_mk where id = "' . $jenis_mk . '"')->num_rows();
                            $cek_kurikulum_num = $this->db->query('select * from kurikulum where kode_prodi = "' . $kode_prodi . '" and mulai_berlaku = "' . $kurikulum . '"')->num_rows();

                            $kode_mk_td = (isset($kode_mk)) ? "" : " style='background: #E07171;'";
                            $nama_mk_td = (isset($nama_mk)) ? "" : " style='background: #E07171;'";
                            $jenis_mk_td = (isset($jenis_mk) and $cek_jenis_mk == 1) ? "" : " style='background: #E07171;'";
                            $sks_tatapmuka_td = (isset($sks_tatapmuka)) ? "" : " style='background: #E07171;'";
                            $sks_praktek_td = (isset($sks_praktek)) ? "" : " style='background: #E07171;'";
                            $sks_praktek_lapangan_td = (isset($sks_praktek_lapangan)) ? "" : " style='background: #E07171;'";
                            $sks_simulasi_td = (isset($sks_simulasi)) ? "" : " style='background: #E07171;'";
                            $semester_td = (isset($semester)) ? "" : " style='background: #E07171;'";
                            $kurikulum_td = (isset($kurikulum) and $cek_kurikulum_num == 1) ? "" : " style='background: #E07171;'";
                            $wajib_td = (isset($wajib) and ($wajib == '0' or $wajib == '1')) ? "" : " style='background: #E07171;'";
                            $kode_prodi_td = (isset($kode_prodi) and $cek_prodi == 1 and $cek_kurikulum_num == 1) ? "" : " style='background: #E07171;'";

                            if ($kode_mk == "" or $nama_mk == "" or $jenis_mk == "" or $sks_tatapmuka == "" or $sks_praktek == "" or $sks_praktek_lapangan == "" or $sks_simulasi == "" or  $semester == "" or $kurikulum == "" or $wajib == "" or $kode_prodi == "") {
                                $kosong++;
                            }

                            if ($cek_prodi == 0) :
                                $prodi_tdk_ketemu++;
                            endif;

                            if ($cek_jenis_mk == 0) :
                                $jenismk_tdk_ketemu++;
                            endif;

                            if ($cek_kurikulum_num == 0) :
                                $kurikulum_kosong++;
                            endif;

                            if ($kode_mk == "" or $nama_mk == "" or $jenis_mk == "" or $sks_tatapmuka == "" or $sks_praktek == "" or $sks_praktek_lapangan == "" or $sks_simulasi == "" or  $semester == "" or $kurikulum == "" or $wajib == "" or $kode_prodi == "" or $cek_kurikulum_num == 0 or $cek_kurikulum_num == 0 or $cek_jenis_mk == 0) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $kode_mk_td . ">" . $kode_mk . "</td>";
                            echo "<td" . $nama_mk_td . ">" . $nama_mk . "</td>";
                            echo "<td" . $jenis_mk_td . ">" . $jenis_mk . "</td>";
                            echo "<td" . $sks_tatapmuka_td . ">" . $sks_tatapmuka . "</td>";
                            echo "<td" . $sks_praktek_td . ">" . $sks_praktek . "</td>";
                            echo "<td" . $sks_praktek_lapangan_td . ">" . $sks_praktek_lapangan . "</td>";
                            echo "<td" . $sks_simulasi_td . ">" . $sks_simulasi . "</td>";
                            echo "<td>" . $metode_pembelajaran . "</td>";
                            echo "<td>" . $tgl_mulai . "</td>";
                            echo "<td>" . $tgl_akhir . "</td>";
                            echo "<td" . $semester_td . ">" . $semester . "</td>";
                            echo "<td" . $kurikulum_td . ">" . $kurikulum . "</td>";
                            echo "<td" . $wajib_td . ">" . $wajib . "</td>";
                            echo "<td" . $kode_prodi_td . ">" . $kode_prodi . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }
                        $numrow++;
                    }

                    echo "</table></div>";

                    if ($prodi_tdk_ketemu > 0 or $kosong > 0 or $kurikulum_kosong > 0 or $jenismk_tdk_ketemu > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#prodi_tdk_ketemu").html('<?php echo $prodi_tdk_ketemu; ?>');
                                $("#jenismk_tdk_ketemu").html('<?php echo $jenismk_tdk_ketemu; ?>');
                                $("#kurikulum_kosong").html('<?php echo $kurikulum_kosong; ?>');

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