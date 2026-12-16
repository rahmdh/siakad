<h2>Buat VA Mahasiswa</h2>
<form method="post" action="<?= site_url('btn_va/create') ?>">
    <label>NIM:</label><br>
    <input type="text" name="nim" required><br><br>

    <label>Jenis Tagihan (1=UKT, 2=HUTANG):</label><br>
    <input type="number" name="jenis_id" required><br><br>

    <label>Kode Periode:</label><br>
    <input type="text" name="kode_periode" required><br><br>

    <label>Periode Buat:</label><br>
    <input type="text" name="periode_buat" required><br><br>

    <!-- <label>Nominal (Rp):</label><br>
    <input type="number" name="amount" required><br><br> -->

    <label>Deskripsi:</label><br>
    <input type="text" name="description"><br><br>

    <button type="submit">Buat VA</button>
</form>
