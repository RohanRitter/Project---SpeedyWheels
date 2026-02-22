<?php
session_start();
include '../Include/db.php';

// --- Step 1: Generate token ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['generate_token'])) {
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "SELECT id FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Generate token and expiry
        $token = bin2hex(random_bytes(16));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $conn->query("UPDATE users SET reset_token='$token', reset_expiry='$expiry' WHERE email='$email'");

        $_SESSION['msg'] = "Token generated! Use it below to reset your password.";
        $_SESSION['forgot_email'] = $email;
        $_SESSION['forgot_token'] = $token;
        $_SESSION['forgot_step'] = 2;

    } else {
        $_SESSION['msg'] = "No account found with that email.";
        $_SESSION['forgot_step'] = 1;
    }

    header("Location: forgotPassword.php");
    exit();
}

// --- Step 2: Reset password ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset_password'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $token = $conn->real_escape_string($_POST['token']);
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    $sql = "SELECT id, reset_expiry FROM users WHERE email='$email' AND reset_token='$token'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $expiry = $row['reset_expiry'];

        if (strtotime($expiry) < time()) {
            $_SESSION['msg'] = "Token has expired. Please generate a new one.";
            $_SESSION['forgot_step'] = 1;
        } elseif ($newPassword !== $confirmPassword) {
            $_SESSION['msg'] = "Passwords do not match!";
            $_SESSION['forgot_step'] = 2;
            $_SESSION['forgot_email'] = $email;
            $_SESSION['forgot_token'] = $token;
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            echo "alert('Password successfully updated! You can now log in.');";
            $conn->query("UPDATE users SET password='$hashedPassword', reset_token=NULL, reset_expiry=NULL WHERE id=" . $row['id']);
            $_SESSION['success'] = "Password successfully updated! You can now log in.";
            unset($_SESSION['forgot_email'], $_SESSION['forgot_token'], $_SESSION['forgot_step']);
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['msg'] = "Invalid token or email. Please try again.";
        $_SESSION['forgot_step'] = 1;
    }

    header("Location: forgotPassword.php");
    exit();
}
?>
