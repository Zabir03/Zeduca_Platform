<?php
// php/update_profile.php

require 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Basic Info
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    // Education Info
    $current_course = $_POST['current_course'];
    $enrolled_classes = $_POST['enrolled_classes'];
    $completed_courses = $_POST['completed_courses'];
    $grades = $_POST['grades'];

    // Skills & Interests
    $interests = $_POST['interests'];
    $skills = $_POST['skills'];
    $certifications = $_POST['certifications'];

    // Handle profile picture upload
    $profile_picture = $_SESSION['profile_picture']; // Keep old one if not updated
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "../uploads/";
        // Create a unique file name to prevent overwriting
        $file_extension = pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid('user' . $user_id . '_') . '.' . $file_extension;
        $target_file = $target_dir . $file_name;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture = $file_name;
            $_SESSION['profile_picture'] = $profile_picture; // Update session
        }
    }

    $stmt = $conn->prepare("UPDATE users SET 
        full_name = ?, username = ?, email = ?, phone = ?, gender = ?, dob = ?, profile_picture = ?,
        current_course = ?, enrolled_classes = ?, completed_courses = ?, grades = ?,
        interests = ?, skills = ?, certifications = ?
        WHERE id = ?");

    $stmt->bind_param("ssssssssssssssi", 
        $full_name, $username, $email, $phone, $gender, $dob, $profile_picture,
        $current_course, $enrolled_classes, $completed_courses, $grades,
        $interests, $skills, $certifications,
        $user_id
    );

    if ($stmt->execute()) {
        $_SESSION['username'] = $username; // Update username in session if changed
        // ** REDIRECT TO THE NEW VIEW PAGE ON SUCCESS **
        header('Location: ../view_profile.php?success=updated');
    } else {
        // If there's an error, send the user back to the edit page
        header('Location: ../profile.php?error=updatefailed');
    }

    $stmt->close();
    $conn->close();
}
?>