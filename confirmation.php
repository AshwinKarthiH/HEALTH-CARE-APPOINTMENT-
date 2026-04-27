<?php
include 'db.php'; // Include database connection

// Check if appointment_id is provided
if (!isset($_GET['appointment_id']) || !is_numeric($_GET['appointment_id'])) {
    die("Invalid appointment.");
}

$appointment_id = intval($_GET['appointment_id']);

// Fetch appointment details with patient and doctor info
$sql = "SELECT a.*, p.patient_name, p.age, p.gender, p.phone, p.email, d.doctor_name, d.specialization,
        pay.amount AS payment_amount, pay.payment_method, pay.payment_status, pay.transaction_id, pay.paid_at
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.patient_id 
        JOIN doctors d ON a.doctor_id = d.doctor_id 
        LEFT JOIN payments pay ON pay.appointment_id = a.appointment_id 
        WHERE a.appointment_id = $appointment_id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    die("Appointment not found.");
}

$appointment = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Confirmation - Health Care Appointment System</title>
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
                    <?php if (isset($_SESSION['doctor_id'])): ?>
                        <a class="nav-link" href="doctor_panel.php"><i class="fas fa-stethoscope"></i> Doctor Panel</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php elseif (isset($_SESSION['patient_id'])): ?>
                        <a class="nav-link" href="doctors.php"><i class="fas fa-user-md"></i> View Doctors</a>
                        <a class="nav-link" href="patient_appointments.php"><i class="fas fa-calendar-alt"></i> My Appointments</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="doctors.php"><i class="fas fa-user-md"></i> View Doctors</a>
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-lock"></i> Admin</a>
                        <a class="nav-link" href="patient_login.php"><i class="fas fa-user-check"></i> Patient Login</a>
                        <a class="nav-link" href="doctor_login.php"><i class="fas fa-user-md"></i> Doctor Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(135deg, #06a896 0%, #198754 100%); color: white;">
                        <h3 class="card-title mb-0"><i class="fas fa-check-circle"></i> Appointment Confirmed!</h3>
                    </div>
                    <div class="card-body">
                        <h5><i class="fas fa-info-circle"></i> Appointment Details</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-hashtag"></i> Appointment ID:</strong></p>
                                <p style="margin-left: 1.5rem; color: #0d6efd;"><?php echo $appointment['appointment_id']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-calendar-check"></i> Status:</strong></p>
                                <p style="margin-left: 1.5rem;">
                                    <span class="badge bg-success" style="font-size: 0.9rem;">
                                        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($appointment['status']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-user-md"></i> Doctor:</strong></p>
                                <p style="margin-left: 1.5rem;"><?php echo htmlspecialchars($appointment['doctor_name']); ?></p>
                                <p style="margin-left: 1.5rem; color: #666; font-size: 0.9rem;">
                                    <i class="fas fa-stethoscope"></i> <?php echo htmlspecialchars($appointment['specialization']); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-user"></i> Patient:</strong></p>
                                <p style="margin-left: 1.5rem;"><?php echo htmlspecialchars($appointment['patient_name']); ?></p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-birthday-cake"></i> Age:</strong></p>
                                <p style="margin-left: 1.5rem; color: #666;"><?php echo $appointment['age']; ?> years</p>
                            </div>
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-venus-mars"></i> Gender:</strong></p>
                                <p style="margin-left: 1.5rem; color: #666;"><?php echo htmlspecialchars($appointment['gender']); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-phone"></i> Phone:</strong></p>
                                <p style="margin-left: 1.5rem; color: #666;"><?php echo htmlspecialchars($appointment['phone']); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-envelope"></i> Email:</strong></p>
                                <p style="margin-left: 1.5rem; color: #666; font-size: 0.85rem;"><?php echo htmlspecialchars($appointment['email']); ?></p>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-calendar"></i> Appointment Date:</strong></p>
                                <p style="margin-left: 1.5rem; font-size: 1.1rem; color: #0d6efd; font-weight: 600;">
                                    <?php echo date('l, F j, Y', strtotime($appointment['appointment_date'])); ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-clock"></i> Appointment Time:</strong></p>
                                <p style="margin-left: 1.5rem; font-size: 1.1rem; color: #00d4ff; font-weight: 600;">
                                    <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?>
                                </p>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-dollar-sign"></i> Payment Status:</strong></p>
                                <p style="margin-left: 1.5rem; color: #198754; font-weight: 600;">
                                    <?php echo htmlspecialchars($appointment['payment_status'] ? $appointment['payment_status'] : 'Pending Payment'); ?>
                                </p>
                            </div>
                            <?php if (!empty($appointment['payment_amount'])): ?>
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-receipt"></i> Paid Amount:</strong></p>
                                <p style="margin-left: 1.5rem; color: #0d6efd; font-weight: 600;">
                                    $<?php echo number_format($appointment['payment_amount'], 2); ?>
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="alert alert-info mt-4" role="alert">
                            <i class="fas fa-info-circle"></i> <strong>Important:</strong> Please arrive 15 minutes before your appointment time. Bring any relevant medical records.
                        </div>

                        <div class="mt-4">
                            <a href="index.php" class="btn btn-primary">
                                <i class="fas fa-home"></i> Back to Home
                            </a>
                            <a href="patient_appointments.php" class="btn btn-outline-primary">
                                <i class="fas fa-calendar-alt"></i> View My Appointments
                            </a>
                        </div>
                    </div>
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