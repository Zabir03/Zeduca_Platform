<?php
// php/db_connect.php

$db_host = 'localhost';
$db_user = 'root'; // Your database username
$db_pass = '';     // Your database password
$db_name = 'zeduca_db';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start the session on every page that includes this file
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>