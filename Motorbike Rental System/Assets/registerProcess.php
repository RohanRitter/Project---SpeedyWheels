<?php
    session_start();
    include '../Include/db.php'; // DB connection

    // -------- REGISTER USER --------
    if (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : NULL;
        $address = !empty($_POST['address']) ? trim($_POST['address']) : NULL;
        $role = 'customer';

        // Escape values to prevent someone from deleting my users table by accident (trying out a security practice)
        $usernameEscaped = mysqli_real_escape_string($conn, $username);
        $emailEscaped = mysqli_real_escape_string($conn, $email);
        $passwordEscaped = mysqli_real_escape_string($conn, $password);
        $phoneEscaped = $phone ? "'" . mysqli_real_escape_string($conn, $phone) . "'" : "NULL";
        $addressEscaped = $address ? "'" . mysqli_real_escape_string($conn, $address) . "'" : "NULL";
        $roleEscaped = mysqli_real_escape_string($conn, $role);

        // SQL insert
        $sql = "INSERT INTO users (username, email, password, phone, address, role) 
                VALUES ('$usernameEscaped', '$emailEscaped', '$passwordEscaped', $phoneEscaped, $addressEscaped, '$roleEscaped')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;
            header("Location: ../index.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
?>
