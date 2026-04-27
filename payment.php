<?php
include 'db.php'; // Include database connection

if (!isset($_SESSION['patient_id'])) {
    header('Location: patient_login.php');
    exit;
}

if (!isset($_GET['appointment_id']) || !is_numeric($_GET['appointment_id'])) {
    die("Invalid appointment.");
}

$appointment_id = intval($_GET['appointment_id']);
$patient_id = intval($_SESSION['patient_id']);
$error = "";
$success = "";

$sql = "SELECT a.*, d.doctor_name, d.specialization, p.patient_name, p.email
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.doctor_id
        JOIN patients p ON a.patient_id = p.patient_id
        WHERE a.appointment_id = $appointment_id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Appointment not found.");
}

$appointment = mysqli_fetch_assoc($result);

if ($appointment['patient_id'] != $patient_id) {
    die("Unauthorized access.");
}

if ($appointment['status'] === 'Confirmed') {
    header("Location: confirmation.php?appointment_id=$appointment_id");
    exit;
}

$amount = 100.00; // Fixed consultation fee

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = mysqli_real_escape_string($conn, trim($_POST['payment_method']));
    $amount = floatval($_POST['amount']);

    if ($payment_method === '') {
        $payment_method = 'Demo Payment';
    }
    if ($amount <= 0) {
        $amount = 100.00;
    }

    $transaction_id = 'TXN' . time() . rand(1000, 9999);
    $payment_status = 'Completed';
    $paid_at = date('Y-m-d H:i:s');

    $sql_payment = "INSERT INTO payments (appointment_id, amount, payment_method, payment_status, transaction_id, paid_at) VALUES ($appointment_id, $amount, '$payment_method', '$payment_status', '$transaction_id', '$paid_at')";

        if (mysqli_query($conn, $sql_payment)) {
            $sql_update = "UPDATE appointments SET status = 'Confirmed' WHERE appointment_id = $appointment_id";
            mysqli_query($conn, $sql_update);
            header("Location: confirmation.php?appointment_id=$appointment_id");
            exit;
        } else {
            $error = 'Payment failed. Please try again.';
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Health Care Appointment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="fas fa-credit-card"></i> Complete Payment</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Appointment ID:</strong></p>
                                <p><?php echo $appointment['appointment_id']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Doctor:</strong></p>
                                <p><?php echo htmlspecialchars($appointment['doctor_name']); ?></p>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Date:</strong></p>
                                <p><?php echo date('F j, Y', strtotime($appointment['appointment_date'])); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Time:</strong></p>
                                <p><?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?></p>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p><strong>Patient:</strong></p>
                                <p><?php echo htmlspecialchars($appointment['patient_name']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Consultation Fee:</strong></p>
                                <p>$<?php echo number_format($amount, 2); ?></p>
                            </div>
                        </div>

                        <form method="POST" action="payment.php?appointment_id=<?php echo $appointment_id; ?>">
                            <input type="hidden" name="amount" value="<?php echo number_format($amount, 2, '.', ''); ?>">

                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-wallet"></i> Payment Method</label>
                                <select class="form-select" name="payment_method">
                                    <option value="">Demo / Choose method</option>
                                    <option value="Credit Card">Credit Card</option>
                                    <option value="Debit Card">Debit Card</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Net Banking">Net Banking</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user"></i> Cardholder Name</label>
                                <input type="text" class="form-control" placeholder="Full name on card">
                            </div>

                            <div class="mb-3 row">
                                <div class="col-md-6">
                                    <label class="form-label"><i class="fas fa-credit-card"></i> Card Number</label>
                                    <input type="text" class="form-control" placeholder="0000 0000 0000 0000">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label"><i class="fas fa-calendar-alt"></i> Expiry</label>
                                    <input type="text" class="form-control" placeholder="MM/YY">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label"><i class="fas fa-lock"></i> CVV</label>
                                    <input type="password" class="form-control" placeholder="123">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-check-circle"></i> Pay $<?php echo number_format($amount, 2); ?>
                            </button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="doctors.php" class="text-secondary"><i class="fas fa-arrow-left"></i> Change Doctor / Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
mysqli_close($conn);
?>