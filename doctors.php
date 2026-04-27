<?php
include 'db.php'; // Include database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctors - Health Care Appointment System</title>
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
                    <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-lock"></i> Admin</a>
                    <?php if (isset($_SESSION['patient_id'])): ?>
                        <a class="nav-link" href="patient_appointments.php"><i class="fas fa-calendar-alt"></i> My Appointments</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php elseif (isset($_SESSION['doctor_id'])): ?>
                        <a class="nav-link" href="doctor_panel.php"><i class="fas fa-stethoscope"></i> Doctor Panel</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php else: ?>
                        <a class="nav-link" href="patient_login.php"><i class="fas fa-user-check"></i> Patient Login</a>
                        <a class="nav-link" href="doctor_login.php"><i class="fas fa-user-md"></i> Doctor Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="section-header">
            <h2><i class="fas fa-hospital-user"></i> Available Doctors</h2>
            <p>Find and book appointments with our experienced healthcare professionals</p>
        </div>

        <div class="row">
            <?php
            // Fetch all doctors from database
            $sql = "SELECT * FROM doctors";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $specializations = [
                    'Cardiology' => 'fas fa-heartbeat',
                    'Dermatology' => 'fas fa-spa',
                    'Orthopedics' => 'fas fa-bone',
                    'Neurology' => 'fas fa-brain',
                    'Pediatrics' => 'fas fa-child',
                    'Psychiatry' => 'fas fa-mind'
                ];

                while ($row = mysqli_fetch_assoc($result)) {
                    $spec = htmlspecialchars($row['specialization']);
                    $icon = $specializations[$spec] ?? 'fas fa-stethoscope';
                    
                    echo '<div class="col-md-4 mb-4">';
                    echo '<div class="card doctor-card">';
                    echo '<div class="card-header">';
                    echo '<i class="' . $icon . ' doctor-icon"></i>';
                    echo '</div>';
                    echo '<div class="card-body">';
                    echo '<h5 class="card-title"><i class="fas fa-user-circle"></i> ' . htmlspecialchars($row['doctor_name']) . '</h5>';
                    echo '<div class="mb-3">';
                    echo '<p class="card-text"><i class="fas fa-clipboard-list" style="color: #0d6efd;"></i> <strong>Specialization:</strong></p>';
                    echo '<p style="margin-left: 1.5rem; color: #666;">' . $spec . '</p>';
                    echo '</div>';
                    echo '<div class="mb-3">';
                    echo '<p class="card-text"><i class="fas fa-phone" style="color: #00d4ff;"></i> <strong>Phone:</strong></p>';
                    echo '<p style="margin-left: 1.5rem; color: #666;">' . htmlspecialchars($row['phone']) . '</p>';
                    echo '</div>';
                    echo '<div class="mb-3">';
                    echo '<p class="card-text"><i class="fas fa-envelope" style="color: #06a896;"></i> <strong>Email:</strong></p>';
                    echo '<p style="margin-left: 1.5rem; color: #666;">' . htmlspecialchars($row['email']) . '</p>';
                    echo '</div>';
                    echo '<div class="mb-3">';
                    echo '<p class="card-text"><i class="fas fa-calendar-days" style="color: #ffc107;"></i> <strong>Available Days:</strong></p>';
                    echo '<p style="margin-left: 1.5rem; color: #666;">' . htmlspecialchars($row['available_days']) . '</p>';
                    echo '</div>';
                    echo '<div class="mb-3">';
                    echo '<p class="card-text"><i class="fas fa-clock" style="color: #dc3545;"></i> <strong>Available Time:</strong></p>';
                    echo '<p style="margin-left: 1.5rem; color: #666;">' . htmlspecialchars($row['available_time']) . '</p>';
                    echo '</div>';
                    
                    if (isset($_SESSION['patient_id'])) {
                        echo '<a href="book_appointment.php?doctor_id=' . $row['doctor_id'] . '" class="btn btn-primary w-100">
                                <i class="fas fa-calendar-check"></i> Book Appointment
                              </a>';
                    } else {
                        echo '<a href="patient_login.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-lock"></i> Login to Book
                              </a>';
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="col-12">';
                echo '<div class="alert alert-info text-center" role="alert">';
                echo '<i class="fas fa-info-circle"></i> No doctors available at the moment.';
                echo '</div>';
                echo '</div>';
            }

            mysqli_close($conn);
            ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>