

<?php include './rentalsProcess.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>SpeedyWheels: Rentals</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>
<body>

<!-- Hero Section -->
<section class="hero text-center mb-4 mx-3">
    <div class="container py-5">
        <h1 class="display-4 fw-normal">Manage Rentals page</h1>
        <p class="lead">Here you can manage rentals.</p>
    </div>
</section>

<div class="container">

    <!-- Success/Errors -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <!-- Filter Section -->
    <form method="GET" class="mb-4">
        <label for="status">Filter by Status:</label>
        <select name="status" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="Ongoing" <?php if ($statusFilter == "Ongoing") echo "selected"; ?>>Ongoing</option>
            <option value="Returned" <?php if ($statusFilter == "Returned") echo "selected"; ?>>Returned</option>
        </select>
    </form>

    <!-- Rentals Table -->
    <h3>All Rentals</h3>
    <table cellpadding="8" class="table table-striped">
        <thead>
            <tr>
                <th>Bike</th>
                <th>Customer</th>
                <th>Rental Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rentals->num_rows > 0): ?>
                <?php while ($row = $rentals->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['bike']); ?></td>
                        <td><?php echo htmlspecialchars($row['customer']); ?></td>
                        <td><?php echo htmlspecialchars($row['rent_date']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>
                        <td>
                            <?php if ($row['status'] == 'Ongoing'): ?>
                                <a href="rentalsProcess.php?return_id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Mark Returned</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5">No rentals found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Add Rental Form -->
    <h3>Add New Rental</h3>
    <form method="POST" action="rentalsProcess.php" class="mb-5">
        <div>
            <label for="bike_id">Bike:</label>
            <select name="bike_id" required>
                <?php while ($bike = $bikes->fetch_assoc()): ?>
                    <option value="<?php echo $bike['id']; ?>"><?php echo $bike['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div>
            <label for="user_id">Customer:</label>
            <select name="user_id" required>
                <?php while ($cust = $customers->fetch_assoc()): ?>
                    <option value="<?php echo $cust['id']; ?>"><?php echo $cust['username']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" name="add_rental" class="btn btn-primary mt-2">Add Rental</button>
    </form>
</div>

<?php include '../Include/footer.php'; ?>
</body>
</html>
