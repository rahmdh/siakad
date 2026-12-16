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

                <form method="post" action="<?= base_url('dosen/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-dosen.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('dosen') ?>">Kembali</a>
                    <br><br>
                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) { // Jika user menekan tombol Preview pada form
                    if (isset($upload_error)) { // Jika proses upload gagal
                        error($upload_error);
                        redirect('dosen/import');
                    }

                    echo "<form method='post' action='" . base_url("dosen/import_action") . "'>";

                    echo "<div style='color: red;' id='kosong'>
                            Ada <span id='jumlah_kosong'></span> data yang belum diisi.<br>
                            Ada <span id='jumlah_nidn_double'></span> no registrasi yang double di excel.<br>
                            Ada <span id='prodi_tdk_ketemu'></span> prodi yang tidak ditemukan.<br>
                            Ada <span id='nidn_ketemu'></span> nidn yang telah ada di siakad.<br>
                            </div><br>";

                    echo "<table border='1' cellpadding='8'>
                            <tr>
                                <th colspan='5'>Preview Data</th>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <th>No Registrasi</th>
                                <th>Jenis Kelamin</th>
                                <th>Home Base</th>
                                <th>Status</th>
                            </tr>";

                    $numrow = 1;
                    $kosong = 0;
                    $double_nidn = 0;
                    $prodi_tdk_ketemu = 0;
                    $nidn_ketemu = 0;
                    $semua_nidn = array();

                    // Lakukan perulangan dari data yang ada di excel
                    // $sheet adalah variabel yang dikirim dari controller
                    foreach ($sheet as $row) {
                        $nama = $row['A'];
                        $nidn = $row['B'];
                        $jk = $row['C'];
                        $homebase = $row['D'];

                        // Cek jika semua data tidak diisi
                        if ($nama == "" && $nidn == "" && $jk == "" && $homebase == "")
                            continue; // Lewat data pada baris ini (masuk ke looping selanjutnya / baris selanjutnya)

                        // Cek $numrow apakah lebih dari 1
                        // Artinya karena baris pertama adalah nama-nama kolom
                        // Jadi dilewat saja, tidak usah diimport
                        if ($numrow > 1) {
                            if (!empty($homebase)) :
                                $cek_prodi = $this->db->query('select * from prodi where kode_prodi = ' . $homebase)->num_rows();
                            endif;
                            if (!empty($nidn)) :
                                $cek_nidn = $this->db->query('select * from dosen where nidn = "' . $nidn . '"')->num_rows();
                            endif;

                            // Validasi apakah semua data telah diisi
                            $nama_td = (!empty($nama)) ? "" : " style='background: #E07171;'";
                            $nidn_td = (!empty($nidn) and $cek_nidn == 0 and !in_array($nidn, $semua_nidn)) ? "" : " style='background: #E07171;'"; // Jika NIS kosong, beri warna merah
                            $jk_td = (!empty($jk)) ? "" : " style='background: #E07171;'";
                            if (isset($homebase)) :
                                $homebase_td = ($cek_prodi == 1) ? "" : " style='background: #E07171;'"; // Jika homebase kosong, beri warna merah
                            else :
                                $homebase_td = '';
                            endif;

                            // Jika salah satu data ada yang kosong
                            if ($nidn == "" or $nama == "" or $jk == "") {
                                $kosong++; // Tambah 1 variabel $kosong
                            }
                            if (isset($homebase) and $cek_prodi == 0) :
                                $prodi_tdk_ketemu++;
                            endif;
                            if (isset($cek_nidn) and $cek_nidn == 1) :
                                $nidn_ketemu++;
                            endif;
                            if (in_array($nidn, $semua_nidn)) :
                                $double_nidn++;
                            endif;

                            if ($nidn == "" or $nama == "" or $jk == "" or (isset($homebase) and $cek_prodi == 0) or $cek_nidn > 0 or in_array($nidn, $semua_nidn)) :
                                $status = "Error";
                            else :
                                $status = "Ok";
                            endif;

                            echo "<tr>";
                            echo "<td" . $nama_td . ">" . ucwords(strtolower($nama)) . "</td>";
                            echo "<td" . $nidn_td . ">" . $nidn . "</td>";
                            echo "<td" . $jk_td . ">" . $jk . "</td>";
                            echo "<td" . $homebase_td . ">" . $homebase . "</td>";
                            echo "<td>" . $status . "</td>";
                            echo "</tr>";

                            if (!empty($nidn)) :
                                array_push($semua_nidn, $nidn);
                            endif;
                        }

                        $cek_nidn = "";
                        $numrow++; // Tambah 1 setiap kali looping
                    }

                    echo "</table>";

                    // Cek apakah variabel kosong lebih dari 0
                    // Jika lebih dari 0, berarti ada data yang masih kosong
                    if ($kosong > 0 or $double_nidn > 0 or $prodi_tdk_ketemu > 0 or $nidn_ketemu > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                // Ubah isi dari tag span dengan id jumlah_kosong dengan isi dari variabel kosong
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');
                                $("#jumlah_nidn_double").html('<?php echo $double_nidn; ?>');
                                $("#prodi_tdk_ketemu").html('<?php echo $prodi_tdk_ketemu; ?>');
                                $("#nidn_ketemu").html('<?php echo $nidn_ketemu; ?>');

                                $("#kosong").show(); // Munculkan alert validasi kosong
                            });
                        </script>

                    <?php
                    } else { // Jika semua data sudah diisi
                        echo "<hr>";

                        // Buat sebuah tombol untuk mengimport data ke database 
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("dosen") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>





            </div>
        </div>
    </div>
</div>