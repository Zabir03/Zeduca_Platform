<?php
// php/process_login.php

require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: ../login.php?error=empty");
        exit();
    }

    // Fetch user from the database
    $stmt = $conn->prepare("SELECT id, username, password, profile_picture FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $db_username, $db_password, $db_profile_picture);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $db_password)) {
            // Password is correct, start the session
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $db_username;
            $_SESSION['profile_picture'] = $db_profile_picture;

            // Update last_login timestamp
            $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $update_stmt->bind_param("i", $id);
            $update_stmt->execute();
            $update_stmt->close();

            header("Location: ../main-page.php");
            exit();
        } else {
            header("Location: ../login.php?error=invalid");
            exit();
        }
    } else {
        header("Location: ../login.php?error=invalid");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>