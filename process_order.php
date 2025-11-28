<?php

// Start session first

if (session_status() == PHP_SESSION_NONE) {

    session_start();

}

// Enable error reporting

error_reporting(E_ALL);

ini_set('display_errors', 1);

include 'db.php';

if (!isLoggedIn()) {

    header('Location: user_login.php');

    exit();

}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $product_id = $_POST['product_id'] ?? '';

    $product_name = $_POST['product_name'] ?? '';

    $product_price = $_POST['product_price'] ?? '';

    $quantity = $_POST['quantity'] ?? '';

    $delivery_address = $_POST['delivery_address'] ?? '';

    $delivery_date = $_POST['delivery_date'] ?? '';

    $special_instructions = $_POST['special_instructions'] ?? '';

    

    // Debug received data

    error_log("Process Order - Product Price: " . $product_price);

    error_log("Process Order - Quantity: " . $quantity);

    

    // Calculate total amount - extract numeric value from quantity

    $quantity_value = floatval(preg_replace('/[^0-9.]/', '', $quantity));

    $price_value = floatval($product_price);

    

    // Ensure we have valid numbers

    if ($quantity_value <= 0) {

        $quantity_value = 1; // Default to 1 if invalid

    }

    

    $total_amount = $quantity_value * $price_value;

    

    error_log("Calculated Total: " . $total_amount);

    

    // Get user details

    $user_id = $_SESSION['user_id'];

    $user_query = $conn->prepare("SELECT fullname, phone FROM users WHERE id = ?");

    $user_query->bind_param("i", $user_id);

    $user_query->execute();

    $user_result = $user_query->get_result();

    $user = $user_result->fetch_assoc();

    $user_query->close();

    

    // Generate tracking code

    $tracking_code = generateTrackingCode();

    

    // Insert order

    $stmt = $conn->prepare("INSERT INTO orders (user_id, tracking_code, customer_name, product_name, price, quantity, total_amount, delivery_address, delivery_date, special_instructions, phone, location) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    

    if ($stmt) {

        $location = "Nairobi"; // Default location

        

        $stmt->bind_param("isssddisssss", 

            $user_id,

            $tracking_code,

            $user['fullname'],

            $product_name,

            $price_value,

            $quantity,

            $total_amount,

            $delivery_address,

            $delivery_date,

            $special_instructions,

            $user['phone'],

            $location

        );

        

        if ($stmt->execute()) {

            header('Location: user_dashboard.php?order_success=1&tracking_code=' . $tracking_code);

            exit();

        } else {

            error_log("Order insertion error: " . $stmt->error);

            echo "Error placing order: " . $stmt->error;

        }

        $stmt->close();

    } else {

        error_log("Statement preparation error: " . $conn->error);

        echo "Error preparing statement: " . $conn->error;

    }

} else {

    header('Location: index.php');

    exit();

}

?>