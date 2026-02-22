<?php
 session_start();
 include './Include/db.php'; // Connect to the database

// Total bikes
$totalBikes = $conn->query("SELECT COUNT(*) AS total FROM bikes")->fetch_assoc()['total'];
// Available bikes
$availableBikes = $conn->query("SELECT COUNT(*) AS total FROM bikes WHERE status='Available'")->fetch_assoc()['total'];
// Rented bikes
$rentedBikes = $conn->query("SELECT COUNT(*) AS total FROM bikes WHERE status='Rented'")->fetch_assoc()['total'];
// Total customers
$totalCustomers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='customer'")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels Bike Rentals</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./Images/SpeedyWheels B.png" type="image/x-icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Quantico:wght@400&family=Commissioner:wght@400&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./Assets/CSS/styles.css">
    <style>
    /* Navbar */
    .nav-link {
        color: #ffffffff !important;
        letter-spacing: 0.5px;
        transition: letter-spacing 0.2s ease;
    }

    .nav-link:hover,
    .nav-link:focus {
        letter-spacing: 1px;
        color: #ffffffff !important;
    }
    
    .bg-white.shadow.rounded:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }

    .carousel-caption {
        background-color: rgba(17, 11, 11, 0.48);
    }

    .carousel-caption.top-end {
        top: 0;
        right: 0;
        left: auto;
        bottom: auto;
        text-align: right;
    }

    .carousel-caption.bottom-end {
        bottom: 0;
        right: 0;
        left: auto;
        top: auto;
        text-align: right;
    }

    .carousel-caption.bottom-start {
        bottom: 0;
        left: 0;
        right: auto;
        top: auto;
        text-align: left;
    }

    .carousel-caption {
        position: absolute;
    }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="py-2 bg-body-tertiary border-bottom" style="background: linear-gradient(135deg, #701616, #cd0000);">
        <div class="container d-flex flex-wrap">
            <ul class="nav me-auto">
                <li class="nav-item">
                    <a href="./index.php" class="nav-link text-white active">Home</a>
                </li>
                <li class="nav-item">
                    <a href="./Assets/bikes.php" class="nav-link text-white">Bikes</a>
                </li>

                 <!-- Only admin sees this -->
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a href="./Assets/rentals.php" class="nav-link text-white">Rentals</a>
                    </li>
                    <li class="nav-item">
                        <a href="./Assets/customers.php" class="nav-link text-white">Customers</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="nav">
                <?php if(isset($_SESSION['username'])): ?>
                <li class="nav-item">
                    <a href="./Assets/logoutProcess.php"
                    class="nav-link link-body-emphasis px-2 text-white">Logout</a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a href="./Assets/login.php" class="nav-link link-body-emphasis px-2 text-white">Login</a>
                </li>
                <li class="nav-item">
                    <a href="./Assets/register.php" class="nav-link link-body-emphasis px-2 text-white">Sign up</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <header class="py-3">
        <div class="container d-flex flex-wrap justify-content-center">
            <div class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto">
                <img src="./Images/SpeedyWheels.png" width="80" alt="Company Logo" class="me-2">
                <h1 class="fs-3">SpeedyWheels Bike Rentals</h1>
            </div>
            <p class="pt-4 font-weight-bold">
                Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>
            </p>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero text-center  mb-4 mx-3">
        <div class="container py-5">
            <h1 class="display-4 fw-normal">Welcome to the SpeedyWheels Bike Rentals!</h1>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container my-4">
        <!-- Company Performance Stats -->
        <section class="container my-4">
            <div class="row text-center g-3">
                <div class="col-md-3">
                    <div class="p-4 bg-white shadow rounded">
                        <h2><?php echo $totalBikes; ?></h2>
                        <p>Total Bikes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white shadow rounded">
                        <h2><?php echo $availableBikes; ?></h2>
                        <p>Available Bikes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white shadow rounded">
                        <h2><?php echo $rentedBikes; ?></h2>
                        <p>Rented Bikes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 bg-white shadow rounded">
                        <h2><?php echo $totalCustomers; ?></h2>
                        <p>Total Customers</p>
                    </div>
                </div>
            </div>
        </section>


        <!-- Bike Rental Carousel -->
        <div id="bikeRentalCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner">

                <!-- Sport Bike Slide -->
                <div class="carousel-item active">
                    <img src="./Images/Carousal/1.png" class="d-block w-100" alt="Sport Bike">
                    <div class="carousel-caption top-end text-light p-3 rounded">
                        <h2>Feel the Rush: Ride the Honda RR</h2>
                        <p>Experience speed like never before. Rent our Honda RR and conquer the streets with
                            adrenaline-pumping performance and sleek design.</p>
                        <a class="btn btn-danger" href="./Assets/login.php">Sign up Today</a>
                    </div>
                </div>

                <!-- Off-Road Slide -->
                <div class="carousel-item">
                    <img src="./Images/Carousal/2.png" class="d-block w-100" alt="Off-Road Bike">
                    <div class="carousel-caption top-end text-light p-3 rounded">
                        <h2>Tame Any Terrain</h2>
                        <p>Adventure awaits off the beaten path. Grab our off-road bikes and explore rugged trails,
                            mountains, and forests—perfect for thrill-seekers and nature lovers.</p>
                        <a class="btn btn-success" href="./Assets/bikes.php">Your Choice</a>
                    </div>
                </div>

                <!-- Harley Davidson Slide -->
                <div class="carousel-item">
                    <img src="./Images/Carousal/3.png" class="d-block w-100" alt="Harley Davidson">
                    <div class="carousel-caption bottom-start text-light p-3 rounded">
                        <h2>Cruise in Classic Style</h2>
                        <p>Enjoy the open road with iconic comfort. Rent a Harley Davidson and take your country escape
                            to the next level—freedom, style, and unforgettable rides.</p>
                        <a class="btn btn-light" href="./Assets/bikes.php">Browse Gallery</a>
                    </div>
                </div>

            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#bikeRentalCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bikeRentalCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </main>

    <!-- Footer -->
    <div class="container">
        <footer class="d-flex flex-wrap justify-content-between align-items-center pt-3 my-4 border-top">
            <p class="col-md-4 mb-0 text-body-secondary">© 2025 Company, Inc</p>
            <div class="col-md-4 d-flex align-items-center justify-content-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none"
                aria-label="Bootstrap">
                <img src="./Images/SpeedyWheels B.png" width="40" height="auto" alt="Company Logo">
            </div>
            <!-- Social Media links -->
            <div class="d-flex justify-content-center mt-2">
                <ul class="nav list-unstyled align-items-center mb-0">
                    <li class="ms-3">
                        <a href="#" aria-label="LinkedIn">
                            <img src="./Images/Social Media Images/linkedin.png" height="40" alt="LinkedIn">
                        </a>
                    </li>
                    <li class="ms-3">
                        <a href="#" aria-label="Instagram">
                            <img src="./Images/Social Media Images/instagram.png" height="40" alt="Instagram">
                        </a>
                    </li>
                    <li class="ms-3">
                        <a href="#" aria-label="Facebook">
                            <img src="./Images/Social Media Images/facebook.png" height="40" alt="Facebook">
                        </a>
                    </li>
                </ul>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="SpeedyWheels/Assets/JS/script.js"></script>
</body>

</html>