<?php
include 'config/connection.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action == "approve") {
    $code = "RES-" . date("Y") . "-" . str_pad($id, 3, "0", STR_PAD_LEFT);

    $stmt = $conn->prepare("UPDATE reservations SET status='Approved', code=? WHERE reservation_id=?");
    $stmt->bind_param("si", $code, $id);
    $stmt->execute();

    echo "<script>alert('Reservation Approved! Code: $code'); window.location='admin_notifications.php';</script>";
}

elseif ($action == "reject") {
    $reason = $conn->real_escape_string($_GET['reason']);

    $stmt = $conn->prepare("UPDATE reservations SET status='Rejected', remarks=? WHERE reservation_id=?");
    $stmt->bind_param("si", $reason, $id);
    $stmt->execute();

    echo "<script>alert('Reservation Rejected!'); window.location='admin_notifications.php';</script>";
}

$conn->close();
?>
