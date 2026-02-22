<?php
session_start();
include '../Include/db.php';

// Check if user is logged in if not force to login page
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Role check
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels: Rentals</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
    <style>
        .nav-tabs .nav-link {
            color: #000 !important;
        }

        .nav-tabs .nav-link.active {
            background-color: #f8f9fa !important;
        }
    </style>
</head>

<!-- Hero Section -->
<section class="hero text-center  mb-4 mx-3">
    <div class="container py-5">
        <h1 class="display-4 fw-normal">Choose your bike</h1>
        <p class="lead">We have bikes for diffrent uses: Sport riding, touring the country side and offroad</p>
    </div>
</section>

<!-- Main Content -->
<main class="container my-4">
    <!-- Admin View -->
    <?php if ($isAdmin): ?>
        <div class="container my-5">
            <h2>Manage Bikes</h2>
            <!-- Add Bike Form -->
            <form method="POST" action="./bikeProcess.php" enctype="multipart/form-data" class="mb-4 p-3 bg-light rounded shadow">
                <div class="row g-2">
                    <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Bike Name" required></div>
                    <div class="col-md-2">
                        <select name="category" class="form-control" required>
                            <option value="Sport">Sport</option>
                            <option value="Offroad">Offroad</option>
                            <option value="Touring">Touring</option>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="text" name="price_per_day" class="form-control" placeholder="Price" required></div>
                    <div class="col-md-3"><input type="file" name="image" class="form-control" required></div>
                    <div class="col-md-2"><button type="submit" name="add" class="btn btn-dark w-100">Add Bike</button></div>
                </div>
            </form>

            <!-- Bikes Table -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Price per day</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM bikes");
                while($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['category'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>R<?= $row['price_per_day'] ?></td>
                        <td><img src="../Uploads/<?= $row['image'] ?>" width="60"></td>
                        <td>
                            <a href="./bikeProcess.php?edit=<?= $row['id'] ?>" class="btn btn-primary btn-sm editBtn">Edit</a>
                            <a href="./bikeProcess.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this bike?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <!-- Modal to edit bikes -->
        <div class="modal fade" id="editBikeModal" tabindex="-1" aria-labelledby="editBikeModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <form method="POST" action="./bikeProcess.php" enctype="multipart/form-data" id="editBikeForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editBikeModalLabel">Edit Bike</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editBikeId">
                        <div class="mb-3">
                            <label for="editBikeName" class="form-label">Bike Name</label>
                            <input type="text" class="form-control" id="editBikeName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editBikeCategory" class="form-label">Category</label>
                            <select class="form-control" id="editBikeCategory" name="category" required>
                                <option value="Sport">Sport</option>
                                <option value="Offroad">Offroad</option>
                                <option value="Touring">Touring</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editBikePrice" class="form-label">Price per day</label>
                            <input type="text" class="form-control" id="editBikePrice" name="price_per_day" required>
                        </div>
                        <div class="mb-3">
                            <label for="editBikeStatus" class="form-label">Status</label>
                            <select class="form-control" id="editBikeStatus" name="status" required>
                                <option value="Available">Available</option>
                                <option value="Rented">Rented</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editBikeDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editBikeDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editBikeImage" class="form-label">Change Image (optional)</label>
                            <input type="file" class="form-control" id="editBikeImage" name="image">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
                </div>
            </div>
        </div>



    <!-- ------------------------------------------------- -->
    <!-- Customer View -->
     <!-- --------------------------------------------------w -->
    <?php if (!$isAdmin): ?>

    <!-- Category Tabs -->
    <ul class="nav nav-tabs mb-3" id="bikeCategories" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark active" id="sport-tab" data-bs-toggle="tab" data-bs-target="#sport" type="button" role="tab">Sport</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="offroad-tab" data-bs-toggle="tab" data-bs-target="#offroad" type="button" role="tab">Offroad</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="touring-tab" data-bs-toggle="tab" data-bs-target="#touring" type="button" role="tab">Touring</button>
        </li>
    </ul>

    <div class="tab-content pb-5" id="bikesTab">
        <!-- Sport -->
        <div class="tab-pane fade show active" id="sport" role="tabpanel">
            <h3>Sport Bikes</h3>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $sportBikes = $conn->query("SELECT * FROM bikes WHERE category='Sport'");
                while($bike = $sportBikes->fetch_assoc()):
                ?>
                <div class="col">
                    <div class="card shadow">
                        <img src="../Uploads/<?= $bike['image'] ?>" class="card-img-top" height="200">
                        <div class="card-body">
                            <h5 class="card-title"><?= $bike['name'] ?></h5>
                            <p>Status: <?= $bike['status'] ?></p>
                            <p>Price: R<?= $bike['price_per_day'] ?></p>
                            <p>Description: <?= $bike['description'] ?></p>
                            <?php if ($bike['status'] === 'Available'): ?>
                            <button type="button" class="btn btn-primary rentBtn" data-bike-id="<?= $bike['id'] ?>" data-bs-toggle="modal" data-bs-target="#bankModal">
                                Rent
                            </button>
                            <?php else: ?>
                            <button class="btn btn-secondary" disabled>Rented</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Offroad -->
        <div class="tab-pane fade" id="offroad" role="tabpanel">
            <h3>Offroad Bikes</h3>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $offroadBikes = $conn->query("SELECT * FROM bikes WHERE category='Offroad'");
                while($bike = $offroadBikes->fetch_assoc()):
                ?>
                <div class="col">
                    <div class="card shadow">
                        <img src="../Uploads/<?= $bike['image'] ?>" class="card-img-top" height="200">
                        <div class="card-body">
                            <h5 class="card-title"><?= $bike['name'] ?></h5>
                            <p>Status: <?= $bike['status'] ?></p>
                            <p>Price: R<?= $bike['price_per_day'] ?></p>
                            <p>Description: <?= $bike['description'] ?></p>
                            <?php if ($bike['status'] === 'Available'): ?>
                            <button type="button" class="btn btn-primary rentBtn" data-bike-id="<?= $bike['id'] ?>" data-bs-toggle="modal" data-bs-target="#bankModal">
                                Rent
                            </button>
                            <?php else: ?>
                            <button class="btn btn-secondary" disabled>Rented</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Touring -->
        <div class="tab-pane fade" id="touring" role="tabpanel">
            <h3>Touring Bikes</h3>
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $touringBikes = $conn->query("SELECT * FROM bikes WHERE category='Touring'");
                while($bike = $touringBikes->fetch_assoc()):
                ?>
                <div class="col">
                    <div class="card shadow">
                        <img src="../Uploads/<?= $bike['image'] ?>" class="card-img-top" height="200">
                        <div class="card-body">
                            <h5 class="card-title"><?= $bike['name'] ?></h5>
                            <p>Status: <?= $bike['status'] ?></p>
                            <p>Price: R<?= $bike['price_per_day'] ?></p>
                            <p>Description: <?= $bike['description'] ?></p>
                            <?php if ($bike['status'] === 'Available'): ?>
                            <button type="button" class="btn btn-primary rentBtn" data-bike-id="<?= $bike['id'] ?>" data-bs-toggle="modal" data-bs-target="#bankModal">
                                Rent
                            </button>
                            <?php else: ?>
                            <button class="btn btn-secondary" disabled>Rented</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

    </div>
    <?php endif; ?>

    <!-- Bank Details Modal pop up-->
    <div class="modal fade" id="bankModal" tabindex="-1" aria-labelledby="bankModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form method="POST" action="./rentBike.php" id="bankForm">
            <div class="modal-header">
            <h5 class="modal-title" id="bankModalLabel">Enter Bank Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <input type="hidden" name="id" id="bikeIdInput">
            <div class="mb-3">
                <label for="cardNumber" class="form-label">Card Number</label>
                <input type="text" class="form-control" id="cardNumber" name="card_number" required>
            </div>
            <div class="mb-3">
                <label for="expiryDate" class="form-label">Expiry Date</label>
                <input type="text" class="form-control" id="expiryDate" name="expiry_date" placeholder="MM/YY" required>
            </div>
            <div class="mb-3">
                <label for="cvv" class="form-label">CVV</label>
                <input type="text" class="form-control" id="cvv" name="cvv" required>
            </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Confirm Payment & Rent</button>
            </div>
        </form>
        </div>
    </div>
    </div>


  
</main>
<script>
    // 
    document.querySelectorAll('.editBtn').forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault(); // prevent default link behavior
            const row = button.closest('tr');

            // Fill modal fields with row data
            document.getElementById('editBikeId').value = row.cells[0].textContent;
            document.getElementById('editBikeName').value = row.cells[1].textContent;
            document.getElementById('editBikeCategory').value = row.cells[2].textContent;
            document.getElementById('editBikeStatus').value = row.cells[3].textContent;
            document.getElementById('editBikePrice').value = row.cells[4].textContent.replace('R', '');
            document.getElementById('editBikeDescription').value = row.cells[6].dataset.description || '';

            // Show the modal
            var editModal = new bootstrap.Modal(document.getElementById('editBikeModal'));
            editModal.show();
        });
    });



    // Pass bike ID to modal form
    document.querySelectorAll('.rentBtn').forEach(button => {
        button.addEventListener('click', () => {
            const bikeId = button.getAttribute('data-bike-id');
            document.getElementById('bikeIdInput').value = bikeId;
        });
    });
</script>


    <?php include '../Include/footer.php'; ?>