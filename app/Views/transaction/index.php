<!DOCTYPE html>
<html>
<head>
    <title>Checkout Transaksi</title>
</head>
<body>

<h2>Checkout Transaksi</h2>

<form action="<?= base_url('transaction/checkout') ?>" method="post">

    <label>Harga :</label><br>
    <input type="number" name="harga" required><br><br>

    <label>Jumlah :</label><br>
    <input type="number" name="jumlah" required><br><br>

    <label>Voucher :</label><br>
    <input type="text" name="voucher" placeholder="FLASH10 / FLASH15 / MEMBER20"><br><br>

    <button type="submit">Checkout</button>

</form>

</body>
</html>