<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apriori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Analisis Apriori</h3>

    <form action="process.php"
          method="POST"
          enctype="multipart/form-data">

        <div class="mb-3">

            <label>Upload Dataset Excel</label>

            <input type="file"
                   name="file"
                   class="form-control"
                   accept=".xlsx,.xls"
                   required>

        </div>

        <div class="mb-3">

            <label>Minimum Support (%)</label>

            <input type="number"
                   name="min_support"
                   class="form-control"
                   value="20"
                   required>

        </div>

        <div class="mb-3">

            <label>Minimum Confidence (%)</label>

            <input type="number"
                   name="min_confidence"
                   class="form-control"
                   value="50"
                   required>

        </div>

        <button type="submit" class="btn btn-primary">
            Proses Apriori
        </button>

    </form>

</div>

</body>
</html>