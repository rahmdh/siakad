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

<h3 align="center">Daftar Hadir Perkuliahan Mahasiswa/i STAIN Sultan Abdurrahman</h3>
<h3 align="center">Tahun Ajaran. <?= $periode['keterangan']; ?></h3>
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
        <th rowspan="2" width="10">No</th>
        <th rowspan="2">Nama Mahasiswa</th>
        <th rowspan="2">Nim</th>
        <th colspan="16">Pertemuan</th>

        <th rowspan="2">Keterangan</th>
    </tr>
    <tr>
        <th>1</th>
        <th>2</th>
        <th>3</th>
        <th>4</th>
        <th>5</th>
        <th>6</th>
        <th>7</th>
        <th>8</th>
        <th>9</th>
        <th>10</th>
        <th>11</th>
        <th>12</th>
        <th>13</th>
        <th>14</th>
        <th>15</th>
        <th>16</th>
    </tr>
    <?php
    $no = 1;
    $data = $this->M_Nilai->getnilai($jadwal_id, $mk_id, $nama_kelas, $kode_prodi, $semester, $nidn);
    foreach ($data as $row) : ?>
        <tr>
            <td><?= $no; ?></td>
            <td><?= $row['nama_mhs']; ?></td>
            <td><?= $row['nim']; ?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    <?php
        $no++;
    endforeach; ?>

</table>

<div style="margin-top: 20px;">
    <small style="font-weight: 800;">Bagi nama yang tidak terdapat pada daftar hadir, mohon agar tidak diperkenankan masuk ke kelas perkuliahan</small>
</div>