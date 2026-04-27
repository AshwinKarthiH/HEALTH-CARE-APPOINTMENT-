<?php
include 'db.php'; // Include database connection

$message = ""; // For success/error messages

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_doctor'])) {
        // Add doctor
        $name = mysqli_real_escape_string($conn, $_POST['doctor_name']);
        $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $available_days = mysqli_real_escape_string($conn, $_POST['available_days']);
        $available_time = mysqli_real_escape_string($conn, $_POST['available_time']);

        $sql = "INSERT INTO doctors (doctor_name, specialization, phone, email, available_days, available_time)
                VALUES ('$name', '$specialization', '$phone', '$email', '$available_days', '$available_time')";

        if (mysqli_query($conn, $sql)) {
            $message = "Doctor added successfully!";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Health Care Appointment System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1.2">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Health Care System</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="doctors.php">View Doctors</a>
                <a class="nav-link" href="patient_appointments.php">My Appointments</a>
                <a class="nav-link" href="admin_dashboard.php">Admin</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Admin Dashboard</h2>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Add Doctor Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add New Doctor</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="doctor_name" class="form-label">Doctor Name</label>
                            <input type="text" class="form-control" id="doctor_name" name="doctor_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="specialization" class="form-label">Specialization</label>
                            <input type="text" class="form-control" id="specialization" name="specialization" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="available_days" class="form-label">Available Days</label>
                            <input type="text" class="form-control" id="available_days" name="available_days" placeholder="e.g., Monday,Wednesday,Friday" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="available_time" class="form-label">Available Time</label>
                            <input type="text" class="form-control" id="available_time" name="available_time" placeholder="e.g., 09:00-17:00" required>
                        </div>
                    </div>
                    <button type="submit" name="add_doctor" class="btn btn-primary">Add Doctor</button>
                </form>
            </div>
        </div>

        <!-- Doctors List -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Doctors</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Specialization</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Available Days</th>
                                <th>Available Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM doctors";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['doctor_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['doctor_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['specialization']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['available_days']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['available_time']) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Patients List -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Patients</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Gender</th>
                                <th>Phone</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM patients";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['patient_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
                                echo "<td>" . $row['age'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Appointments List -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Appointments</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Appointment Status</th>
                                <th>Payment Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT a.*, p.patient_name, d.doctor_name, pay.amount, pay.payment_status 
                                    FROM appointments a 
                                    JOIN patients p ON a.patient_id = p.patient_id 
                                    JOIN doctors d ON a.doctor_id = d.doctor_id 
                                    LEFT JOIN payments pay ON pay.appointment_id = a.appointment_id 
                                    ORDER BY pay.amount ASC, a.appointment_date ASC";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $paymentStatus = $row['payment_status'] ? $row['payment_status'] : 'No Payment';
                                $paymentBadge = $row['payment_status'] == 'Completed' ? 'success' : ($row['payment_status'] ? 'warning' : 'secondary');
                                echo "<tr>";
                                echo "<td>" . $row['appointment_id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['patient_name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['doctor_name']) . "</td>";
                                echo "<td>" . date('Y-m-d', strtotime($row['appointment_date'])) . "</td>";
                                echo "<td>" . date('H:i', strtotime($row['appointment_time'])) . "</td>";
                                echo "<td><span class='badge bg-" . ($row['status'] == 'Confirmed' ? 'success' : 'warning') . "'>" . htmlspecialchars($row['status']) . "</span></td>";
                                echo "<td><span class='badge bg-" . $paymentBadge . "'>" . htmlspecialchars($paymentStatus) . "</span></td>";
                                echo "<td>" . ($row['amount'] !== null ? number_format($row['amount'], 2) : 'N/A') . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
mysqli_close($conn);
?>