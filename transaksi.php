<?php
include __DIR__.'/../middleware/auth.php';
include __DIR__.'/../config/db.php';
$produk = mysqli_query($conn,"SELECT * FROM produk");
?>

<h3>Transaksi</h3>

<form action="../process/simpan_transaksi.php" method="POST">
<table border="1">
<tr><th>Produk</th><th>Harga</th><th>Qty</th></tr>
<?php while($p=mysqli_fetch_assoc($produk)): ?>
<tr>
<td><?= $p['nama'] ?></td>
<td><?= $p['harga'] ?></td>
<td><input type="number" name="qty[<?= $p['id'] ?>]" min="0"></td>
</tr>
<?php endwhile ?>
</table>
<button>Simpan Transaksi</button>
</form>
