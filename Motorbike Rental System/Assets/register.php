<?php
 session_start();
 include '../Include/db.php'; // Connect to the database
 ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>SpeedyWheels: Register</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>

<body>

    <main class="container d-flex flex-column justify-content-center align-items-center py-5"
        style="min-height: 100vh; background: linear-gradient(135deg, #701616, #cd0000);">
        <div class="col-12 col-sm-8 col-md-6 col-lg-4">
            <form class="form-signin text-center border border-3 border-black rounded px-4 pb-4" method="POST"
                action="./registerProcess.php">
                <img src="../Images/SpeedyWheels B.png" class="mt-3 mb-4 img-fluid mx-auto d-block"
                    style="max-width: 350px; height: auto;" alt="Company Logo">

                <!-- Username -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="username" id="floatingUsername" placeholder="Username"
                        required>
                    <label for="floatingUsername">Username</label>
                </div>

                <!-- Email -->
                <div class="form-floating mb-3">
                    <input type="email" class="form-control" name="email" id="floatingInput"
                        placeholder="name@example.com" required>
                    <label for="floatingInput">Email address</label>
                </div>

                <!-- Password -->
                <div class="form-floating mb-3">
                    <input type="password" class="form-control" name="password" id="floatingPassword"
                        placeholder="Password" required>
                    <label for="floatingPassword">Password</label>
                </div>

                <!-- Phone (optional) -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="phone" id="floatingPhone"
                        placeholder="Phone (optional)">
                    <label for="floatingPhone">Phone (optional)</label>
                </div>

                <!-- Address (optional) -->
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" name="address" id="floatingAddress"
                        placeholder="Address (optional)">
                    <label for="floatingAddress">Address (optional)</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" name="register" class="btn signin_btn w-100 py-2">Sign up</button>

                <!-- Support Section -->
                <div class="text-center mt-4">
                    <a href="./login.php" class="signin_link d-inline-block">
                        <p class="mb-2">Log In?</p>
                    </a>
                </div>
            </form>
        </div>
    </main>

    <?php include '../Include/footer.php'; ?>
</body>

</html>