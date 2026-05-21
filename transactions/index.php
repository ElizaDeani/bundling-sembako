<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$query = mysqli_query($conn, "SELECT * FROM transactions ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">

        <h3>Data Transaksi</h3>

        <a href="create.php" class="btn btn-primary">
            Tambah Transaksi
        </a>

    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Detail</th>
            </tr>
        </thead>

        <tbody>

        <?php $no = 1; ?>

        <?php while($trx = mysqli_fetch_assoc($query)) : ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $trx['tanggal_transaksi']; ?></td>

                <td>

                    <a href="detail.php?id=<?= $trx['id']; ?>"
                       class="btn btn-info btn-sm">

                       Detail

                    </a>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>