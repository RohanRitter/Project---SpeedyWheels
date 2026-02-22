<?php
// only run this script once as this creates the tables and database

$servername = "localhost";
$username = "rohanlocal";
$password = "`12345";
$dbname = "car_rental";

// Create connection to MySQL server
$conn = new mysqli($servername, $username, $password);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create the database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' created successfully.<br>";
} else {
    echo "Error creating database: " . $conn->error;
}

// Select the database
$conn->select_db($dbname);

// -------- USERS TABLE --------
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expiry DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB"; // Use InnoDB for foreign key support
if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully.<br>";
} else {
    echo "Error creating 'users' table: " . $conn->error . "<br>";
}

// -------- BIKES TABLE --------
$sql = "CREATE TABLE IF NOT EXISTS bikes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Sport','Touring','Offroad') NOT NULL,
    status ENUM('Available','Rented','Unavailable') NOT NULL DEFAULT 'Unavailable',
    price_per_day DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB"; // Use InnoDB for foreign key support
if ($conn->query($sql) === TRUE) {
    echo "Table 'bikes' created successfully.<br>";
} else {
    echo "Error creating 'bikes' table: " . $conn->error . "<br>";
}

// -------- RENTALS TABLE --------
$sql = "CREATE TABLE IF NOT EXISTS rentals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bike_id INT NOT NULL,
    rent_date DATE NOT NULL,
    return_date DATE,
    status ENUM('Ongoing','Returned') NOT NULL DEFAULT 'Ongoing',
    total_price DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bike_id) REFERENCES bikes(id) ON DELETE CASCADE
) ENGINE=InnoDB"; // Use InnoDB for foreign key support
if ($conn->query($sql) === TRUE) {
    echo "Table 'rentals' created successfully.<br>";
} else {
    echo "Error creating 'rentals' table: " . $conn->error . "<br>";
}

$conn->close();
?>
