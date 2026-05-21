<?php

session_start();

include '../config/database.php';

$tanggal = $_POST['tanggal_transaksi'];

mysqli_query($conn, "
INSERT INTO transactions (tanggal_transaksi)
VALUES ('$tanggal')
");

$transaction_id = mysqli_insert_id($conn);

if (!empty($_POST['products'])) {

    foreach ($_POST['products'] as $product_id) {

        mysqli_query($conn, "
        INSERT INTO transaction_details
        (transaction_id, product_id, qty)
        VALUES
        ('$transaction_id', '$product_id', 1)
        ");

    }

}

header("Location: index.php");
exit;

?>