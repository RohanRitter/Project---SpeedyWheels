<?php
session_start();
include '../Include/db.php';

// Make sure user is logged in and a bike was chosen
if (isset($_POST['id']) && isset($_SESSION['user_id'])) {
    $bike_id = intval($_POST['id']);
    $user_id = intval($_SESSION['user_id']);

    // Insert into rentals with correct status
    $sqlinsert = "INSERT INTO rentals (bike_id, user_id, rent_date, status) 
             VALUES ($bike_id, $user_id, NOW(), 'Ongoing')";
    if (!$conn->query($sqlinsert)) {
        $_SESSION['error'] = "Error creating rental: " . $conn->error;
        header("Location: bikes.php");
        exit();
    }

    // Update bike status
    $sqlupdate = "UPDATE bikes SET status='Rented' WHERE id = $bike_id";
    if (!$conn->query($sqlupdate)) {
        $_SESSION['error'] = "Error updating bike status: " . $conn->error;
        header("Location: bikes.php");
        exit();
    }

    $_SESSION['success'] = "Bike rented successfully!";
    header("Location: bikes.php");
    exit();
} else {
    $_SESSION['error'] = "Something went wrong. Please try again.";
    header("Location: bikes.php");
    exit();
}
?>
