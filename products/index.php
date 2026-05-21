<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$query = mysqli_query($conn, "SELECT * FROM products");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Produk</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">

        <h3>Data Produk</h3>

        <a href="create.php" class="btn btn-primary">
            Tambah Produk
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php $no = 1; ?>

        <?php while($product = mysqli_fetch_assoc($query)) : ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $product['nama_produk']; ?></td>
                <td>Rp <?= number_format($product['harga']); ?></td>
                <td><?= $product['stok']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $product['id']; ?>" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="delete.php?id=<?= $product['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus produk?')">
                        Hapus
                    </a>

                </td>
            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

    <a href="../dashboard/index.php" class="btn btn-secondary">
        Kembali Dashboard
    </a>

</div>

</body>
</html>