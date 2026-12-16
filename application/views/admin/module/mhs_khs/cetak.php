<html>

<head>
    <title>Cetak Laporan KHS Mahasiswa</title>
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
            <p class="navbar-brand">Cetak Laporan KHS Mahasiswa</p>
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
                width: 20%;
                margin-right: 15%;
            }

            .table-name {
                width: 70%;
            }

            .batas {
                width: 70%;
                margin: auto;
                font-style: italic;
                font-size: 14px;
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
                width: 35%;
                margin-right: 0%;
            }

            .table-name {
                width: 100%;
            }

            .batas {
                width: 100%;
                margin: auto;
                font-style: italic;
                font-size: 12px;
            }
        }
    </style>
    <table align="center" class="table-name">
        <tr>
            <td align="center" colspan="8" style="font-size: 16px;">
                <strong>KARTU HASIL STUDI (KHS)</strong>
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
            <td align="left" colspan="2"><strong>Periode</strong></td>
            <td align="left" colspan="2"><strong>:</strong> <?= $periode['keterangan']; ?></td>
        </tr>
        <tr>
            <td align="left" colspan="2"><strong>Semester</strong></td>
            <td align="left" colspan="2"><strong>:</strong> <?= $semester_ke ?></td>
        </tr>
    </table>

    <br>


    <table class="table table-bordereds" border="1|0" align="center">
        <thead>
            <tr class="info">
                <th rowspan="2" style="vertical-align:middle;">No.</th>
                <th rowspan="2" style="vertical-align:middle;">Matakuliah</th>
                <th rowspan="2" style="vertical-align:middle;">Dosen Pengampu</th>
                <th rowspan="2" style="vertical-align:middle;">SKS</th>
                <th colspan="3" style="text-align: center;">Nilai</th>
                <th rowspan="2" style="vertical-align:middle; text-align: center;">SKS * Indeks</th>
            </tr>
            <tr class="info">
                <th style="vertical-align:middle; text-align: center;">Angka</th>
                <th style="vertical-align:middle; text-align: center;">Huruf</th>
                <th style="vertical-align:middle; text-align: center;">Indeks</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($khs as $row) : ?>

                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $row['kode_mk'] . ' - ' . $row['nama_mk'] . ' (Kelas ' . $row['nama_kelas'] . ')'; ?></td>
                    <td><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                    <td><?= $row['total_sks']; ?></td>
                    <td><?= $row['nilai_angka']; ?></td>
                    <td><?= $row['nilai_huruf']; ?></td>
                    <td><?= $row['nilai_indeks']; ?></td>
                    <td><?= $row['nilai_indeks'] * $row['total_sks']; ?></td>
                </tr>

            <?php $no++;
            endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" align="right"><strong>Total SKS</strong></td>
                <td style="text-align:right"><strong><?= $total_sks; ?></strong></td>
                <td colspan="3"></td>
                <td style="text-align:right"><?= $totalMutu; ?></td>
            </tr>
            <tr>
                <td colspan="7" align="right"><strong>IPS ( Indeks Prestasi Semester )</strong></td>
                <th style="text-align:right"><?= $ips; ?></th>
            </tr>
            <tr>
                <td colspan="7" align="right"><strong>IPK ( Indeks Prestasi Kumulatif )</strong></td>
                <th style="text-align:right"><?= $ipk; ?></th>
            </tr>
        </tfoot>


    </table>

    <br>

    <table class="table-sign" width="35%" align="right">
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center">Bintan
                , <?= date_indo(date("Y-m-d")) ?> </td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center">Ka. Subbag Layanan Akademik</td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <!-- <td align="center"> - </td> -->
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center" style="border-bottom: 1px solid #000">
                <strong>Dvi Afriansyah, S.Pd. I</strong>
            </td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center">NIP. 19800428 200501 1 004</td>
            <td></td>
        </tr>
    </table>

</body>

</html>