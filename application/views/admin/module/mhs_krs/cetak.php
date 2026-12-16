<html>

<head>
    <title>Cetak Laporan KRS</title>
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
            <p class="navbar-brand">Cetak Laporan KRS</p>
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
            .table-name {
                width: 70%;
            }

            .table-bordereds {
                border-collapse: collapse;
                width: 70%;
            }

            .table-bordereds td,
            .table-bordereds th {
                border: 1px solid #000 !important;
            }

            .table-sign {
                width: 70%;
                margin-right: 15%;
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
                width: 100%;
                margin-right: 0%;
            }

            .table-name {
                width: 100%;
            }
        }
    </style>

    <table align="center" class="table-name">
        <tr>
            <td align="center" colspan="8" style="font-size: 16px;">
                <strong><u>KARTU RENCANA STUDI (KRS)</u></strong>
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
            <?php
            $semester_ke = $this->M_Mahasiswa->getSemester($mahasiswa['nim'], $periode['semester']);
            ?>
            <td align="left" colspan="2"><strong>:</strong> <?= $semester_ke; ?></td>
        </tr>
    </table>
    <br>
    <table class="table table-bordereds" width="80%" border="1|0" style="border-collapse: collapse;" align="center">
        <tr class="info">
            <th rowspan="2" style="vertical-align:middle;">No</th>
            <th rowspan="2" style="vertical-align:middle;">Kode MK</th>
            <th rowspan="2" style="vertical-align:middle;">Nama MK</th>
            <th rowspan="2" style="vertical-align:middle;">Dosen Pengajar</th>
            <th rowspan="2" style="vertical-align:middle;">SKS</th>
            <th colspan="4" style="text-align: center;">Jadwal Perkuliahan</th>
        </tr>
        <tr class="info">
            <th style="vertical-align:middle;">Kelas</th>
            <th style="vertical-align:middle;">Ruang</th>
            <th style="vertical-align:middle;">Hari</th>
            <th style="vertical-align:middle;">Waktu</th>
        </tr>

        <?php
        $no = 1;
        foreach ($krs as $row) : ?>
            <tr>
                <td align="center"><?= $no; ?></td>
                <td align="center"><?= $row['kode_mk']; ?></td>
                <td align="left"><?= $row['nama_mk']; ?></td>
                <td align="left"><?= $row['nama_dosen'] . ' (' . $row['nidn'] . ')'; ?></td>
                <td align="center"><?= $row['total_sks']; ?></td>
                <td align="center"><?= $row['nama_kelas']; ?></td>
                <td align="center"><?= $row['nama_ruang']; ?></td>
                <td align="center"><?= hari($row['hari']); ?></td>
                <td align="center"><?= substr($row['start'], 0, -3) . ' - ' . substr($row['end'], 0, -3); ?></td>
            </tr>

        <?php
            $no++;
        endforeach; ?>

        <tr>
            <td colspan="4" align="right"><strong>Jumlah</strong></td>
            <td align="center"><?= $total_sks['total_sks']; ?></td>
            <td colspan="4"></td>
        </tr>
    </table>
    <br />
    <table class="table-sign" align="right">
        <tr>
            <td width="35%" align="center" colspan="3"></td>
            <td width="10%"></td>
            <td width="10%"></td>
            <td width="10%"></td>
            <td align="center" width="35%" colspan="2">Bintan
                , <?= date_indo(date("Y-m-d")) ?> </td>
        </tr>
        <tr>
            <td align="center" colspan="3">Mahasiswa</td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center" colspan="2">Pembimbing Akademik</td>
        </tr>

        <tr>
            <td align="center" colspan="3"></td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td></td>
            <td></td>
            <td align="center"></td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td></td>
            <td></td>
            <td align="center"></td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td></td>
            <td></td>
            <td align="center"></td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>

            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td></td>
            <td></td>
            <td>&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td align="center" style="border-bottom: 1px solid #000" colspan="3">
                <strong><?= $mahasiswa['nama']; ?></strong>
            </td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center" style="border-bottom: 1px solid #000" colspan="2">
                <strong><?= $pa['nama_dosen']; ?></strong>
            </td>
        </tr>
        <tr>
            <td align="center" colspan="3">NIM. <?= $mahasiswa['nim']; ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td align="center" colspan="2"><?= $pa['nidn']; ?></td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td align="center" colspan="3">Ka. Subbag Akademik dan kemahasiswaan</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td align="center" style="border-bottom: 1px solid #000" colspan="3">
                <strong>Dvi Afriansyah, S.Pd. I</strong>
            </td>
            <td align="center" colspan="2"></td>
        </tr>
        <tr>
            <td colspan="3"></td>
            <td align="center" colspan="3">NIP. 19800428 200501 1 004</td>
            <td align="center" colspan="2"></td>
        </tr>
        <tr>
            <td colspan="3">&nbsp;</td>
            <td colspan="3">&nbsp;</td>
            <td colspan="2">&nbsp;</td>
        </tr>
    </table>
</body>

</html>