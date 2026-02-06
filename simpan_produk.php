<?php
include "../config/db.php";
mysqli_query($conn,"INSERT INTO produk VALUES(
    NULL,
    '$_POST[barcode]',
    '$_POST[nama]',
    '$_POST[harga]',
    '$_POST[stok]'
)");
header("Location: ../pages/produk.php");
