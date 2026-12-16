<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status VA BTN</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h4>Cek Status Virtual Account BTN</h4>
    <form method="post" action="<?= site_url('btn_va/check_result') ?>" class="mb-4">
        <div class="form-group">
            <label>No VA (Virtual Account)</label>
            <input type="text" name="va_no" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Trx ID</label>
            <input type="text" name="trx_id" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Cek Status</button>
    </form>

    <?php if (isset($result)): ?>
        <h5>Hasil:</h5>
        <?php if (isset($result['virtualAccountData'])): ?>
            <table class="table table-bordered">
                <tr><th>TRX_ID</th><td><?= $result['virtualAccountData']['trxId'] ?></td></tr>
                <tr><th>VA</th><td><?= $result['virtualAccountData']['virtualAccountNo'] ?></td></tr>
                <tr><th>Nama</th><td><?= $result['virtualAccountData']['virtualAccountName'] ?></td></tr>
                <tr><th>Nominal</th><td>Rp<?= number_format($result['virtualAccountData']['totalAmount']['value'], 0, ',', '.') ?></td></tr>
                <tr><th>Expired</th><td><?= $result['virtualAccountData']['expiredDate'] ?></td></tr>
                <tr><th>Status</th>
                    <td><?= empty($result['virtualAccountData']['additionalInfo']['paymentDate']) ? 'Belum dibayar' : 'Sudah dibayar' ?></td>
                </tr>
            </table>
        <?php else: ?>
            <div class="alert alert-danger">
                Gagal mengambil data VA dari BTN.<br>
                <strong><?= $result['responseMessage'] ?? 'Tidak diketahui' ?></strong>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

</body>
</html>
