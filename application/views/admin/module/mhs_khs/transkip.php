<html>

<head>
    <title>Cetak Laporan Ringkasan Hasil Studi (RHS) Mahasiswa</title>
    <!-- <base href="https://v2.siakad.stainkepri.ac.id/"> -->
    <meta http-equiv="content-type" content="text/html;charset=iso-8859-1">

    <script>
        WebFont.load({
            google: {
                "families": ["Lato:300,400,700,900"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ['<?= base_url('assets/admin/'); ?>css/fonts.min.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/admin/'); ?>css/bootstrap.min.css">
    <style>
        body {
            margin: 0 auto;
        }

        body,
        td,
        th {
            font-family: 'Source Sans Pro', sans-serif;
            font-size: 12px;
        }

        th {
            text-align: center;
        }

        .nama_pt {
            font-size: 20px;
            font-weight: bold;
            line-height: 1.1;
            vertical-align: middle;
            text-align: center;
        }

        .info_pt {
            vertical-align: middle;
            text-align: center;
        }

        .kop {
            border-spacing: 0;
            border-collapse: collapse;
            border-bottom-style: double;
        }

        .side {
            width: 8%;
        }

        .img {
            width: 80px;
        }

        @media screen {
            .kop-width {
                width: 70%;
            }
        }

        @media print {
            .kop-width {
                width: 100%;
            }
        }

        @media screen {


            .kop-logo {
                width: 70%;
                margin: 0 auto;
            }

            .kop-logo img {
                width: 100%;
            }

            .custom-kop-html table {
                width: 70% !important;
                text-align: center !important;
            }
        }

        @media print {

            .kop-logo {
                width: 100% !important;
            }

            .kop-logo img {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container">
            <p class="navbar-brand">Cetak Laporan Ringkasan Hasil Studi (RHS) Mahasiswa</p>
            <button type="button" class="btn btn-primary btn-flat navbar-btn navbar-right" onclick="window.print(); return false;"><i class="fa fa-print"></i> Cetak</button>
        </div>
    </nav>
    <table width="70%" align="center" class="kop kop-width">
        <tr>
            <td class="side"></td>
            <td class="img" rowspan="3">
                <img src="https://stainkepri.ac.id/assets/home/assets/img/logo.png" alt="logo" class="logo-default" height="80">
            </td>
            <td colspan="5" class="nama_pt">KEMENTERIAN AGAMA REPUBLIK INDONESIA <br>SEKOLAH TINGGI AGAMA ISLAM NEGERI<br>SULTAN ABDURRAHMAN KEPULAUAN RIAU<br></td>
            <td class="side"></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="5" class="info_pt">Kampus : Jl. Lintas Barat KM. 19 Ceruk Ijuk Kelurahan Toapaya Asri - Bintan</td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="5" class="info_pt"> </td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td colspan="5" style="border-bottom:1px solid black; padding-bottom: 8px;" class="info_pt">Website : www.stainkepri.ac.id Email : stainkepri@kemenag.go.id</td>
            <td></td>
        </tr>
    </table>
    <br />
    <style type="text/css">
        @media screen {
            .table-bordereds {
                border-collapse: collapse;
                width: 70%;
            }

            .table-bordereds td,
            .table-bordereds th {
                border: 1px solid #000 !important;
            }

            .table-sign {
                margin-right: 15%;
                width: 70%;
            }

            .table-set {
                margin-left: 15%;
                width: 70%;
            }

            .table-set td,
            th {
                padding: 5px;
                font-weight: bold;
            }

            .table-name {
                width: 70%;
            }

        }

        @media print {
            @page {
                size: A4 portrait landscape;
            }

            .table-bordereds {
                border-collapse: collapse;
                width: 100%;
            }

            .table-bordereds td,
            .table-bordereds th {
                border: 1px solid #000 !important;
            }

            .table-sign {
                margin-right: 0%;
                width: 100%;
            }

            .table-set {
                margin-left: 0%;
                width: 100%;
            }

            .table-set td,
            th {
                padding: 5px;
                font-weight: bold;
            }

            .table-name {
                width: 100%;
            }

        }
    </style>


    <table align="center" class="table-name">
        <tr>
            <td align="center" colspan="8" style="font-size: 16px;">
                <strong>TRANSKIP NILAI MAHASISWA</strong>
            </td>
        </tr>
        <tr>
            <td colspan="8">&nbsp</td>
        </tr>
        <tr>
            <td align="left" width="20%" colspan="2"><strong>Nama Mahasiswa</strong></td>
            <td align="left" width="30%" colspan="2"><strong>:</strong> <?= $mahasiswa['nama']; ?></td>
            <td align="left" width="20%" colspan="2"><strong>NIM</strong></td>
            <td align="left" colspan="2"><strong>:</strong> <?= $mahasiswa['nim']; ?></td>
        </tr>
        <tr>
            <td align="left" colspan="2"><strong>Program Studi</strong></td>
            <td align="left" colspan="2"><strong>:</strong> <?= $mahasiswa['nama_prodi']; ?></td>

        </tr>
    </table>
    <br>



    <?php
    $semester_akhir = 0;
    foreach ($khssemester as $row) : ?>
        <table class="table table-bordereds mb-4" align="center">
            <tr class="info">
                <td height="20px" colspan="8" style="vertical-align:middle" align="center"><strong>Periode :</strong> <?= $row['keterangan']; ?></td>
            </tr>
            <tr class="info">
                <th rowspan="2" width="5%" style="vertical-align:middle">No</th>
                <th rowspan="2" width="35%" style="vertical-align:middle">Matakuliah</th>
                <th rowspan="2" style="vertical-align:middle">Dosen Pengampu</th>
                <th rowspan="2" width="5%" style="vertical-align:middle">SKS</th>
                <th colspan="3" width="15%">Nilai</th>
                <th rowspan="2" width="10%" style="vertical-align:middle">SKS * Indeks</th>
            </tr>
            <tr class="info">
                <th>Angka</th>
                <th>Huruf</th>
                <th>Indeks</th>
            </tr>

            <?php
            $khs = $this->M_Khs->get($row['nim'], $row['semester']);
            $no = 1;
            foreach ($khs as $row1) : ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row1['kode_mk'] . ' - ' . $row1['nama_mk'] . ' (Kelas ' . $row1['nama_kelas'] . ')'; ?></td>
                    <td><?= $row1['nama_dosen'] . ' (' . $row1['nidn'] . ')'; ?></td>
                    <td><?= $row1['total_sks']; ?></td>
                    <td><?= $row1['nilai_angka']; ?></td>
                    <td><?= $row1['nilai_huruf']; ?></td>
                    <td><?= $row1['nilai_indeks']; ?></td>
                    <td><?= $row1['nilai_indeks'] * $row1['total_sks']; ?></td>
                </tr>
            <?php $no++;
            endforeach; ?>

            <?php
            // $total_sks = $this->M_Krs->total_sks($row['nim'], $row['semester']);
            // $total_sks_keseluruhan = $this->M_Krs->total_sks_keseluruhan($row['nim'], $row['semester']);
            // $totalMutu = $this->M_Khs->getTotalMutu($row['nim'], $row['semester']);
            // $totalMutuKeseluruhan = $this->M_Khs->getTotalMutuKeseluruhan($row['nim'], $row['semester']);

            // $ips = ROUND($totalMutu['total_mutu'] / $total_sks['total_sks'], 2);
            // $ipk = ROUND($totalMutuKeseluruhan['total_mutu'] / $total_sks_keseluruhan['total_sks'], 2);
            $m_ips = $this->M_Data->ips($row['nim'], $row['semester']);

            if (empty($m_ips)) :
                $ips = 0;
                $sks_semester = 0;
            else :
                $ips = ROUND($m_ips['total_mutu'] / $m_ips['total_sks'], 2);
                $sks_semester = $m_ips['total_sks'];
            endif;

            ?>
            <tr>
                <td colspan="3" align="right"><strong>Jumlah</strong></td>
                <td style="text-align:right"><?= $m_ips['total_sks']; ?></td>
                <td colspan="3"></td>
                <td style="text-align:right"><?= $m_ips['total_mutu']; ?></td>
            </tr>
            <tr>
                <td colspan="7" align="right"><strong>IPS ( Indeks Prestasi Semester )</strong></td>
                <th style="text-align:right"><?= $ips; ?></th>
            </tr>

        </table>
    <?php
        $semester_akhir = $row['semester'];
    endforeach; ?>


    <?php
    // $total_sks_keseluruhan = $this->M_Krs->total_sks_keseluruhan($mahasiswa['nim'], $semester_akhir);
    // $totalMutuKeseluruhan = $this->M_Khs->getTotalMutuKeseluruhan($mahasiswa['nim'], $semester_akhir);

    // if (empty($total_sks_keseluruhan['total_sks'])) :
    //     $total_sks_keseluruhan['total_sks'] = 0;
    //     $ipk = 0;
    // else :
    //     $ipk = ROUND($totalMutuKeseluruhan['total_mutu'] / $total_sks_keseluruhan['total_sks'], 2);
    // endif;
    $m_ipk = $this->M_Data->ipk($mahasiswa['nim'], $semester_akhir);

    if (empty($m_ipk)) :
        $ipk = 0;
        $sks_total = 0;
    else :
        $ipk = ROUND($m_ipk['total_mutu'] / $m_ipk['total_sks'], 2);
        $sks_total = $m_ipk['total_sks'];
    endif;
    ?>
    <table class="table-set">
        <tr>
            <td width="30%" colspan="2">Total SKS Diambil</td>
            <td width="15%">: &emsp; <?= $sks_total; ?> SKS</td>
            <td colspan="5"></td>
        </tr>
        <tr>
            <td width="30%" colspan="2">IPK ( Indeks Prestasi Kumulatif )</td>
            <td width="15%">: &emsp; <?= $ipk; ?></td>
            <td colspan="5"></td>
        </tr>
    </table>
    <br />
    <br />
    <table class="table-sign" align="right">
        <tr>
            <td colspan="4"></td>
            <td align="center" width="30%" colspan="4">Bintan
                , <?= date_indo(date("Y-m-d")) ?> </td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td align="center" colspan="4">Ka. Subbag Layanan Akademik</td>
        </tr>
        <tr>
            <!-- <td align="center"> - </td> -->
            <td colspan="4"></td>
            <td colspan="4"></td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td colspan="4">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td align="center" style="border-bottom: 1px solid #000" colspan="4">
                <strong>Dvi Afriansyah, S.Pd. I</strong>
            </td>
        </tr>
        <tr>
            <td colspan="4"></td>
            <td align="center" colspan="4">NIP. 19800428 200501 1 004</td>
        </tr>
    </table>

</body>

</html>