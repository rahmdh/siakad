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

                <form method="post" action="<?= base_url('edom/import_form?edom_id=' . $edom_id); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-edom.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= $kembali ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) {
                    if (isset($upload_error)) {
                        error($upload_error);
                        redirect('edom/import?edom_id=' . $edom_id);
                    }

                    echo "<form method='post' action='" . base_url("edom/import_action?edom_id=$edom_id") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_periode_kosong'></span> Periode tidak tersedia pada data periode perkuliahan.<br>
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='5'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>Periode</th>
                                <th>KategoriK</th>
                                <th>No</th>
                                <th>Pertanyaan</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $periode_kosong = 0;

                    foreach ($sheet as $row) {
                        $periode = $row['A'];
                        $kategori = $row['B'];
                        $no = $row['C'];
                        $pertanyaan = $row['D'];

                        if ($periode == "" && $kategori == "" && $no == "" && $pertanyaan == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_periode = $this->db->query('select * from periode where semester = ' . $periode)->num_rows();

                            $periode_td = (!empty($periode) and $cek_periode == 1) ? "" : " style='background: #E07171;'";
                            $kategori_td = (!empty($kategori)) ? "" : " style='background: #E07171;'";
                            $no_td = (!empty($no)) ? "" : " style='background: #E07171;'";
                            $pertanyaan_td = (!empty($pertanyaan)) ? "" : " style='background: #E07171;'";

                            if ($periode == "" && $kategori == "" && $no == "" && $pertanyaan == "") {
                                $kosong++;
                            }
                            if ($cek_periode == 0) :
                                $periode_kosong++;
                            endif;

                            if ($periode == "" or $kategori == "" or $no == "" or $pertanyaan == "" or $cek_periode == 0) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $periode_td . ">" . $periode . "</td>";
                            echo "<td" . $kategori_td . ">" . $kategori . "</td>";
                            echo "<td>" . $no . "</td>";
                            echo "<td" . $pertanyaan_td . ">" . $pertanyaan . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $periode_kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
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
                        echo "<a href='" . base_url("edom") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>
            </div>
        </div>
    </div>
</div>