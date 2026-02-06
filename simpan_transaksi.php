<?php
include __DIR__.'/../config/db.php';

$total = 0;
$tanggal = date('Y-m-d H:i:s');

foreach ($_POST['qty'] as $id=>$qty) {
  if ($qty > 0) {
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT harga FROM produk WHERE id=$id"));
    $total += $p['harga'] * $qty;
  }
}

mysqli_query($conn,"INSERT INTO transaksi VALUES(NULL,'$tanggal','$total')");
$tid = mysqli_insert_id($conn);

foreach ($_POST['qty'] as $id=>$qty) {
  if ($qty > 0) {
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT harga FROM produk WHERE id=$id"));
    $sub = $p['harga'] * $qty;

    mysqli_query($conn,"INSERT INTO transaksi_detail VALUES(NULL,'$tid','$id','$qty','$p[harga]','$sub')");
    mysqli_query($conn,"UPDATE produk SET stok=stok-$qty WHERE id=$id");
  }
}

header("Location: ../pages/transaksi.php");
