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
                    <a href="<?= base_url('assets/format-kip.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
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
                            Ada <span id='kip_status'></span> status KIP salah format.<br></div>";

                    echo "<table border='1' cellpadding='11'>
                            <tr>
                                <th colspan='11'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>KIP</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $nim_kosong = 0;
                    $kip_salah = 0;

                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $status_kip = $row['B'];

                        if ($nim == ""  && $status_kip == "")
                            continue;

                        if ($numrow > 1) {
                            $cek_nim = $this->M_Mahasiswa->getByNimNew($nim);
                            $nim_td = (!empty($nim) and !empty($cek_nim)) ? "" : " style='background: #E07171;'";
                            $status_kip_td = (!empty($status_kip) and ($status_kip == 'y' or $status_kip == 'n')) ? "" : " style='background: #E07171;'";

                            if ($nim == "" && $status_kip == "") {
                                $kosong++;
                            }
                            if (empty($cek_nim)) :
                                $nim_kosong++;
                            endif;
                            if ($status_kip != 'y' and $status_kip != 'n') :
                                $kip_salah++;
                            endif;

                            if ($nim == "" or $status_kip == "" or empty($cek_nim) or ($status_kip != 'y' and $status_kip != 'n')) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td" . $nim_td . ">" . $nama = isset($cek_nim) ? $cek_nim['nama'] : '' . "</td>";
                            echo "<td" . $status_kip_td . ">" . $status_kip . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";
                        }
                        $numrow++;
                    }

                    echo "</table>";

                    if ($kosong > 0 or $nim_kosong > 0 or $kip_salah > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nim_kosong").html('<?php echo $nim_kosong; ?>');
                                $("#kip_status").html('<?php echo $kip_salah; ?>');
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