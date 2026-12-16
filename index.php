<?php
include 'db.php';
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_patient'])) {
    $name = $_POST['name'];
    $diag = $_POST['diagnosis'];
    mysqli_query($conn, "INSERT INTO patients (name, diagnosis) VALUES ('$name', '$diag')");
}

if (isset($_POST['book_appointment'])) {
    $p_name = $_POST['patient_name'];
    $service = $_POST['service'];
    $date = $_POST['appointment_date'];
    mysqli_query($conn, "INSERT INTO appointments (patient_name, service, appointment_date) VALUES ('$p_name', '$service', '$date')");
}

$page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Health System</title></head>
<body>
    <nav>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=patients">Patients</a>
        <a href="index.php?page=appointments">Appointments</a>
        <a href="index.php?page=services">Services</a>
    </nav>

    <?php if ($page == 'home'): ?>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></h2>
        <p>Select a tab above to manage hospital records and appointments.</p>

    <?php elseif ($page == 'patients'): ?>
        <h2>Patient Records</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Patient Name" required>
            <input type="text" name="diagnosis" placeholder="Diagnosis / Record" required>
            <button type="submit" name="add_patient">Add Record</button>
        </form>
        <table>
            <tr><th>ID</th><th>Name</th><th>Diagnosis</th></tr>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM patients");
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['diagnosis']}</td></tr>";
            }
            ?>
        </table>

    <?php elseif ($page == 'appointments'): ?>
        <h2>Book an Appointment</h2>
        <form method="POST">
            <input type="text" name="patient_name" placeholder="Patient Name" required>
            <select name="service" required>
                <option value="">Select Service</option>
                <option value="General Consultation">General Outpatient Consultation</option>
                <option value="Laboratory & Diagnostics">Laboratory & Diagnostics</option>
                <option value="Pharmacy & Inpatient Care">Pharmacy & Inpatient Care</option>
            </select>
            <input type="date" name="appointment_date" required>
            <button type="submit" name="book_appointment">Book Appointment</button>
        </form>
        <table>
            <tr><th>ID</th><th>Patient</th><th>Service</th><th>Date</th></tr>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM appointments ORDER BY appointment_date ASC");
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$row['id']}</td><td>{$row['patient_name']}</td><td>{$row['service']}</td><td>{$row['appointment_date']}</td></tr>";
            }
            ?>
        </table>

    <?php elseif ($page == 'services'): ?>
        <h2>Hospital Services</h2>
        <ul>
            <li>General Outpatient Consultation</li>
            <li>Laboratory & Diagnostics</li>
            <li>Pharmacy & Inpatient Care</li>
        </ul>
    <?php endif; ?>

    <a href="index.php?logout=1" class="logout">Logout</a>
</body>
</html>