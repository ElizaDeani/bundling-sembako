<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$products = mysqli_query($conn, "SELECT * FROM products");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Tambah Transaksi</h3>

    <form action="store.php" method="POST">

        <div class="mb-3">
            <label>Tanggal Transaksi</label>

            <input type="date"
                   name="tanggal_transaksi"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">

            <label>Pilih Produk</label>

            <?php while($product = mysqli_fetch_assoc($products)) : ?>

                <div class="form-check">

                    <input class="form-check-input"
                           type="checkbox"
                           name="products[]"
                           value="<?= $product['id']; ?>">

                    <label class="form-check-label">
                        <?= $product['nama_produk']; ?>
                    </label>

                </div>

            <?php endwhile; ?>

        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Transaksi
        </button>

    </form>

</div>

</body>
</html>