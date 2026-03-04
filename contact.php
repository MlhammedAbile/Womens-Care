<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if(isset($_POST['name'], $_POST['email'], $_POST['message'])) {

        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];

        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            echo "<script>alert('Message stored successfully!');</script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact - WomenCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>🌸 WomenCare</h2>

    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <ul id="navLinks">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="awareness.html">Awareness</a></li>
        <li><a href="doctors.html">Doctors</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="faq.html">FAQ</a></li>
    </ul>
</nav>

<section class="section">
    <h2>Contact Us</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>

        <input type="email" name="email" placeholder="Your Email" required>

        <textarea name="message" placeholder="Your Message" required></textarea>

        <button type="submit">Submit</button>
    </form>
</section>

<script src="script.js"></script>
</body>
</html>