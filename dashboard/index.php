<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background-color: #f5f6fa;
        }

        .sidebar{
            height: 100vh;
            background-color: #2f3640;
            color: white;
            padding-top: 20px;
        }

        .sidebar a{
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }

        .sidebar a:hover{
            background-color: #353b48;
        }

        .card-dashboard{
            border: none;
            border-radius: 12px;
        }

    </style>

</head>
<body>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->

        <div class="col-md-2 sidebar">

            <h4 class="text-center mb-4">
                Bundling App
            </h4>

            <a href="../dashboard/index.php">
                Dashboard
            </a>

            <a href="../products/index.php">
                Produk
            </a>

            <a href="../transactions/index.php">
                Transaksi
            </a>

            <a href="../apriori/index.php">
                Apriori
            </a>
            <a href="../auth/logout.php">
                Logout
            </a>

        </div>

        <!-- CONTENT -->

        <div class="col-md-10 p-4">

            <h2 class="mb-4">
                Dashboard
            </h2>

            <p>
                Selamat datang,
                <strong><?= $_SESSION['username']; ?></strong>
            </p>

            <div class="row mt-4">

                <div class="col-md-4">

                    <div class="card card-dashboard shadow-sm p-4">

                        <h5>Total Produk</h5>

                        <h2>0</h2>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card card-dashboard shadow-sm p-4">

                        <h5>Total Transaksi</h5>

                        <h2>0</h2>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card card-dashboard shadow-sm p-4">

                        <h5>Bundling Ditemukan</h5>

                        <h2>0</h2>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>