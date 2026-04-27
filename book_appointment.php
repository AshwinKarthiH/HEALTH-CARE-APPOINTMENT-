<?php
include 'db.php'; // Include database connection

if (!isset($_SESSION['patient_id'])) {
    header('Location: patient_login.php');
    exit;
}
$patient_id = $_SESSION['patient_id'];

// Check if doctor_id is provided
if (!isset($_GET['doctor_id']) || !is_numeric($_GET['doctor_id'])) {
    die("Invalid doctor selected.");
}

$doctor_id = intval($_GET['doctor_id']);

// Fetch doctor details
$sql = "SELECT * FROM doctors WHERE doctor_id = $doctor_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Doctor not found.");
}

$doctor = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Health Care Appointment System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1.2">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-heartbeat"></i> Health Care System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="doctors.php"><i class="fas fa-user-md"></i> View Doctors</a>
                    <a class="nav-link" href="patient_appointments.php"><i class="fas fa-calendar-alt"></i> My Appointments</a>
                    <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="section-header">
            <h2><i class="fas fa-calendar-check"></i> Book Appointment</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-md"></i> Doctor Information
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-stethoscope"></i> Doctor Name:</strong></p>
                                <p style="margin-left: 1.5rem; color: #0d6efd;"><?php echo htmlspecialchars($doctor['doctor_name']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-clipboard-list"></i> Specialization:</strong></p>
                                <p style="margin-left: 1.5rem; color: #00d4ff;"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <i class="fas fa-form"></i> Booking Details
                    </div>
                    <div class="card-body">
                        <form action="save_appointment.php" method="POST">
                            <input type="hidden" name="doctor_id" value="<?php echo $doctor_id; ?>">

                            <div class="form-group mb-4">
                                <label class="form-label"><i class="fas fa-user"></i> Patient Name</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($_SESSION['patient_name']); ?>" readonly>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label"><i class="fas fa-envelope"></i> Your Email</label>
                                <input type="email" class="form-control" value="<?php
                                    $patientRow = mysqli_query($conn, "SELECT email FROM patients WHERE patient_id = $patient_id");
                                    echo htmlspecialchars(mysqli_fetch_assoc($patientRow)['email']);
                                ?>" readonly>
                            </div>

                            <div class="form-group mb-4">
                                <label for="appointment_date" class="form-label"><i class="fas fa-calendar"></i> Appointment Date</label>
                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" required>
                            </div>

                            <div class="form-group mb-4">
                                <label for="appointment_time" class="form-label"><i class="fas fa-clock"></i> Appointment Time</label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-credit-card"></i> Confirm Booking & Pay
                            </button>
                            <a href="doctors.php" class="btn btn-outline-primary w-100 mt-2">
                                <i class="fas fa-arrow-left"></i> Back to Doctors
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            const today = new Date().toISOString().split('T')[0];

            if (date < today) {
                alert('Appointment date cannot be in the past.');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>

<?php
mysqli_close($conn);
?>