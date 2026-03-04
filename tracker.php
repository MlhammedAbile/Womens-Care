<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $date = $_POST['date'];
    $cycle = $_POST['cycle'];

    $stmt = $conn->prepare("INSERT INTO tracker (last_period, cycle_length) VALUES (?, ?)");
    $stmt->bind_param("si", $date, $cycle);

    if ($stmt->execute()) {
        echo "<script>alert('Cycle saved successfully!');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Period Tracker</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🌸 Period Tracker</h2>

<form method="POST">
    <input type="date" name="date" required><br><br>
    <input type="number" name="cycle" value="28" required><br><br>
    <button type="submit">Save</button>
</form>

<br>
<a href="index.html">⬅ Go Back</a>

</body>
</html>