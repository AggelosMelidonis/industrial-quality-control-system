<?php
include 'db.php';

// Αν γίνει submit
if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $check_date = $_POST['check_date'];
    $check_type = $_POST['check_type'];
    $result = $_POST['result'];

    $sql = "INSERT INTO quality_checks (product_id, check_date, check_type, result)
            VALUES ('$product_id', '$check_date', '$check_type', '$result')";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quality Checks</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">

<div class="title">Industrial Quality Control System</div>

<h2>Καταχώρηση Ποιοτικού Ελέγχου</h2>

<form method="POST">

    Προϊόν:
    <select name="product_id" required>
        <?php
        $products = $conn->query("SELECT * FROM products");
        while ($row = $products->fetch_assoc()) {
            echo "<option value='".$row['id']."'>".$row['name']."</option>";
        }
        ?>
    </select>
    <br><br>

    Ημερομηνία:
    <input type="date" name="check_date" required><br><br>

    Τύπος Ελέγχου:
    <input type="text" name="check_type" required><br><br>

    Αποτέλεσμα:
    <select name="result">
        <option value="PASS">PASS</option>
        <option value="FAIL">FAIL</option>
    </select>
    <br><br>

    <button type="submit" name="submit">Καταχώρηση</button>
</form>

<hr>

<h2>Έλεγχοι Ποιότητας</h2>

<?php
$sql = "SELECT qc.*, p.name 
        FROM quality_checks qc
        JOIN products p ON qc.product_id = p.id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "Προϊόν: " . $row['name'] . " | ";
    echo "Ημερομηνία: " . $row['check_date'] . " | ";
    echo "Έλεγχος: " . $row['check_type'] . " | ";
    echo "Αποτέλεσμα: " . $row['result'] . "<br>";
}
?>

</body>
</html>