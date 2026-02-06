<?php
include __DIR__.'/../middleware/auth.php';
include __DIR__.'/../config/db.php';
$data = mysqli_query($conn,"SELECT * FROM transaksi ORDER BY tanggal DESC");
?>

<h3>Laporan</h3>
<table border="1">
<tr><th>Tanggal</th><th>Total</th></tr>
<?php while($t=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $t['tanggal'] ?></td>
<td><?= number_format($t['total']) ?></td>
</tr>
<?php endwhile ?>
</table>
