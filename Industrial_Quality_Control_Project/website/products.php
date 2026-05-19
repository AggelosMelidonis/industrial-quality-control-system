<?php
include 'db.php';

// Αν πατηθεί submit
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $type = $_POST['type'];
    $date = $_POST['date'];

    $sql = "INSERT INTO products (name, type, production_date)
            VALUES ('$name', '$type', '$date')";

    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'menu.php'; ?>

<div class="container">

<div class="title">Industrial Quality Control System</div>

<h2>Προσθήκη Προϊόντος</h2>

<form method="POST">
    Όνομα: <input type="text" name="name" required><br><br>
    Τύπος: <input type="text" name="type" required><br><br>
    Ημερομηνία: <input type="date" name="date" required><br><br>

    <button type="submit" name="submit">Καταχώρηση</button>
</form>

<hr>

<h2>Λίστα Προϊόντων</h2>

<?php
$result = $conn->query("SELECT * FROM products");

while ($row = $result->fetch_assoc()) {
    echo "ID: " . $row['id'] . " | ";
    echo "Όνομα: " . $row['name'] . " | ";
    echo "Τύπος: " . $row['type'] . " | ";
    echo "Ημερομηνία: " . $row['production_date'] . "<br>";
}
?>

</body>
</html>