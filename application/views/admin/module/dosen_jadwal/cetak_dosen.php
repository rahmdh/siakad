<body onload="window.print()">
    <!-- <body > -->
    <!-- <a target="_blank" href="cetak/cetak_absen_kosong/" class="btn btn-primary">Cetak Absen</a> -->
</body>
<style type="text/css">
    body {
        font-family: sans-serif;
        font-size: 14px;
    }

    th {
        padding: 5px;
        font-weight: bold;
        font-size: 12px;
    }

    td {
        font-size: 12px;
        padding: 3px;
    }

    h2 {
        text-align: left;
        margin-bottom: 13px;
    }

    .potong {
        page-break-after: always;
    }
</style>

<h3 align="center">Daftar Hadir dan Batas Kuliah Dosen STAIN Sultan Abdurrahman</h3>
<h3 align="center">Tahun Ajaran. <?= $periode['keterangan'] ?></h3>

<hr>
<table border="0" style="border-collapse: collapse;width: 100%;margin-top:20px;">
    <tr>
        <td style="width: 100px;">Nama</td>
        <td align="left">: <?= $dosen['nama']; ?></td>
        <td style="width: 100px;">Mata Kuliah</td>
        <td align="left">: <?= $mk['nama_mk']; ?></td>
    </tr>

    <tr>
        <td style="width: 100px;">Prodi</td>
        <td align="left">: <?= $prodi['nama_prodi']; ?></td>
        <td style="width: 100px;">Jumlah SKS</td>
        <td align="left">: <?= $mk['total_sks']; ?> SKS</td>
    </tr>
    <tr>
        <td style="width: 100px;">Periode</td>
        <td align="left">: <?= $periode['semester']; ?></td>
        <td style="width: 100px;">Kode MK</td>
        <td align="left">: <?= $mk['kode_mk']; ?></td>
    </tr>
</table>

<br>
<table border="1" style="border-collapse: collapse;width: 100%;">

    <tr>
        <th width="10">NO</th>
        <th>Tanggal</th>
        <th>Materi</th>
        <th>Metode</th>

        <th width="100" height="50">Tanda Tangan</th>
    </tr>

    <?php
    for ($i = 1; $i <= 16; $i++) { ?>
        <tr style="height:50px">
            <td><?= $i; ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    <?php } ?>
</table>