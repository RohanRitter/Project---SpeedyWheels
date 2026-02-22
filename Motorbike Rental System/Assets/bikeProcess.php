<?php
session_start();
include '../Include/db.php';

// Check if user is logged in and admin
if(!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Upload image to uploads folder
function uploadImage($file) {
    $targetDir = "../Uploads/";
    $filename = basename($file["name"]);
    $targetFilePath = $targetDir . $filename;

    $fileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

    if(in_array($fileType, $allowedTypes)) {
        if(move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            return $filename;
        } else {
            return false;
        }
    } else {
        return false;
    }
}

// -------- ADD BIKE --------
if(isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price_per_day']);
    $status = 'Available';
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = uploadImage($_FILES['image']);
        if(!$image) die("Error uploading image.");
    } else {
        $image = 'default_bike.jpg'; // company logo for a fallback image
    }

    $sql = "INSERT INTO bikes (name, category, status, price_per_day, image, description)
            VALUES ('$name', '$category', '$status', $price, '$image', '$description')";

    if(mysqli_query($conn, $sql)) {
        header("Location: bikes.php"); // direct back to the bikes page
        exit();
    } else {
        echo "Error adding bike: " . mysqli_error($conn);
    }
}

// -------- DELETE BIKE --------
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM bikes WHERE id=$id";

    if(mysqli_query($conn, $sql)) {
        header("Location: bikes.php");  // direct back to the bikes page
        exit();
    } else {
        echo "Error deleting bike: " . mysqli_error($conn);
    }
}

// -------- EDIT BIKE --------
if(isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = floatval($_POST['price_per_day']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    if(isset($_FILES['image']) && $_FILES['image']['name'] != "") {
        $image = uploadImage($_FILES['image']);
        if(!$image) die("Error uploading image.");

        $sql = "UPDATE bikes SET
                name='$name',
                category='$category',
                status='$status',
                price_per_day=$price,
                description='$description',
                image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE bikes SET
                name='$name',
                category='$category',
                status='$status',
                price_per_day=$price,
                description='$description'
                WHERE id=$id";
    }

    if(mysqli_query($conn, $sql)) {
        header("Location: bikes.php");  // direct back to the bikes page
        exit();
    } else {
        echo "Error updating bike: " . mysqli_error($conn);
    }
}

?>
