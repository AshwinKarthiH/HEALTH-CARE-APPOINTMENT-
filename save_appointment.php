<?php
include 'db.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['patient_id'])) {
        header('Location: patient_login.php');
        exit;
    }

    // Get form data
    $doctor_id = intval($_POST['doctor_id']);
    $patient_id = intval($_SESSION['patient_id']);
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // Check if the doctor is already booked at this time
    $sql_check = "SELECT * FROM appointments WHERE doctor_id = $doctor_id AND appointment_date = '$appointment_date' AND appointment_time = '$appointment_time'";
    $result_check = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($result_check) > 0) {
        echo "<script>alert('Sorry, this time slot is already booked. Please choose another time.'); window.location.href='book_appointment.php?doctor_id=$doctor_id';</script>";
        exit;
    } else {
        $sql_appointment = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES ($patient_id, $doctor_id, '$appointment_date', '$appointment_time', 'Pending Payment')";

        if (mysqli_query($conn, $sql_appointment)) {
            $appointment_id = mysqli_insert_id($conn);
            header("Location: payment.php?appointment_id=$appointment_id");
            exit();
        } else {
            echo "Error: " . $sql_appointment . "<br>" . mysqli_error($conn);
        }
    }
} else {
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>