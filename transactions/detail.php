<?php

session_start();

include '../config/database.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "
SELECT products.nama_produk
FROM transaction_details
JOIN products
ON transaction_details.product_id = products.id
WHERE transaction_details.transaction_id = '$id'
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Detail Produk Transaksi</h3>

    <ul class="list-group">

        <?php while($item = mysqli_fetch_assoc($query)) : ?>

            <li class="list-group-item">
                <?= $item['nama_produk']; ?>
            </li>

        <?php endwhile; ?>

    </ul>

</div>

</body>
</html>