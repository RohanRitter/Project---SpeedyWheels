<?php
$servername = "localhost";
$username = "rohanlocal";
$password = "`12345";
$dbname = "car_rental";

// Create connection to MySQL server
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hash the passwords of sample users
$adminPass = password_hash("admin123", PASSWORD_DEFAULT);
$johnPass = password_hash("password123", PASSWORD_DEFAULT);
$janePass = password_hash("mypassword", PASSWORD_DEFAULT);
$customerPass = password_hash("customer123", PASSWORD_DEFAULT); // I got lazy but new users will have their hash

// -------- SAMPLE USERS --------
$sql = "INSERT INTO users 
(username, email, password, phone, address, role, reset_token, reset_expiry) VALUES
('adminuser', 'admin@example.com', '$adminPass', '0123456789', '123 Admin Street', 'admin', NULL, NULL),
('john_doe', 'john@example.com', '$johnPass', '0987654321', '45 Customer Lane', 'customer', NULL, NULL),
('jane_smith', 'jane@example.com', '$janePass', '0712345678', '78 Rental Road', 'customer', NULL, NULL),
('alex_turner', 'alex@example.com', '$customerPass', '0723456789', '12 Main Street', 'customer', NULL, NULL),
('lisa_wong', 'lisa@example.com', '$customerPass', '0734567890', '34 Park Avenue', 'customer', NULL, NULL),
('michael_lee', 'michael@example.com', '$customerPass', '0745678901', '56 Hill Road', 'customer', NULL, NULL),
('sara_khan', 'sara@example.com', '$customerPass', '0756789012', '78 River Street', 'customer', NULL, NULL),
('david_jones', 'david@example.com', '$customerPass', '0767890123', '90 Ocean Drive', 'customer', NULL, NULL)
";

if ($conn->query($sql) === TRUE) {
    echo "Sample users inserted.<br>";
} else {
    echo "Error inserting users: " . $conn->error . "<br>";
}

// -------- SAMPLE BIKES --------
$sql = "INSERT INTO bikes (name, category, status, price_per_day, image, description) VALUES
('Yamaha R1', 'Sport', 'Available', 120.00, 'yamaha_r1.jpg', 'High performance sport bike.'),
('BMW GS 1250', 'Touring', 'Available', 150.00, 'bmw_gs_1250.jpg', 'Comfortable touring motorcycle.'),
('KTM 450 EXC', 'Offroad', 'Rented', 100.00, 'ktm_450_exc.jpg', 'Powerful offroad machine.'),
('Honda CBR1000RR', 'Sport', 'Available', 130.00, 'honda_cbr1000rr.jpg', 'Legendary CBR superbike.'),
('Honda CBR600RR', 'Sport', 'Available', 110.00, 'honda_cbr600rr.jpg', 'Popular mid-range sport bike.'),
('Honda CB500X', 'Touring', 'Available', 95.00, 'honda_cb500x.jpg', 'Versatile touring bike.'),
('Honda CRF450R', 'Offroad', 'Available', 105.00, 'honda_crf450r.jpg', 'Offroad beast.'),
('Kawasaki Ninja ZX-10R', 'Sport', 'Available', 125.00, 'kawasaki_ninja_zx10r.jpg', 'Superb performance.'),
('Suzuki GSX-R1000', 'Sport', 'Available', 128.00, 'suzuki_gsxr1000.jpg', 'Fast and agile.'),
('Ducati Panigale V4', 'Sport', 'Available', 140.00, 'ducati_panigale_v4.jpg', 'Italian masterpiece.'),
('Yamaha MT-07', 'Sport', 'Available', 90.00, 'yamaha_mt07.jpg', 'Naked sport fun.'),
('BMW R1250GS', 'Touring', 'Available', 155.00, 'bmw_r1250gs.jpg', 'Adventure touring.'),
('Triumph Tiger 900', 'Touring', 'Available', 145.00, 'triumph_tiger900.jpg', 'Adventure bike with comfort.'),
('KTM 390 Adventure', 'Touring', 'Available', 100.00, 'ktm_390_adventure.jpg', 'Lightweight touring.'),
('KTM 250 EXC', 'Offroad', 'Available', 98.00, 'ktm_250_exc.jpg', 'Trail ready.'),
('Honda CRF250R', 'Offroad', 'Available', 102.00, 'honda_crf250r.jpg', 'Trail & motocross machine.'),
('Suzuki DR-Z400S', 'Offroad', 'Available', 99.00, 'suzuki_drz400s.jpg', 'Reliable offroad bike.'),
('KTM 500 EXC', 'Offroad', 'Available', 110.00, 'ktm_500_exc.jpg', 'Powerful enduro.'),
('Yamaha Tenere 700', 'Touring', 'Available', 148.00, 'yamaha_tenere700.jpg', 'Adventure touring legend.'),
('Honda NC750X', 'Touring', 'Available', 120.00, 'honda_nc750x.jpg', 'Comfortable daily touring.')
";

if ($conn->query($sql) === TRUE) {
    echo "Sample bikes inserted.<br>";
} else {
    echo "Error inserting bikes: " . $conn->error . "<br>";
}

// -------- SAMPLE RENTALS --------
$sql = "INSERT INTO rentals (user_id, bike_id, rent_date, return_date, status, total_price) VALUES
(2, 3, '2025-09-15', '2025-09-20', 'Returned', 500.00),
(3, 1, '2025-09-18', NULL, 'Ongoing', 240.00),
(4, 4, '2025-09-19', NULL, 'Ongoing', 260.00),
(5, 7, '2025-09-20', '2025-09-22', 'Returned', 210.00)
";

if ($conn->query($sql) === TRUE) {
    echo "Sample rentals inserted.<br>";
} else {
    echo "Error inserting rentals: " . $conn->error . "<br>";
}

$conn->close();
?>
