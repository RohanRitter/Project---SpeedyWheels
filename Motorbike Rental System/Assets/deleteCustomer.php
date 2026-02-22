<?php
session_start();
include '../Include/db.php';

// --- Only admins can access ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Check user ID
if (!isset($_GET['id'])) {
    header("Location: customers.php");
    exit();
}

$id = intval($_GET['id']); // sanitize input

// Delete user with direct query
$sql = "DELETE FROM users WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    $_SESSION['success'] = "Customer deleted successfully.";
} else {
    $_SESSION['error'] = "Error deleting customer: " . $conn->error;
}

header("Location: customers.php");
exit();
?>