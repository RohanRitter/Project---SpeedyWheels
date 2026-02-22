<?php
 session_start();
 include '../Include/db.php'; // Connect to the database
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels: Customers</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>

<!-- Hero Section -->
<section class="hero text-center  mb-4 mx-3">
    <div class="container py-5">
        <h1 class="display-4 fw-normal">The Customers page</h1>
        <p class="lead">Below is all the current customers with their details listed.</p>
    </div>
</section>

<!-- Search Form -->
<section class="container py-3">
    <form method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Search by name or email"
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="customers.php" class="btn btn-secondary ms-2">Reset</a>
    </form>
</section>

<!-- Table of all the current customers -->
<section class="container py-5">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Role</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch all customers and allow searching for a specific customer via name or email
            $search = "";
            if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
                $search = trim($_GET['search']);
                $searchEscaped = mysqli_real_escape_string($conn, $search);
                $sql = "SELECT * FROM users 
                        WHERE role = 'customer' 
                        AND (username LIKE '%$searchEscaped%' OR email LIKE '%$searchEscaped%') 
                        ORDER BY id ASC"; // Sort the customers
                $result = mysqli_query($conn, $sql);
            } else {
                $sql = "SELECT * FROM users WHERE role = 'customer' ORDER BY id ASC";
                $result = mysqli_query($conn, $sql);
            }

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>". $row['id'] ."</td>";
                    echo "<td>". htmlspecialchars($row['username']) ."</td>";
                    echo "<td>". htmlspecialchars($row['email']) ."</td>";
                    echo "<td>". htmlspecialchars($row['phone']) ."</td>";
                    echo "<td>". htmlspecialchars($row['address']) ."</td>";
                    echo "<td>". $row['role'] ."</td>";
                    echo "<td>". $row['created_at'] ."</td>";
                    echo "<td>
                            <button 
                            class='btn btn-sm btn-primary me-2 editBtn'
                            data-id='". $row['id'] ."'
                            data-username='". htmlspecialchars($row['username'], ENT_QUOTES) ."'
                            data-email='". htmlspecialchars($row['email'], ENT_QUOTES) ."'
                            data-phone='". htmlspecialchars($row['phone'], ENT_QUOTES) ."'
                            data-address='". htmlspecialchars($row['address'], ENT_QUOTES) ."'
                            data-bs-toggle='modal' 
                            data-bs-target='#editCustomerModal'>
                            Edit
                            </button>
                            <a href='deleteCustomer.php?id=". $row['id'] ."' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this customer?');\">Delete</a>
                        </td>";
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>No customers found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="editCustomer.php" id="editCustomerForm">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editCustomerModalLabel">Edit Customer</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="editCustomerId">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" id="editUsername" required>
          </div>
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" id="editEmail" required>
          </div>
          <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" id="editPhone">
          </div>
          <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" id="editAddress">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="update" class="btn btn-success">Save Changes</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.editBtn');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('editCustomerId').value = this.dataset.id;
                document.getElementById('editUsername').value = this.dataset.username;
                document.getElementById('editEmail').value = this.dataset.email;
                document.getElementById('editPhone').value = this.dataset.phone;
                document.getElementById('editAddress').value = this.dataset.address;
            });
        });
    });
</script>

<?php include '../Include/footer.php'; ?>