<h2>Laporan Pembayaran VA</h2>
<form method="post" action="<?= site_url('btn_va/report_va') ?>">
    <label>Tanggal Mulai:</label><br>
    <input type="date" name="startDate" required><br><br>

    <label>Tanggal Akhir:</label><br>
    <input type="date" name="endDate" required><br><br>

    <button type="submit">Tampilkan Report</button>
</form>
