<?php
include 'db.php';

$sql = "SELECT qc.*, p.name 
        FROM quality_checks qc
        JOIN products p ON qc.product_id = p.id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">

<div class="title">Industrial Quality Control System</div>

<h2>Αποτελέσματα Ποιοτικού Ελέγχου</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Προϊόν</th>
        <th>Ημερομηνία</th>
        <th>Τύπος Ελέγχου</th>
        <th>Αποτέλεσμα</th>
    </tr>

    <?php
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['check_date']."</td>";
        echo "<td>".$row['check_type']."</td>";

        // Χρώμα ανάλογα με αποτέλεσμα
        if ($row['result'] == "PASS") {
            echo "<td style='color:green;'>PASS</td>";
        } else {
            echo "<td style='color:red;'>FAIL</td>";
        }

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>