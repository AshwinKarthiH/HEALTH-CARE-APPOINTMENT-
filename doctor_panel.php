<?php
include 'db.php';
// Doctor must be logged in
if (!isset($_SESSION['doctor_id'])) {
    header('Location: doctor_login.php');
    exit;
}
$doctor_id = $_SESSION['doctor_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_availability'])) {
        $days = mysqli_real_escape_string($conn, trim($_POST['available_days']));
        $time = mysqli_real_escape_string($conn, trim($_POST['available_time']));
        mysqli_query($conn, "UPDATE doctors SET available_days='$days', available_time='$time' WHERE doctor_id=$doctor_id");
        $msg = 'Availability updated.';
    }
    if (isset($_POST['update_status'])) {
        $appointment_id = intval($_POST['appointment_id']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        mysqli_query($conn, "UPDATE appointments SET status='$status' WHERE appointment_id=$appointment_id AND doctor_id=$doctor_id");
        $msg = 'Appointment status updated.';
    }
}

$doctorResult = mysqli_query($conn, "SELECT * FROM doctors WHERE doctor_id=$doctor_id");
$doctor = mysqli_fetch_assoc($doctorResult);
$appointments = mysqli_query($conn, "SELECT a.*, p.patient_name FROM appointments a JOIN patients p ON a.patient_id=p.patient_id WHERE a.doctor_id=$doctor_id ORDER BY appointment_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=1.2">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Health Care System</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="logout.php">Logout</a>
        </div>
    </div>
</nav>
<div class="container mt-5">
    <div class="hero">
        <h2>Welcome Dr. <?php echo htmlspecialchars($doctor['doctor_name']); ?></h2>
        <?php if ($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
        <div class="card mb-4">
            <div class="card-header">Update Availability</div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-5 mb-3"><label class="form-label">Available Days</label><input type="text" name="available_days" class="form-control" value="<?php echo htmlspecialchars($doctor['available_days']); ?>" required></div>
                        <div class="col-md-5 mb-3"><label class="form-label">Available Time</label><input type="text" name="available_time" class="form-control" value="<?php echo htmlspecialchars($doctor['available_time']); ?>" required></div>
                        <div class="col-md-2 mb-3 align-self-end"><button class="btn btn-primary" name="update_availability" type="submit">Save</button></div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Appointments</div>
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead><tr><th>ID</th><th>Patient</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($appointments)): ?>
                        <tr>
                            <td><?php echo $row['appointment_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                            <td><?php echo $row['appointment_date']; ?></td>
                            <td><?php echo $row['appointment_time']; ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td>
                                <form action="" method="post" class="d-flex gap-2">
                                    <input type="hidden" name="appointment_id" value="<?php echo $row['appointment_id']; ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Pending" <?php if ($row['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Confirmed" <?php if ($row['status'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                                        <option value="Cancelled" <?php if ($row['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-success">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>