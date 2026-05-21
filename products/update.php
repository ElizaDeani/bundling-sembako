<?php

session_start();

include '../config/database.php';

$id = $_POST['id'];
$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn, "UPDATE products SET
nama_produk='$nama_produk',
harga='$harga',
stok='$stok'
WHERE id='$id'");

header("Location: index.php");
exit;

?>