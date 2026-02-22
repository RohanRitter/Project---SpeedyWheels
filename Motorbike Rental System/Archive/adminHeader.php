<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="shortcut icon" href="../Images/SpeedyWheels B.png" type="image/x-icon">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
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
</style>
</head>

<body>
    <!-- Navbar -->
    <nav class="py-2 bg-body-tertiary border-bottom" style="background: linear-gradient(135deg, #701616, #cd0000);">
        <div class="container d-flex flex-wrap topnav">
            <ul class="nav me-auto">
                <li class="nav-item">
                    <a href="../index.php" class="nav-link link-body-emphasis px-2 text-white active"
                        aria-current="page">Home</a>
                </li>
                <li class="nav-item"><a href="../Assets/rentals.php"
                        class="nav-link link-body-emphasis text-white px-2">Rentals</a>
                </li>
                <li class="nav-item"><a href="../Assets/customers.php"
                        class="nav-link link-body-emphasis text-white px-2">Customers</a>
                </li>
                <li class="nav-item"><a href="../Assets/adminDashboard.php"
                        class="nav-link link-body-emphasis text-white px-2">Dashboard</a>
                </li>
            </ul>
            <ul class="nav">
                <?php if(isset($_SESSION['username'])): ?>
                <li class="nav-item">
                    <a href="../Assets/logout.php" class="nav-link link-body-emphasis px-2 text-white">Logout</a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a href="../Assets/login.php" class="nav-link link-body-emphasis px-2 text-white">Login</a>
                </li>
                <li class="nav-item">
                    <a href="../Assets/register.php" class="nav-link link-body-emphasis px-2 text-white">Sign up</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <header class="py-3">
        <div class="container d-flex flex-wrap justify-content-center">
            <div class="d-flex align-items-center mb-3 mb-lg-0 me-lg-auto">
                <img src="../Images/SpeedyWheels.png" width="80" alt="Company Logo" class="me-2">
                <span class="fs-4">SpeedyWheels Car Rentals</span>
            </div>
            <p class="pt-4 font-weight-bold">
                Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?>
            </p>
        </div>
    </header>