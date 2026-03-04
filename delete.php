<?php
session_start();
include "config.php";

// Protect page (only admin can delete)
if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

// Check if ID and type exist
if (isset($_GET['id']) && isset($_GET['type'])) {

    $id = intval($_GET['id']);
    $type = $_GET['type'];

    // Decide table based on type
    if ($type === "appointment") {
        $stmt = $conn->prepare("DELETE FROM appointments WHERE id=?");
    } 
    elseif ($type === "contact") {
        $stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
    } 
    elseif ($type === "period") {
        $stmt = $conn->prepare("DELETE FROM periods WHERE id=?");
    } 
    else {
        die("Invalid delete type.");
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admindashboard.php");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>