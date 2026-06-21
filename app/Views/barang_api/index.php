<h2>Web Service Client - Data Barang API</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama Produk</th>
        <th>Harga</th>
        <th>Stok</th>
    </tr>

    <?php foreach($data as $item): ?>
    <tr>
        <td><?= $item['id'] ?></td>
        <td><?= $item['title'] ?></td>
        <td><?= $item['price'] ?></td>
        <td><?= $item['stock'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>