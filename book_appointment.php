<?php
include 'config.php';

$doctor = $_POST['doctor'];
$date = $_POST['date'];

$sql = "INSERT INTO appointments (doctor_name, appointment_date) 
        VALUES ('$doctor', '$date')";

if ($conn->query($sql) === TRUE) {
    echo "Appointment Booked Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>