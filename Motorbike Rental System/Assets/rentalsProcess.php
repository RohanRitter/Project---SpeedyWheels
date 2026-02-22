<?php
session_start();
include '../Include/db.php'; // Make sure database connection exists

// --- Handle Add Rental ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_rental'])) {
    $bike_id = intval($_POST['bike_id']);
    $user_id = intval($_POST['user_id']);
    $rent_date = date("Y-m-d");
    $status = 'Ongoing';

    // Insert rental
    $sql = "INSERT INTO rentals (bike_id, user_id, rent_date, status) 
            VALUES ($bike_id, $user_id, '$rent_date', '$status')";
    $conn->query($sql);

    // Mark bike as Rented
    $conn->query("UPDATE bikes SET status = 'Rented' WHERE id = $bike_id");

    $_SESSION['success'] = "Rental added successfully!";
    header("Location: rentals.php");
    exit();
}

// --- Handle Return Rental ---
if (isset($_GET['return_id'])) {
    $rental_id = intval($_GET['return_id']);

    // Get bike ID before updating
    $bikeResult = $conn->query("SELECT bike_id FROM rentals WHERE id = $rental_id");
    $bikeRow = $bikeResult->fetch_assoc();
    $bike_id = $bikeRow['bike_id'];

    // Update rental status
    $conn->query("UPDATE rentals SET status='Returned', return_date = CURDATE() WHERE id=$rental_id");

    // Mark bike Available again
    if ($bike_id) {
        $conn->query("UPDATE bikes SET status = 'Available' WHERE id = $bike_id");
    }

    $_SESSION['success'] = "Rental marked as returned!";
    header("Location: rentals.php");
    exit();
}

// --- Fetch Rentals with Filter ---
$statusFilter = "";
if (isset($_GET['status']) && in_array($_GET['status'], ['Ongoing', 'Returned'])) {
    $statusFilter = $_GET['status'];
    $sql = "SELECT rentals.id, bikes.name AS bike, users.username AS customer, rentals.rent_date, rentals.return_date, rentals.status 
            FROM rentals
            JOIN bikes ON rentals.bike_id = bikes.id
            JOIN users ON rentals.user_id = users.id
            WHERE rentals.status = '$statusFilter'
            ORDER BY rentals.rent_date DESC";
    $rentals = $conn->query($sql);
} else {
    $sql = "SELECT rentals.id, bikes.name AS bike, users.username AS customer, rentals.rent_date, rentals.return_date, rentals.status 
            FROM rentals
            JOIN bikes ON rentals.bike_id = bikes.id
            JOIN users ON rentals.user_id = users.id
            ORDER BY rentals.rent_date DESC";
    $rentals = $conn->query($sql);
}

// --- Fetch dropdown data ---
$bikes = $conn->query("SELECT id, name FROM bikes WHERE status = 'Available'");
$customers = $conn->query("SELECT id, username FROM users WHERE role='customer'");
