<?php

session_start();

include '../config/database.php';

$nama_produk = $_POST['nama_produk'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

mysqli_query($conn, "INSERT INTO products (nama_produk, harga, stok)
VALUES ('$nama_produk', '$harga', '$stok')");

header("Location: index.php");
exit;

?>