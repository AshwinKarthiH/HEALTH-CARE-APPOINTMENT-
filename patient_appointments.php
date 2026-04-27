<?php
include 'db.php';

$patient = null;
$appointments = [];
$error = '';

if (!isset($_SESSION['patient_id'])) {
    header('Location: patient_login.php');
    exit;
}

$patient_id = intval($_SESSION['patient_id']);
$patient_result = mysqli_query($conn, "SELECT * FROM patients WHERE patient_id = $patient_id");
$patient = mysqli_fetch_assoc($patient_result);

$sql = "SELECT a.*, d.doctor_name, d.specialization
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        WHERE a.patient_id = $patient_id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Health Care Appointment System</title>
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
        <h2><i class="fas fa-calendar-check"></i> My Appointments</h2>
        <p>View and manage your scheduled appointments with our healthcare professionals</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($patient): ?>
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user"></i> Patient Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong><i class="fas fa-user-circle"></i> Name:</strong></p>
                                <p style="margin-left: 1.5rem; color: #0d6efd; font-size: 1.1rem;">
                                    <?php echo htmlspecialchars($patient['patient_name']); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-birthday-cake"></i> Age:</strong></p>
                                <p style="margin-left: 1.5rem; color: #00d4ff;"><?php echo htmlspecialchars($patient['age']); ?> years</p>
                            </div>
                            <div class="col-md-3">
                                <p><strong><i class="fas fa-venus-mars"></i> Gender:</strong></p>
                                <p style="margin-left: 1.5rem; color: #06a896;"><?php echo htmlspecialchars($patient['gender']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $appointments_count = mysqli_num_rows($appointments);
        if ($appointments_count > 0): 
        ?>
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i> Your Appointments (<?php echo $appointments_count; ?> total)
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag"></i> ID</th>
                                    <th><i class="fas fa-user-md"></i> Doctor</th>
                                    <th><i class="fas fa-stethoscope"></i> Specialization</th>
                                    <th><i class="fas fa-calendar"></i> Date</th>
                                    <th><i class="fas fa-clock"></i> Time</th>
                                    <th><i class="fas fa-info-circle"></i> Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                mysqli_data_seek($appointments, 0);
                                while ($row = mysqli_fetch_assoc($appointments)): 
                                    $status = htmlspecialchars($row['status']);
                                    $badge_class = $status == 'Confirmed' ? 'success' : ($status == 'Cancelled' ? 'danger' : 'warning');
                                    $icon = $status == 'Confirmed' ? 'fas fa-check-circle' : ($status == 'Cancelled' ? 'fas fa-times-circle' : 'fas fa-clock');
                                ?>
                                <tr>
                                    <td><strong>#<?php echo $row['appointment_id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['appointment_date'])); ?></td>
                                    <td><?php echo date('g:i A', strtotime($row['appointment_time'])); ?></td>
                                    <td><span class="badge bg-<?php echo $badge_class; ?>">
                                        <i class="<?php echo $icon; ?>"></i> <?php echo $status; ?>
                                    </span></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center" role="alert">
                <i class="fas fa-info-circle"></i> <strong>No appointments found yet.</strong><br>
                <a href="doctors.php" class="btn btn-primary mt-2"><i class="fas fa-calendar-plus"></i> Book an Appointment</a>
            </div>
        <?php endif; ?>

        <div class="text-center mt-5">
            <a href="doctors.php" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i> Book New Appointment
            </a>
        </div>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <strong>Please log in to view your appointments.</strong>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>