<?php

// Database configuration for InfinityFree

$servername = "sql103.infinityfree.com";

$username = "if0_39957543";

$password = "K5J6omBgpx5wCQ9";

$dbname = "if0_39957543_mavuno_farm";

// Create connection

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection

if ($conn->connect_error) {

    die("Connection failed: " . $conn->connect_error);

}

// Set charset to utf8

$conn->set_charset("utf8");

// Function to generate unique tracking code

function generateTrackingCode() {

    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    $code = 'MV';

    for ($i = 0; $i < 6; $i++) {

        $code .= $characters[rand(0, strlen($characters) - 1)];

    }

    return $code;

}

// Check if user is logged in

function isLoggedIn() {

    return isset($_SESSION['user_id']);

}

// Get current user ID

function getCurrentUserId() {

    return $_SESSION['user_id'] ?? null;

}

// Check if admin is logged in

function isAdminLoggedIn() {

    return isset($_SESSION['admin_logged_in']);

}

// Check if rider is logged in

function isRiderLoggedIn() {

    return isset($_SESSION['rider_logged_in']);

}

?>