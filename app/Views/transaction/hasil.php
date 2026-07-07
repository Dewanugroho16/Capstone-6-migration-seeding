<!DOCTYPE html>
<html>
<head>
    <title>Hasil Checkout</title>
</head>
<body>

<h2>Hasil Checkout</h2>

<p>Subtotal : Rp <?= number_format($subtotal,0,',','.') ?></p>
<p>Diskon Voucher : Rp <?= number_format($diskon,0,',','.') ?></p>
<p>PPN (11%) : Rp <?= number_format($ppn,0,',','.') ?></p>
<p>Biaya Admin : Rp <?= number_format($admin,0,',','.') ?></p>

<h3>Grand Total : Rp <?= number_format($grandTotal,0,',','.') ?></h3>

<a href="<?= base_url('transaction') ?>">Kembali</a>

</body>
</html>