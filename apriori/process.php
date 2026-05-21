<?php

session_start();

require '../vendor/autoload.php';
include '../config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$min_support = $_POST['min_support'];
$min_confidence = $_POST['min_confidence'];

$file = $_FILES['file']['tmp_name'];

$spreadsheet = IOFactory::load($file);

$sheet = $spreadsheet->getActiveSheet()->toArray();

$headers = $sheet[0];

$transactions = [];

mysqli_query($conn, "TRUNCATE apriori_results");

for ($i = 1; $i < count($sheet); $i++) {

    $row = $sheet[$i];

    $items = [];

    for ($j = 0; $j < count($headers); $j++) {

        $value = strtolower(trim($row[$j]));

        if ($value == "true" || $value == "1") {

            $items[] = $headers[$j];

        }
    }

    if (!empty($items)) {

        $transactions[] = $items;

    }
}


$total_transactions = count($transactions);

$item_counts = [];
$pair_counts = [];

foreach ($transactions as $items) {

    $unique_items = array_unique($items);

    // HITUNG ITEM
    foreach ($unique_items as $item) {

        if (!isset($item_counts[$item])) {
            $item_counts[$item] = 0;
        }

        $item_counts[$item]++;
    }

    // HITUNG PASANGAN ITEM
    for ($i = 0; $i < count($unique_items); $i++) {

    for ($j = 0; $j < count($unique_items); $j++) {

        if ($i != $j) {

            $rule = $unique_items[$i] . "=>" . $unique_items[$j];

            if (!isset($pair_counts[$rule])) {
                $pair_counts[$rule] = 0;
            }

            $pair_counts[$rule]++;
        }
    }
}
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Apriori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Hasil Analisis Apriori</h3>

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Association Rule</th>
                <th>Support</th>
                <th>Confidence</th>
            </tr>
        </thead>

        <tbody>

        <?php

        $no = 1;

        arsort($pair_counts); 
        foreach ($pair_counts as $pair => $count) {

            $support = round(($count / $total_transactions) * 100, 2);

            $rule_items = explode("=>", $pair);

            $confidence = round(($count / $item_counts[$rule_items[0]]) * 100, 2);

            if ($support >= $min_support &&
                $confidence >= $min_confidence) {
                
                if ($confidence >= 90) {
                $kategori = "Sangat Direkomendasikan";
            } elseif ($confidence >= 80) {
                $kategori = "Direkomendasikan";
            } else {
                $kategori = "Cukup Direkomendasikan";
            }

            mysqli_query($conn, "
            INSERT INTO apriori_results
            (itemset, support, confidence, category)
            VALUES
            (
                '".$rule_items[0]." + ".$rule_items[1]."',
                '$support',
                '$confidence',
                '$kategori'
            )
            ");

                echo "<tr>";

                echo "<td>".$no++."</td>";

                echo "<td>"
                     .$rule_items[0].
                     " → ".
                     $rule_items[1].
                     "</td>";

                echo "<td>"
                     .round($support,2).
                     "%</td>";

                echo "<td>"
                     .round($confidence,2).
                     "%</td>";

                echo "</tr>";
            }
        }

        ?>

        </tbody>

    </table>

</div>

</body>
</html>