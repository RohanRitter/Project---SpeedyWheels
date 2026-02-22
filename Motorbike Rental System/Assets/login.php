<?php
 session_start();
 include '../Include/db.php'; // Connect to the database
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels: Login</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>




<!-- Body Section -->
<main class="container d-flex flex-column justify-content-center align-items-center py-5"
    style="min-height: 100vh; background: linear-gradient(135deg, #701616, #cd0000);">
    <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <form method="POST" action="../Assets/loginProcess.php"
            class="form-signin text-center border border-3 border-black rounded px-4 pb-4">
            <img src="../Images/SpeedyWheels B.png" class="mt-3 mb-4 img-fluid mx-auto d-block"
                style="max-width: 350px; height: auto;" alt="Company Logo">

            <!-- Error message (if any) -->
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                        echo $_SESSION['error']; 
                        unset($_SESSION['error']); 
                    ?>
                </div>
            <?php endif; ?>

            <div class="form-floating mb-3">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                <label for="floatingInput">Email address</label>
            </div>

            <div class="form-floating mb-3">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
            </div>

            <!-- Submit button -->
            <button type="submit" name="login" class="btn signin_btn w-100 py-2">Log In</button>

            <!-- Support Section -->
            <div class="text-center mt-4">
                <a href="../Assets/forgotPassword.php" class="signin_link d-inline-block">
                    <p class="mb-2">Forgot Password?</p>
                </a>
                <br>
                <a href="../Assets/register.php" class="signin_link d-inline-block">
                    <p class="mb-2">Don't have an account? Sign Up</p>
                </a>
            </div>
        </form>
    </div>
</main>


<?php include '../Include/footer.php'; ?>