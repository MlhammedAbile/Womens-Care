<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: adminlogin.php");
    exit();
}

// Safe counts (avoid crash if table empty)
$appointments_count = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'] ?? 0;
$contacts_count = $conn->query("SELECT COUNT(*) as total FROM contacts")->fetch_assoc()['total'] ?? 0;
$periods_count = $conn->query("SELECT COUNT(*) as total FROM periods")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>WomenCare Admin Dashboard</title>
<link rel="stylesheet" href="adminstyle.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="dashboard">

    <div class="sidebar">
        <h2>🌸 WomenCare</h2>
        <a href="#">Dashboard</a>
        <a href="#appointments">Appointments</a>
        <a href="#contacts">Contacts</a>
        <a href="#periods">Period Records</a>
        <a href="adminlogout.php">Logout</a>
    </div>

    <div class="main">

        <h2>Welcome, <?php echo $_SESSION['admin']; ?></h2>

        <div class="cards">
            <div class="card">Appointments<br><strong><?php echo $appointments_count; ?></strong></div>
            <div class="card">Contacts<br><strong><?php echo $contacts_count; ?></strong></div>
            <div class="card">Period Records<br><strong><?php echo $periods_count; ?></strong></div>
        </div>

        <canvas id="statsChart" width="400" height="120"></canvas>

        <script>
        new Chart(document.getElementById('statsChart'), {
            type: 'bar',
            data: {
                labels: ['Appointments', 'Contacts', 'Period Records'],
                datasets: [{
                    label: 'Total Records',
                    data: [
                        <?php echo $appointments_count; ?>,
                        <?php echo $contacts_count; ?>,
                        <?php echo $periods_count; ?>
                    ],
                    backgroundColor: ['#ff4d94', '#ff9966', '#ff66b2']
                }]
            }
        });
        </script>

        <hr>

        <!-- Appointments -->
        <h3 id="appointments">Appointments</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php
            $app = $conn->query("SELECT * FROM appointments ORDER BY id DESC");
            if ($app && $app->num_rows > 0) {
                while ($row = $app->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['doctor_name']."</td>
                        <td>".$row['appointment_date']."</td>
                        <td><a class='delete' href='delete.php?type=appointment&id=".$row['id']."'>Delete</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No Appointments Found</td></tr>";
            }
            ?>
        </table>

        <!-- Contacts -->
        <h3 id="contacts">Contacts</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Action</th>
            </tr>
            <?php
            $con = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
            if ($con && $con->num_rows > 0) {
                while ($row = $con->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['email']."</td>
                        <td>".$row['message']."</td>
                        <td><a class='delete' href='delete.php?type=contact&id=".$row['id']."'>Delete</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No Contacts Found</td></tr>";
            }
            ?>
        </table>

        <!-- Period Records -->
        <h3 id="periods">Period Records</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Last Period</th>
                <th>Cycle</th>
                <th>Next Period</th>
                <th>Action</th>
            </tr>
            <?php
            $per = $conn->query("SELECT * FROM periods ORDER BY id DESC");
            if ($per && $per->num_rows > 0) {
                while ($row = $per->fetch_assoc()) {
                    echo "<tr>
                        <td>".$row['id']."</td>
                        <td>".$row['last_period_date']."</td>
                        <td>".$row['cycle_length']."</td>
                        <td>".$row['next_period_date']."</td>
                        <td><a class='delete' href='delete.php?type=period&id=".$row['id']."'>Delete</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No Period Records Found</td></tr>";
            }
            ?>
        </table>

    </div>
</div>

</body>
</html>