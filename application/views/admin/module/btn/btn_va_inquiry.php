<h2>Inquiry VA Mahasiswa</h2>
<form method="post" action="<?= site_url('btn_va/inquiry_va') ?>">
    <label>Customer No:</label><br>
    <input type="text" name="customerNo" required><br><br>

    <label>Virtual Account No:</label><br>
    <input type="text" name="virtualAccountNo" required><br><br>

    <label>Tagihan ID:</label><br>
    <input type="text" name="tagihan_id" required><br><br>

    <button type="submit">Cek VA</button>
</form>
