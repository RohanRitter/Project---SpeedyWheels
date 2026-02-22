<?php
 session_start();
 include '../Include/db.php'; // Connect to the database
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels: Dashboard</title>
    <?php include '../Include/adminHeader.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>

<!-- Hero Section -->
<section class="hero text-center  mb-4 mx-3">
    <div class="container py-5">
        <h1 class="display-4 fw-normal">Welcome to the Admin Dashboard!</h1>
        <p class="lead">Need assistance? Our team is here to help you with any platform issues or questions.</p>
    </div>
</section>

<?php include '../Include/footer.php'; ?>