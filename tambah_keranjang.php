<?php
session_start();
include "../config/db.php";

$b = $_POST['barcode'];
$q = mysqli_query($conn,"SELECT * FROM produk WHERE barcode='$b'");
$p = mysqli_fetch_array($q);

$_SESSION['cart'][] = [
    'id' => $p['id'],
    'nama' => $p['nama'],
    'harga' => $p['harga']
];

header("Location: ../pages/transaksi.php");
