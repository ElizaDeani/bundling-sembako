<?php

session_start();

include '../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");

$product = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Edit Produk</h3>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?= $product['id']; ?>">

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="form-control"
                   value="<?= $product['nama_produk']; ?>">
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control"
                   value="<?= $product['harga']; ?>">
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   class="form-control"
                   value="<?= $product['stok']; ?>">
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

    </form>

</div>

</body>
</html>