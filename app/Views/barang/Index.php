<h2>Data Barang Inventory</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Jumlah</th>
        <th>Harga</th>
    </tr>

    <?php if(!empty($barang)): ?>
        <?php foreach($barang as $b): ?>
        <tr>
            <td><?= $b['id']; ?></td>
            <td><?= $b['nama_barang']; ?></td>
            <td><?= $b['kategori']; ?></td>
            <td><?= $b['jumlah']; ?></td>
            <td><?= $b['harga']; ?></td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">Tidak ada data</td>
        </tr>
    <?php endif; ?>

</table>