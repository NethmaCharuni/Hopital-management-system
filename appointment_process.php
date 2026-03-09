<?php
// appointment_process.php - Save an appointment
session_start();
require 'db.php';

// If using patient sessions, ensure patient is logged in
$patient_id = $_SESSION['patient_id'] ?? null;

// If no session, allow patient_id via POST (for simple forms)
if (!$patient_id) {
    $patient_id = $_POST['patient_id'] ?? null;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Use POST method only.";
    exit;
}

// Get form inputs safely
$fullname = $_POST['fullname'] ?? '';
$emailaddress = $_POST['emailaddress'] ?? '';
$phonenumber = $_POST['phonenumber'] ?? '';
$selectdoctor = $_POST['selectdoctor'] ?? '';
$selectdate = $_POST['selectdate'] ?? '';
$selecttime = $_POST['selecttime'] ?? '';

// Validate required fields
if (empty($fullname) || empty($emailaddress) || empty($phonenumber) || empty($selectdoctor) || empty($selectdate) || empty($selecttime)) {
    echo "Missing required fields.";
    exit;
}

// Prepare and insert data into database
try {
    $stmt = $pdo->prepare("INSERT INTO appointments (fullname, emailaddress, phonenumber, selectdoctor, selectdate, selecttime) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $emailaddress, $phonenumber, $selectdoctor, $selectdate, $selecttime]);
    echo "✅ Appointment booked successfully.";
} catch (PDOException $e) {
    echo "❌ Database error: " . $e->getMessage();
}
?>
