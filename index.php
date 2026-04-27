<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Care Appointment System</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=1.2">
</head>
<body>
    <?php include 'db.php'; ?>
    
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
                    <?php else: ?>
                        <a class="nav-link" href="doctors.php"><i class="fas fa-user-md"></i> View Doctors</a>
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-lock"></i> Admin</a>
                        <?php if (isset($_SESSION['patient_id'])): ?>
                            <a class="nav-link" href="patient_appointments.php"><i class="fas fa-calendar-alt"></i> My Appointments</a>
                            <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <?php else: ?>
                            <a class="nav-link" href="patient_login.php"><i class="fas fa-user-check"></i> Patient Login</a>
                            <a class="nav-link" href="doctor_login.php"><i class="fas fa-user-md"></i> Doctor Login</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h1><i class="fas fa-hospital-user"></i> Welcome to Health Care Appointment System</h1>
            <p class="lead">Schedule your appointments with our expert doctors conveniently and securely.</p>
            <div class="mt-4">
                <?php if (isset($_SESSION['doctor_id'])): ?>
                    <a href="doctor_panel.php" class="btn btn-light me-3">
                        <i class="fas fa-stethoscope"></i> Go to Doctor Panel
                    </a>
                <?php else: ?>
                    <a href="doctors.php" class="btn btn-light me-3">
                        <i class="fas fa-search"></i> View Available Doctors
                    </a>
                    <a href="patient_appointments.php" class="btn btn-outline-light">
                        <i class="fas fa-calendar"></i> Check My Appointments
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-stethoscope" style="font-size: 2.5rem; color: #0d6efd; margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Expert Doctors</h5>
                        <p class="card-text">Choose from our team of experienced and qualified healthcare professionals.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-clock" style="font-size: 2.5rem; color: #00d4ff; margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Easy Booking</h5>
                        <p class="card-text">Schedule appointments in just a few clicks with flexible time options.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt" style="font-size: 2.5rem; color: #06a896; margin-bottom: 1rem;"></i>
                        <h5 class="card-title">Secure & Safe</h5>
                        <p class="card-text">Your health data is protected with industry-standard security measures.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>