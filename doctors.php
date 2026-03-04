<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $doctor = $_POST['doctor'];
    $patient = $_POST['patient'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_name, patient_name, appointment_date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $doctor, $patient, $date);

    if ($stmt->execute()) {
        echo "<script>alert('Appointment Booked Successfully!');</script>";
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
<title>Book Doctor - WomenCare</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>👩‍⚕️ Book Verified Doctor</h2>

<form method="POST">
    <input type="text" name="patient" placeholder="Your Name" required><br><br>

    <select name="doctor" required>
        <option value="">Select Doctor</option>
        <option value="Dr. Anjali (Gynecologist)">Dr. Anjali (Gynecologist)</option>
        <option value="Dr. Meera (Women Health)">Dr. Meera (Women Health)</option>
        <option value="Dr. Kavya (Fertility Expert)">Dr. Kavya (Fertility Expert)</option>
    </select><br><br>

    <input type="date" name="date" required><br><br>

    <button type="submit">Book Appointment</button>
</form>

<br>
<a href="index.html">⬅ Go Back</a>

</body>
</html>