<?php
include 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['doctor_name']));
    $specialization = mysqli_real_escape_string($conn, trim($_POST['specialization']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $available_days = mysqli_real_escape_string($conn, trim($_POST['available_days']));
    $available_time = mysqli_real_escape_string($conn, trim($_POST['available_time']));

    if (!$name || !$specialization || !$phone || !$email || !$password || !$confirm || !$available_days || !$available_time) {
        $message = 'Please fill all required fields.';
    } elseif ($password !== $confirm) {
        $message = 'Passwords do not match.';
    } else {
        $check = mysqli_query($conn, "SELECT * FROM doctors WHERE email='$email' OR phone='$phone'");
        if (mysqli_num_rows($check) > 0) {
            $message = 'A doctor with this email or phone already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO doctors (doctor_name, specialization, phone, email, password, available_days, available_time) VALUES ('$name','$specialization','$phone','$email','$hash','$available_days','$available_time')");
            $message = 'Registration successful. <a href="doctor_login.php">Login here</a>.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Register</title>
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
                <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Home</a>
                <a class="nav-link" href="doctor_login.php"><i class="fas fa-user-md"></i> Doctor Login</a>
                <a class="nav-link" href="patient_login.php"><i class="fas fa-user-check"></i> Patient Login</a>
                <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-lock"></i> Admin</a>
            </div>
        </div>
    </div>
</nav>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><i class="fas fa-user-plus"></i> Doctor Registration</div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fas fa-info-circle"></i> <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <form action="" method="post">
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-user-md"></i> Full Name</label>
                            <input type="text" name="doctor_name" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-stethoscope"></i> Specialization</label>
                            <input type="text" name="specialization" class="form-control" placeholder="e.g., Cardiology" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-phone"></i> Phone</label>
                            <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm your password" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label"><i class="fas fa-calendar-days"></i> Available Days</label>
                            <input type="text" name="available_days" class="form-control" placeholder="Monday,Wednesday,Friday" required>
                        </div>
                        <div class="form-group mb-4">
                            <label class="form-label"><i class="fas fa-clock"></i> Available Time</label>
                            <input type="text" name="available_time" class="form-control" placeholder="09:00-17:00" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-check-circle"></i> Register
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center text-muted mb-0">
                        Already have an account? <a href="doctor_login.php" class="fw-bold text-primary">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>