<?php
session_start();
include '../Include/db.php';

// --- Only admins can access ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Handle form submission
if (isset($_POST['update'])) {
    $id = intval($_POST['id']); // Get ID from POST
    $newUsername = trim($_POST['username']);
    $newEmail = trim($_POST['email']);
    $newPhone = trim($_POST['phone']);
    $newAddress = trim($_POST['address']);

    $updateStmt = $conn->prepare("UPDATE users SET username=?, email=?, phone=?, address=? WHERE id=?");
    $updateStmt->bind_param("ssssi", $newUsername, $newEmail, $newPhone, $newAddress, $id);

    if ($updateStmt->execute()) {
        $_SESSION['success'] = "Customer updated successfully.";
        header("Location: customers.php");
        exit();
    } else {
        $error = "Error updating customer: " . $conn->error;
    }
    $updateStmt->close();
}
$conn->close();
?>