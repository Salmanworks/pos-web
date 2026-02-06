<?php
include __DIR__.'/../middleware/auth.php';
include __DIR__.'/../config/db.php';
$data = mysqli_query($conn,"SELECT * FROM produk");
?>

<h3>Produk</h3>

<form action="../process/simpan_produk.php" method="POST">
  <input name="nama" placeholder="Nama">
  <input name="harga" placeholder="Harga">
  <input name="stok" placeholder="Stok">
  <button>Simpan</button>
</form>

<table border="1">
<tr><th>Nama</th><th>Harga</th><th>Stok</th></tr>
<?php while($p=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $p['nama'] ?></td>
<td><?= $p['harga'] ?></td>
<td><?= $p['stok'] ?></td>
</tr>
<?php endwhile ?>
</table>
