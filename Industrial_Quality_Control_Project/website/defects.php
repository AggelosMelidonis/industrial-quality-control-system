<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $check_id = $_POST['check_id'];
    $description = $_POST['description'];

    $sql = "INSERT INTO defects (check_id, description)
            VALUES ('$check_id', '$description')";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Defects</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<div class="container">

<div class="title">Industrial Quality Control System</div>

<h2>Καταχώρηση Ελαττώματος</h2>

<form method="POST">

    Έλεγχος:
    <select name="check_id" required>
        <?php
        $checks = $conn->query("SELECT qc.id, p.name 
                               FROM quality_checks qc
                               JOIN products p ON qc.product_id = p.id
                               WHERE qc.result='FAIL'");

        while ($row = $checks->fetch_assoc()) {
            echo "<option value='".$row['id']."'>".$row['name']." (Check ".$row['id'].")</option>";
        }
        ?>
    </select>
    <br><br>

    Περιγραφή:
    <input type="text" name="description" required><br><br>

    <button type="submit" name="submit">Καταχώρηση</button>
</form>

<hr>

<h2>Λίστα Ελαττωμάτων</h2>

<?php
$sql = "SELECT d.description, p.name 
        FROM defects d
        JOIN quality_checks qc ON d.check_id = qc.id
        JOIN products p ON qc.product_id = p.id";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "Προϊόν: " . $row['name'] . " | ";
    echo "Ελάττωμα: " . $row['description'] . "<br>";
}
?>

</body>
</html>