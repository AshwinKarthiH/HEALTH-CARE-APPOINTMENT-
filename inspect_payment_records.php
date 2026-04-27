<?php
$conn = mysqli_connect('127.0.0.1', 'root', '', 'healthcare', 3307);
if (!$conn) {
    die('CONNERR:' . mysqli_connect_error());
}
$q = "SELECT a.appointment_id, a.status, a.patient_id, a.doctor_id, a.appointment_date, a.appointment_time, p.payment_id, p.amount, p.payment_status FROM appointments a LEFT JOIN payments p ON p.appointment_id = a.appointment_id ORDER BY a.appointment_id";
$res = mysqli_query($conn, $q);
if (!$res) {
    die('QUERYERR:' . mysqli_error($conn));
}
while ($row = mysqli_fetch_assoc($res)) {
    echo $row['appointment_id'] . '|' . $row['status'] . '|' . ($row['payment_id'] ? $row['payment_id'] : 'NULL') . '|' . ($row['amount'] !== null ? $row['amount'] : 'NULL') . '|' . ($row['payment_status'] ? $row['payment_status'] : 'NULL') . "\n";
}
mysqli_close($conn);
