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
        $("#salah").hide();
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

                <form method="post" action="<?= base_url('mahasiswa/import_form'); ?>" enctype="multipart/form-data">
                    <a href="<?= base_url('assets/format-mahasiswa.xlsx'); ?>">Download Format</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('assets/data-kecamatan.xlsx'); ?>">Download Data Kecamatan</a> &nbsp;|&nbsp;
                    <a href="<?= base_url('mahasiswa') ?>">Kembali</a>
                    <br><br>

                    <input type="file" name="file" accept=".xlsx">
                    <button type="submit" name="preview">Preview</button>
                </form>
                <hr>

                <?php
                if (isset($_POST['preview'])) { // Jika user menekan tombol Preview pada form
                    if (isset($upload_error)) { // Jika proses upload gagal
                        echo "<div style='color: red;'>" . $upload_error . "</div>"; // Muncul pesan error upload
                        die; // stop skrip
                    }

                    // Buat sebuah tag form untuk proses import data ke database
                    echo "<form method='post' action='" . base_url("mahasiswa/import_action") . "'>";

                    // Buat sebuah div untuk alert validasi kosong
                    echo "<div style='color: red;' id='kosong'>
		Semua data belum diisi, Ada <span id='jumlah_kosong'></span> data yang salah atau belum diisi.
		</div>";

                    echo "<div style='color: red;' id='salah'>
		Ada <span id='jumlah_salah'></span> data yang kodenya tidak sesuai.
		</div>";

                    echo "
                    <div class='table-responsive'>
                    <table id='basic-datatables' class='display table table-striped table-hover'>
		
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>NIK</th>
                <th>Agama</th>
                <th>NISN</th>
                <th>Jalur Pendaftaran</th>
                <th>NPWP</th>
                <th>Kewarganegaraan</th>
                <th>Jenis Pendaftaran</th>
                <th>Tgl Masuk Kuliah</th>
                <th>Mulai semester</th>
                <th>Jalan</th>
                <th>RT</th>
                <th>RW</th>
                <th>Nama Dusun</th>
                <th>Kelurahan</th>
                <th>Kecamatan</th>
                <th>Kode Pos</th>
                <th>Jenis Tinggal</th>
                <th>Alat Transportasi</th>
                <th>Telp Rumah</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Terima KPS</th>
                <th>No KPS</th>
                <th>NIK Ayah</th>
                <th>Nama Ayah</th>
                <th>Tgl Lahir Ayah</th>
                <th>Pendidikan Ayah</th>
                <th>Pekerjaan Ayah</th>
                <th>Penghasilan Ayah</th>
                <th>NIK Ibu</th>
                <th>Nama Ibu</th>
                <th>Tanggal Lahir Ibu</th>
                <th>Pendidikan Ibu</th>
                <th>Pekerjaan Ibu</th>
                <th>Penghasilan Ibu</th>
                <th>Nama Wali</th>
                <th>Tanggal Lahir wali</th>
                <th>Pendidikan Wali</th>
                <th>Pekerjaan Wali</th>
                <th>Penghasilan Wali</th>
                <th>Kode Prodi</th>
                <th>Jenis Pembiayaan</th>
                <th>Jenis Beasiswa</th>
                <th>Jumlah Biaya Masuk</th>
                <th>SKS Diakui</th>
                <th>Asal Perguruan Tinggi</th>
                <th>Asal Program Studi</th>
                <th>Asal Sekolah</th>
                <th>Alamat Sekolah</th>
                <th>Kecamatan Sekolah</th>
                <th>Kontak Sekolah</th>
                <th>Jenis Sekolah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>";

                    $numrow = 1;
                    $kosong = 0;
                    $salah = 0;

                    // Lakukan perulangan dari data yang ada di excel
                    // $sheet adalah variabel yang dikirim dari controller
                    foreach ($sheet as $row) {
                        $nim = $row['A'];
                        $nama = $row['B'];
                        $tmpt_lahir = $row['C'];
                        $tgl_lahir = $row['D'];
                        $jenis_kelamin = $row['E'];
                        $nik = $row['F'];
                        $agama = $row['G'];
                        $nisn = $row['H'];
                        $jalur_pendaftaran = $row['I'];
                        $npwp = $row['J'];
                        $kewarganegaraan = $row['K'];
                        $jenis_pendaftaran = $row['L'];
                        $tgl_masuk_kuliah = $row['M'];
                        $mulai_semester = $row['N'];
                        $jalan = $row['O'];
                        $rt = $row['P'];
                        $rw = $row['Q'];
                        $nama_dusun = $row['R'];
                        $kelurahan = $row['S'];
                        $kecamatan = $row['T'];
                        $kode_pos = $row['U'];
                        $jenis_tinggal = $row['V'];
                        $alat_transportasi = $row['W'];
                        $telp_rumah = $row['X'];
                        $no_hp = $row['Y'];
                        $email = $row['Z'];
                        $kps = $row['AA'];
                        $no_kps = $row['AB'];
                        $ayah_nik = $row['AC'];
                        $ayah_nama = $row['AD'];
                        $ayah_tgl_lahir = $row['AE'];
                        $ayah_pendidikan = $row['AF'];
                        $ayah_pekerjaan = $row['AG'];
                        $ayah_penghasilan = $row['AH'];
                        $ibu_nik = $row['AI'];
                        $ibu_nama = $row['AJ'];
                        $ibu_tgl_lahir = $row['AK'];
                        $ibu_pendidikan = $row['AL'];
                        $ibu_pekerjaan = $row['AM'];
                        $ibu_penghasilan = $row['AN'];
                        $wali_nama = $row['AO'];
                        $wali_tgl_lahir = $row['AP'];
                        $wali_pendidikan = $row['AQ'];
                        $wali_pekerjaan = $row['AR'];
                        $wali_penghasilan = $row['AS'];
                        $kode_prodi = $row['AT'];
                        $jenis_pembiayaan = $row['AU'];
                        $jenis_beasiswa = $row['BE'];
                        $jumlah_biaya_masuk = $row['AV'];
                        $sks_diakui = $row['AW'];
                        $asal_pt = $row['AX'];
                        $asal_prodi = $row['AY'];
                        $sekolah_nama = $row['AZ'];
                        $sekolah_alamat = $row['BA'];
                        $sekolah_kecamatan = $row['BB'];
                        $sekolah_kontak = $row['BC'];
                        $sekolah_jenis = $row['BD'];

                        // Cek jika semua data tidak diisi
                        if ($nama == "" && $nim == "" && $tmpt_lahir == "" && $tgl_lahir == "")
                            continue;

                        if ($numrow > 1) {
                            $nim_td = '';
                            $nama_td = '';
                            $tmpt_lahir_td = '';
                            $tgl_lahir_td = '';
                            $jenis_kelamin_td = '';
                            $nik_td = '';
                            $agama_td = '';
                            $nisn_td = '';
                            $jalur_pendaftaran_td = '';
                            $npwp_td = '';
                            $kewarganegaraan_td = '';
                            $jenis_pendaftaran_td = '';
                            $tgl_masuk_kuliah_td = '';
                            $mulai_semester_td = '';
                            $jalan_td = '';
                            $rt_td = '';
                            $rw_td = '';
                            $nama_dusun_td = '';
                            $kelurahan_td = '';
                            $kecamatan_td = '';
                            $kode_pos_td = '';
                            $jenis_tinggal_td = '';
                            $alat_transportasi_td = '';
                            $telp_rumah_td = '';
                            $no_hp_td = '';
                            $email_td = '';
                            $kps_td = '';
                            $no_kps_td = '';
                            $ayah_nik_td = '';
                            $ayah_nama_td = '';
                            $ayah_tgl_lahir_td = '';
                            $ayah_pendidikan_td = '';
                            $ayah_pekerjaan_td = '';
                            $ayah_penghasilan_td = '';
                            $ibu_nik_td = '';
                            $ibu_nama_td = '';
                            $ibu_tgl_lahir_td = '';
                            $ibu_pendidikan_td = '';
                            $ibu_pekerjaan_td = '';
                            $ibu_penghasilan_td = '';
                            $wali_nama_td = '';
                            $wali_tgl_lahir_td = '';
                            $wali_pendidikan_td = '';
                            $wali_pekerjaan_td = '';
                            $wali_penghasilan_td = '';
                            $kode_prodi_td = '';
                            $jenis_pembiayaan_td = '';
                            $jenis_beasiswa_td = '';
                            $jumlah_biaya_masuk_td = '';
                            $sks_diakui_td = '';
                            $asal_pt_td = '';
                            $asal_prodi_td = '';
                            $sekolah_nama_td = '';
                            $sekolah_alamat_td = '';
                            $sekolah_kecamatan_td = '';
                            $sekolah_kontak_td = '';
                            $sekolah_jenis_td = '';
                            $status = 'ok';
                            $status_td = '';

                            $cek_jenis_tinggal = "";
                            $cek_jalur_pendaftaran = "";
                            $cek_alat_transportasi = "";
                            $no_kps_td = "";
                            $cek_ayah_pendidikan = "";
                            $cek_ayah_pekerjaan = "";
                            $cek_ayah_penghasilan = "";
                            $cek_ibu_pendidikan = "";
                            $cek_ibu_pekerjaan = "";
                            $cek_ibu_penghasilan = "";
                            $cek_wali_pendidikan = "";
                            $cek_wali_pekerjaan = "";
                            $cek_wali_penghasilan = "";
                            $cek_jenis_pembiayaan = "";
                            $cek_jenis_beasiswa = "";
                            $cek_sekolah_kecamatan = "";
                            $cek_sekolah_jenis = "";
                            $cek_kecamatan = "";
                            $sks_diakui_td = "";
                            $asal_pt_td = "";
                            $asal_prodi_td = "";

                            $cek_nim = $this->db->query('select * from mahasiswa_histori where nim = ' . $nim)->num_rows();
                            $cek_agama = $this->db->query('select * from agama where id = ' . $agama)->num_rows();
                            $cek_jenis_pendaftaran = $this->db->query('select * from jenis_pendaftaran where id = ' . $jenis_pendaftaran)->num_rows();
                            $cek_kode_prodi = $this->db->query('select * from prodi where kode_prodi = ' . $kode_prodi)->num_rows();

                            $nim_td = (!empty($nim) and $cek_nim == 0) ? "" : " style='background: #E07171;'";
                            $nama_td = (!empty($nama)) ? "" : " style='background: #E07171;'";
                            $tmpt_lahir_td = (!empty($tmpt_lahir)) ? "" : " style='background: #E07171;'";
                            $tgl_lahir_td = (!empty($tgl_lahir)) ? "" : " style='background: #E07171;'";
                            $jenis_kelamin_td = (!empty($jenis_kelamin) and ($jenis_kelamin == 'L' or $jenis_kelamin == 'P')) ? "" : " style='background: #E07171;'";
                            $nik_td = (!empty($nik)) ? "" : " style='background: #E07171;'";
                            $agama_td = (!empty($agama) and $cek_agama == 1) ? "" : " style='background: #E07171;'";
                            $kewarganegaraan_td = (!empty($kewarganegaraan)) ? "" : " style='background: #E07171;'";
                            $jenis_pendaftaran_td = (!empty($jenis_pendaftaran) and $cek_jenis_pendaftaran == 1) ? "" : " style='background: #E07171;'";
                            $tgl_masuk_kuliah_td = (!empty($tgl_masuk_kuliah)) ? "" : " style='background: #E07171;'";
                            $mulai_semester_td = (!empty($mulai_semester)) ? "" : " style='background: #E07171;'";
                            // $kelurahan_td = (!empty($kelurahan)) ? "" : " style='background: #E07171;'";
                            $kps_td = ($kps == '0' or $kps == '1') ? "" : " style='background: #E07171;'";
                            $ibu_nama_td = (!empty($ibu_nama)) ? "" : " style='background: #E07171;'";
                            $kode_prodi_td = (!empty($kode_prodi)) ? "" : " style='background: #E07171;'";
                            // $sekolah_nama_td = (!empty($sekolah_nama)) ? "" : " style='background: #E07171;'";
                            // $sekolah_alamat_td = (!empty($sekolah_alamat)) ? "" : " style='background: #E07171;'";
                            $jumlah_biaya_masuk_td = (!empty($jumlah_biaya_masuk)) ? "" : " style='background: #E07171;'";

                            if (!empty($kecamatan)) :
                                $cek_kecamatan = $this->db->query('select * from data_wilayah where id_wil = "' . $kecamatan . '"')->num_rows();
                                $kecamatan_td = (!empty($kecamatan) and $cek_kecamatan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($sekolah_kecamatan)) {
                                $cek_sekolah_kecamatan = $this->db->query('select * from data_wilayah where id_wil = "' . $sekolah_kecamatan . '"')->num_rows();
                                $sekolah_kecamatan_td = (!empty($sekolah_kecamatan) and $cek_sekolah_kecamatan == 1) ? "" : " style='background: #E07171;'";
                            }

                            if (!empty($sekolah_jenis)) {
                                $cek_sekolah_jenis = $this->db->query('select * from jenis_sekolah where id = ' . $sekolah_jenis)->row_array();
                                $sekolah_jenis_td = (!empty($sekolah_jenis) and !empty($cek_sekolah_jenis)) ? "" : " style='background: #E07171;'";
                            }

                            if (!empty($jenis_tinggal)) :
                                $cek_jenis_tinggal = $this->db->query('select * from jenis_tinggal where id = ' . $jenis_tinggal)->num_rows();

                                $jenis_tinggal_td = ($cek_jenis_tinggal == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            // if (!empty($jalur_pendaftaran)) :
                            $cek_jalur_pendaftaran = $this->db->query('select * from jalur_pendaftaran where id = "' . $jalur_pendaftaran . '" and status = "on"')->num_rows();
                            $jalur_pendaftaran_td = ((!empty($jalur_pendaftaran)) and ($cek_jalur_pendaftaran == 1)) ? "" : " style='background: #E07171;'";
                            // endif;

                            if (!empty($alat_transportasi)) :
                                $cek_alat_transportasi = $this->db->query('select * from alat_transportasi where id = ' . $alat_transportasi)->num_rows();

                                $alat_transportasi_td = ($cek_alat_transportasi == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($kps) and $kps == 1) :
                                $no_kps_td = (!empty($no_kps)) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ayah_pendidikan)) :
                                $cek_ayah_pendidikan = $this->db->query('select * from pendidikan where id = ' . $ayah_pendidikan)->num_rows();

                                $ayah_pendidikan_td = ($cek_ayah_pendidikan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ayah_pekerjaan)) :
                                $cek_ayah_pekerjaan = $this->db->query('select * from pekerjaan where id = ' . $ayah_pekerjaan)->num_rows();

                                $ayah_pekerjaan_td = ($cek_ayah_pekerjaan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ayah_penghasilan)) :
                                $cek_ayah_penghasilan = $this->db->query('select * from penghasilan where id = "' . $ayah_penghasilan . '" and status = "on"')->num_rows();

                                $ayah_penghasilan_td = ($cek_ayah_penghasilan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ibu_pendidikan)) :
                                $cek_ibu_pendidikan = $this->db->query('select * from pendidikan where id = ' . $ibu_pendidikan)->num_rows();

                                $ibu_pendidikan_td = ($cek_ibu_pendidikan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ibu_pekerjaan)) :
                                $cek_ibu_pekerjaan = $this->db->query('select * from pekerjaan where id = ' . $ibu_pekerjaan)->num_rows();

                                $ibu_pekerjaan_td = ($cek_ibu_pekerjaan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($ibu_penghasilan)) :
                                $cek_ibu_penghasilan = $this->db->query('select * from penghasilan where id = "' . $ibu_penghasilan . '" and status = "on"')->num_rows();

                                $ibu_penghasilan_td = ($cek_ibu_penghasilan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($wali_pendidikan)) :
                                $cek_wali_pendidikan = $this->db->query('select * from pendidikan where id = ' . $wali_pendidikan)->num_rows();

                                $wali_pendidikan_td = ($cek_wali_pendidikan == 1) ? "" : " style='background: #E07171;'";
                            endif;
                            if (!empty($wali_pekerjaan)) :
                                $cek_wali_pekerjaan = $this->db->query('select * from pekerjaan where id = ' . $wali_pekerjaan)->num_rows();

                                $wali_pekerjaan_td = ($cek_wali_pekerjaan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if (!empty($wali_penghasilan)) :
                                $cek_wali_penghasilan = $this->db->query('select * from penghasilan where id = "' . $wali_penghasilan . '" and status = "on"')->num_rows();

                                $wali_penghasilan_td = ($cek_wali_penghasilan == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            $cek_jenis_pembiayaan = $this->db->query('select * from jenis_pembiayaan where id = ' . $jenis_pembiayaan)->num_rows();

                            $jenis_pembiayaan_td = ((!empty($jenis_pembiayaan)) and $cek_jenis_pembiayaan == 1) ? "" : " style='background: #E07171;'";

                            if ($jenis_pembiayaan == 3) :
                                if (!empty($jenis_beasiswa)) :
                                    $cek_jenis_beasiswa = $this->db->query('select * from jenis_beasiswa where id = ' . $jenis_beasiswa)->num_rows();
                                else :
                                    $cek_jenis_beasiswa = 0;
                                endif;

                                $jenis_beasiswa_td = ((!empty($jenis_beasiswa)) and $cek_jenis_beasiswa == 1) ? "" : " style='background: #E07171;'";
                            endif;

                            if ($jenis_pendaftaran == 2) :
                                $sks_diakui_td = (!empty($sks_diakui)) ? "" : " style='background: #E07171;'";
                                $asal_pt_td = (!empty($asal_pt)) ? "" : " style='background: #E07171;'";
                                $asal_prodi_td = (!empty($asal_prodi)) ? "" : " style='background: #E07171;'";

                                if (empty($sks_diakui)  or empty($asal_pt)  or empty($asal_prodi)) {
                                    $kosong++;
                                    $status = "error";
                                    $status_td = " style='background: #E07171;'";
                                }
                            endif;

                            if (
                                $nim == "" or $nama == "" or $tmpt_lahir == "" or $tgl_lahir == "" or $jenis_kelamin == "" or $nik == "" or $agama == "" or $kewarganegaraan == "" or $jenis_pendaftaran == "" or $tgl_masuk_kuliah == "" or $mulai_semester == ""
                                // or $kelurahan == "" or $kecamatan == "" 
                                or ($kps != "0" and $kps != "1") or $ibu_nama == "" or $kode_prodi == "" or $jumlah_biaya_masuk == "" or $jenis_pembiayaan == ""
                                // or $sekolah_nama == "" or $sekolah_kecamatan == "" or $sekolah_alamat == "" or $sekolah_jenis == ""
                            ) {
                                $kosong++;
                                $status = "error";
                                $status_td = " style='background: #E07171;'";
                            }

                            if (isset($nama) and isset($nik) and isset($ibu_nama)) :
                                $cek = $this->db->query("SELECT * FROM `mahasiswa` WHERE nik = '$nik' OR (nama='$nama' AND ibu_nama='$ibu_nama')")->num_rows();
                                if ($cek >= 1) {
                                    $salah++;
                                    $status = "error";
                                    $nama_td = " style='background: #E07171;'";
                                    $nik_td = " style='background: #E07171;'";
                                    $ibu_nama_td = " style='background: #E07171;'";
                                    $status_td = " style='background: #E07171;'";
                                }
                            endif;

                            if ($cek_jenis_tinggal == "0" || $cek_jalur_pendaftaran == "0" || $cek_alat_transportasi == "0" || $no_kps_td == "0" || $cek_ayah_pendidikan == "0" || $cek_ayah_pekerjaan == "0" || $cek_ayah_penghasilan == "0" || $cek_ibu_pendidikan == "0" || $cek_ibu_pekerjaan == "0" || $cek_ibu_penghasilan == "0" || $cek_wali_pendidikan == "0" || $cek_wali_pekerjaan == "0" || $cek_wali_penghasilan == "0" || $cek_jenis_pembiayaan == "0" || $sks_diakui_td == "0" || $asal_pt_td == "0" || $asal_prodi_td == "0" || $cek_agama == 0 || $cek_jenis_pendaftaran == 0 || $cek_kecamatan == 0 || $cek_sekolah_kecamatan == 0 || $cek_sekolah_jenis == 0 || $cek_kode_prodi == 0 || ($jenis_kelamin != 'L' and $jenis_kelamin != 'P') || ($kps != '1' and $kps != '0') or $cek_nim == 1 or $cek_jenis_beasiswa == 0) {
                                $salah++;
                                $status = "error";
                                $status_td = " style='background: #E07171;'";
                            }

                            echo "<tr>";
                            echo "<td" . $nim_td . ">" . $nim . "</td>";
                            echo "<td" . $nama_td . ">" . ucwords(strtolower($nama)) . "</td>";
                            echo "<td" . $tmpt_lahir_td . ">" . $tmpt_lahir . "</td>";
                            echo "<td" . $tgl_lahir_td . ">" . $tgl_lahir . "</td>";
                            echo "<td" . $jenis_kelamin_td . ">" . $jenis_kelamin . "</td>";
                            echo "<td" . $nik_td . ">" . $nik . "</td>";
                            echo "<td" . $agama_td . ">" . $agama . "</td>";
                            echo "<td>" . $nisn . "</td>";
                            echo "<td" . $jalur_pendaftaran_td . ">" . $jalur_pendaftaran . "</td>";
                            echo "<td>" . $npwp . "</td>";
                            echo "<td" . $kewarganegaraan_td . ">" . $kewarganegaraan . "</td>";
                            echo "<td" . $jenis_pendaftaran_td . ">" . $jenis_pendaftaran . "</td>";
                            echo "<td" . $tgl_masuk_kuliah_td . ">" . $tgl_masuk_kuliah . "</td>";
                            echo "<td" . $mulai_semester_td . ">" . $mulai_semester . "</td>";
                            echo "<td>" . $jalan . "</td>";
                            echo "<td>" . $rt . "</td>";
                            echo "<td>" . $rw . "</td>";
                            echo "<td>" . $nama_dusun . "</td>";
                            echo "<td" . $kelurahan_td . ">" . $kelurahan . "</td>";
                            echo "<td" . $kecamatan_td . ">" . $kecamatan . "</td>";
                            echo "<td>" . $kode_pos . "</td>";
                            echo "<td" . $jenis_tinggal_td . ">" . $jenis_tinggal . "</td>";
                            echo "<td" . $alat_transportasi_td . ">" . $alat_transportasi . "</td>";
                            echo "<td>" . $telp_rumah . "</td>";
                            echo "<td>" . $no_hp . "</td>";
                            echo "<td>" . $email . "</td>";
                            echo "<td" . $kps_td . ">" . $kps . "</td>";
                            echo "<td" . $no_kps_td . ">" . $no_kps . "</td>";
                            echo "<td>" . $ayah_nik . "</td>";
                            echo "<td>" . $ayah_nama . "</td>";
                            echo "<td>" . $ayah_tgl_lahir . "</td>";
                            echo "<td" . $ayah_pendidikan_td . ">" . $ayah_pendidikan . "</td>";
                            echo "<td" . $ayah_pekerjaan_td . ">" . $ayah_pekerjaan . "</td>";
                            echo "<td" . $ayah_penghasilan_td . ">" . $ayah_penghasilan . "</td>";
                            echo "<td>" . $ibu_nik . "</td>";
                            echo "<td" . $ibu_nama_td . ">" . $ibu_nama . "</td>";
                            echo "<td>" . $ibu_tgl_lahir . "</td>";
                            echo "<td" . $ibu_pendidikan_td . ">" .  $ibu_pendidikan . "</td>";
                            echo "<td>" . $ibu_pekerjaan . "</td>";
                            echo "<td" . $ibu_penghasilan_td . ">" . $ibu_penghasilan . "</td>";
                            echo "<td>" . $wali_nama . "</td>";
                            echo "<td>" . $wali_tgl_lahir . "</td>";
                            echo "<td" . $wali_pendidikan_td . ">" . $wali_pendidikan . "</td>";
                            echo "<td" . $wali_pekerjaan_td . ">" . $wali_pekerjaan . "</td>";
                            echo "<td" . $wali_penghasilan_td . ">" . $wali_penghasilan . "</td>";
                            echo "<td" . $kode_prodi_td . ">" . $kode_prodi . "</td>";
                            echo "<td" . $jenis_pembiayaan_td . ">" . $jenis_pembiayaan . "</td>";
                            echo "<td" . $jenis_beasiswa_td . ">" . $jenis_beasiswa . "</td>";
                            echo "<td" . $jumlah_biaya_masuk_td . ">" . $jumlah_biaya_masuk . "</td>";
                            echo "<td" . $sks_diakui_td . ">" . $sks_diakui . "</td>";
                            echo "<td" . $asal_pt_td . ">" . $asal_pt . "</td>";
                            echo "<td" . $asal_prodi_td . ">" . $asal_prodi . "</td>";
                            echo "<td" . $sekolah_nama_td . ">" . $sekolah_nama . "</td>";
                            echo "<td" . $sekolah_alamat_td . ">" . $sekolah_alamat . "</td>";
                            echo "<td" . $sekolah_kecamatan_td . ">" . $sekolah_kecamatan . "</td>";
                            echo "<td" . $sekolah_kontak_td . ">" . $sekolah_kontak . "</td>";
                            if ($cek_sekolah_jenis != null) :
                                $sj = $cek_sekolah_jenis['nama'];
                            else :
                                $sj = '';
                            endif;
                            echo "<td" . $sekolah_jenis_td . ">" . $sj . "</td>";
                            echo "<td" . $status_td . ">" . $status . "</td>";
                            echo "</tr>";
                        }

                        $numrow++;
                    }

                    echo "
                    </tbody>
                    </table>
                    </div>";

                    if ($kosong > 0) {
                ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_kosong").html('<?php echo $kosong; ?>');

                                $("#kosong").show();
                            });
                        </script>
                    <?php
                    }

                    if ($salah > 0) {
                    ?>
                        <script>
                            $(document).ready(function() {
                                $("#jumlah_salah").html('<?php echo $salah; ?>');

                                $("#salah").show();
                            });
                        </script>
                    <?php
                    }

                    if ($kosong == 0 and $salah == 0) {
                        echo "<hr>";
                    ?>

                        <button type="submit" name="import" onclick="return confirm('Anda yakin ingin mengunggah file ini?')">Import</button>

                <?php
                        echo "<a href='" . base_url("mahasiswa") . "' style='margin-left:10px;'>Cancel</a>";
                    }

                    echo "</form>";
                }
                ?>


            </div>
        </div>
    </div>
</div>