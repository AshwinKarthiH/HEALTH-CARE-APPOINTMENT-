<?php
include 'db.php';
header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'Endpoint not found'];
echo json_encode($response);
exit;
?>