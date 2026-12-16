<?php require 'vendor/autoload.php'; ?>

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

                <form method="post" action="<?= $aksi; ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-nilai-transfer.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= $kembali; ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect($gagal);
                    }

                    echo "<form method='post' action='" . $aksi_sukses . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_nim_kosong'></span> nim yang tidak ada di data mahasiswa.<br>
                            Ada <span id='jumlah_mk_kosong'></span> Matakuliah tidak tersedia pada data matakuliah.<br></div>";

                    echo "<table border='1' cellpadding='11'>
                            <tr>
                                <th colspan='11'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Kode MK Asal</th>
                                <th>Nama MK Asal</th>
                                <th>SKS Asal</th>
                                <th>Nilai Huruf Asal</th>
                                <th>Kode MK diakui</th>
                                <th>Nama MK diakui</th>
                                <th>Nilai Angka diakui</th>
                                <th>Nilai Huruf diakui</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nim_kosong = 0;
                    $mk_kosong = 0;
                    $nim_old = null;

                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $asal_kode_mk = $row['B'];
                        $asal_nama_mk = $row['C'];
                        $asal_sks = $row['D'];
                        $asal_nilai_huruf = $row['E'];
                        $diakui_kode_mk = $row['F'];
                        $diakui_nilai_angka = $row['G'];

                        if ($nim == ""  && $asal_nama_mk == "" && $asal_sks == "" && $asal_nilai_huruf == "" && $diakui_kode_mk == "" && $diakui_nilai_angka == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nim = $this->M_Mahasiswa->getByNimNew($nim);
                            if ($cek_nim) {
                                $asal_prodi = $cek_nim['kode_prodi'];
                                $mulai_berlaku = $cek_nim['mulai_semester'];
                            }

                            if (isset($asal_prodi) and isset($mulai_berlaku)) :
                                $kurikulum = $this->db->query('select * from kurikulum where kode_prodi = "' . $asal_prodi  . '" and mulai_berlaku <= "' . $mulai_berlaku . '" order by mulai_berlaku DESC limit 1')->row_array();
                                if ($kurikulum) {
                                    $cek_kode_mk = $this->M_Mk->getByKodeMK($diakui_kode_mk, $kurikulum['kurikulum_id']);
                                }
                            endif;

                            if (isset($mulai_berlaku)) :
                                $skala_semester = $this->db->query('select skala.semester from skala where semester <= "' . $mulai_berlaku . '" order by semester DESC limit 1')->row_array();
                                if ($skala_semester) {
                                    $cek_skala = $this->M_Skala->getby_nilai($skala_semester['semester'], $diakui_nilai_angka)->row_array();
                                }
                            endif;


                            $nim_td = (!empty($nim) and !empty($cek_nim)) ? "" : " style='background: #E07171;'";
                            $asal_kode_mk_td = (!empty($asal_kode_mk)) ? "" : " style='background: #E07171;'";
                            $asal_nama_mk_td = (!empty($asal_nama_mk)) ? "" : " style='background: #E07171;'";
                            $asal_sks_td = (!empty($asal_sks)) ? "" : " style='background: #E07171;'";
                            $asal_nilai_huruf_td = (!empty($asal_nilai_huruf)) ? "" : " style='background: #E07171;'";
                            $diakui_kode_mk_td = (!empty($diakui_kode_mk) and !empty($cek_kode_mk)) ? "" : " style='background: #E07171;'";
                            $diakui_nilai_angka_td = (!empty($diakui_nilai_angka)) ? "" : " style='background: #E07171;'";

                            if ($nim == "" && $asal_kode_mk == "" && $asal_nama_mk == "" && $asal_sks == "" && $asal_nilai_huruf == "" && $diakui_nilai_angka == "" && $diakui_kode_mk == "") {
                                $kosong++;
                            }
                            if (empty($cek_nim)) :
                                $nim_kosong++;
                            endif;
                            if (empty($cek_kode_mk)) :
                                $mk_kosong++;
                            endif;
                            // if (empty($cek_skala)) :
                            //     $nilai_angka_kosong++;
                            // endif;

                            if ($nim == "" or $asal_kode_mk == "" or $asal_nama_mk == "" or $asal_sks == "" or $asal_nilai_huruf == "" or  $diakui_nilai_angka == "" or $diakui_kode_mk == "" or empty($cek_nim) or empty($cek_kode_mk)) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td" . $nim_td . ">" . $nama = isset($cek_nim) ? $cek_nim['nama'] : '' . "</td>";
                            echo "<td" . $asal_kode_mk_td . ">" . $asal_kode_mk . "</td>";
                            echo "<td" . $asal_nama_mk_td . ">" . $asal_nama_mk . "</td>";
                            echo "<td" . $asal_sks_td . ">" . $asal_sks . "</td>";
                            echo "<td" . $asal_nilai_huruf_td . ">" . $asal_nilai_huruf . "</td>";
                            echo "<td" . $diakui_kode_mk_td . ">" . $diakui_kode_mk . "</td>";
                            echo "<td" . $diakui_kode_mk_td . ">" . $nama_mk = isset($cek_kode_mk) ? $cek_kode_mk['nama_mk'] : '' . "</td>";
                            echo "<td" . $diakui_nilai_angka_td . ">" . $diakui_nilai_angka . "</td>";
                            echo "<td" . $diakui_nilai_angka_td . ">" . $nilai_huruf = isset($cek_skala) ? $cek_skala['nilai_huruf'] : '' . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }
                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nim_kosong > 0 or $mk_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#jumlah_mk_kosong").html('<?php echo $mk_kosong; ?>');
                                $("#kosong").show();
                            });
                        </script>

                    <?php
                    } else {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . $kembali . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>