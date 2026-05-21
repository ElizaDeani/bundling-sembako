<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$query = mysqli_query($conn, "
SELECT * FROM apriori_results
ORDER BY confidence DESC
");

$total = mysqli_num_rows($query);

$data = [];

while($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Visualisasi Bundling</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/dashboard.css">

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div>

            <h3 class="logo">
                Bundling App
            </h3>

            <div class="menu">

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

                <a href="#" class="active">
                    Visualisasi Bundling
                </a>

            </div>

        </div>

        <a href="../auth/logout.php"
           class="logout-btn">

            Logout

        </a>

    </div>

    <!-- MAIN -->

    <div class="main-content">

        <div class="topbar">

            <div>

                <h2>
                    Visualisasi Bundling
                </h2>

                <p>
                    Rekomendasi paket bundling berdasarkan hasil association rule mining
                </p>

            </div>

        </div>

        <!-- CARD STATISTIK -->

        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card-stat">

                    <h5>Total Bundling</h5>

                    <h2>
                        <?= $total; ?>
                    </h2>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-stat">

                    <h5>Confidence Tertinggi</h5>

                    <h2>

                        <?= !empty($data)
                            ? max(array_column($data, 'confidence'))
                            : 0; ?>%

                    </h2>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card-stat">

                    <h5>Support Tertinggi</h5>

                    <h2>

                        <?= !empty($data)
                            ? max(array_column($data, 'support'))
                            : 0; ?>%

                    </h2>

                </div>

            </div>

        </div>

        <!-- TABEL -->

        <div class="card-box">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h4>
                    Rekomendasi Paket Bundling
                </h4>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Paket Bundling</th>
                            <th>Support</th>
                            <th>Confidence</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $no = 1;

                    foreach($data as $row) {

                    ?>

                        <tr>

                            <td>
                                <?= $no++; ?>
                            </td>

                            <td>

                                <strong>
                                    <?= $row['itemset']; ?>
                                </strong>

                            </td>

                            <td>
                                <?= $row['support']; ?>%
                            </td>

                            <td>
                                <?= $row['confidence']; ?>%
                            </td>

                            <td>

                                <?php
                                if($row['category'] == 'Sangat Direkomendasikan') {
                                ?>

                                    <span class="badge bg-success">
                                        <?= $row['category']; ?>
                                    </span>

                                <?php
                                } elseif($row['category'] == 'Direkomendasikan') {
                                ?>

                                    <span class="badge bg-primary">
                                        <?= $row['category']; ?>
                                    </span>

                                <?php
                                } else {
                                ?>

                                    <span class="badge bg-warning text-dark">
                                        <?= $row['category']; ?>
                                    </span>

                                <?php } ?>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- CHART -->

        <div class="chart-card mt-4">

            <h4 class="mb-4">

                Visualisasi Confidence Bundling

            </h4>

            <canvas id="confidenceChart"></canvas>

        </div>

    </div>

</div>

<script>

const chartLabels =
<?= json_encode(array_column($data, 'itemset')); ?>;

const chartData =
<?= json_encode(array_column($data, 'confidence')); ?>;

</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="js/script.js"></script>

</body>
</html>