<?php
session_start();
include '../Include/db.php';

// Initialize variables for form
$email = "";
$tokenGenerated = "";
$step = 1;

if (isset($_SESSION['forgot_email'])) {
    $email = $_SESSION['forgot_email'];
    $step = $_SESSION['forgot_step'] ?? 1;
}
if (isset($_SESSION['forgot_token'])) {
    $tokenGenerated = $_SESSION['forgot_token'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>SpeedyWheels: Forgot Password</title>
    <?php include '../Include/header.php'; ?>
    <link rel="stylesheet" href="./CSS/styles.css">
</head>
<body>
<main class="container d-flex flex-column justify-content-center align-items-center py-5"
      style="min-height: 100vh; background: linear-gradient(135deg, #701616, #cd0000);">
    <div class="col-12 col-sm-8 col-md-6 col-lg-4">
        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-info"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
        <?php endif; ?>

        <form method="POST" action="forgotPasswordProcess.php" class="form-signin text-center border border-3 border-black rounded px-4 pb-4">
            <img src="../Images/SpeedyWheels B.png" class="mt-3 mb-4 img-fluid mx-auto d-block"
                 style="max-width: 350px; height: auto;" alt="Company Logo">

            <?php if ($step == 1): ?>
                <!-- Step 1: Enter email -->
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    <label>Enter your registered email</label>
                </div>
                <button type="submit" name="generate_token" class="btn signin_btn w-100 py-2">Generate Password Reset Token</button>

            <?php elseif ($step == 2): ?>
                <!-- Step 2: Token + new password -->
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" readonly>
                    <label>Email</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="text" name="token" class="form-control" value="<?php echo htmlspecialchars($tokenGenerated); ?>" required>
                    <label>Reset Token (displayed for assingment)</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
                    <label>New Password</label>
                </div>

                <div class="form-floating mb-3">
                    <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
                    <label>Confirm Password</label>
                </div>

                <button type="submit" name="reset_password" class="btn signin_btn w-100 py-2">Reset Password</button>
            <?php endif; ?>
            <div class="text-center mt-4">
                <a href="./login.php" class="signin_link d-inline-block"><p class="mb-2">Back to Log In</p></a>
            </div>
        </form>

        
    </div>
</main>

<?php include '../Include/footer.php'; ?>
</body>
</html>
