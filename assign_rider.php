<?php
session_start();
include 'db.php'; // provides $conn (MySQLi)

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = intval($_POST['order_id']);
    $rider_id = intval($_POST['rider_id']);

    if ($order_id > 0 && $rider_id > 0) {
        // Assign rider
        $stmt = $conn->prepare("UPDATE orders SET rider_id = ?, status = 'On Delivery' WHERE id = ?");
        $stmt->bind_param("ii", $rider_id, $order_id);

        if ($stmt->execute()) {
            // Fetch rider phone
            $stmt2 = $conn->prepare("SELECT phone, name FROM riders WHERE id = ?");
            $stmt2->bind_param("i", $rider_id);
            $stmt2->execute();
            $rider = $stmt2->get_result()->fetch_assoc();

            // Fetch order details
            $stmt3 = $conn->prepare("SELECT customer_name, product_name, quantity, location, phone 
                                     FROM orders WHERE id = ?");
            $stmt3->bind_param("i", $order_id);
            $stmt3->execute();
            $order = $stmt3->get_result()->fetch_assoc();

            // Prefilled WhatsApp message
            $message = urlencode("Hello " . $rider['name'] . ",\n\nYou have been assigned a new delivery.\n\nOrder #" . $order_id . 
                "\nCustomer: " . $order['customer_name'] . 
                "\nProduct: " . $order['product_name'] . " x " . $order['quantity'] . 
                "\nLocation: " . $order['location'] . 
                "\nCustomer Phone: " . $order['phone'] . "\n\nPlease proceed with delivery.");

            $wa_link = "https://wa.me/" . $rider['phone'] . "?text=" . $message;

            // Redirect back with success & WA link
            header("Location: admin.php?msg=Rider assigned successfully&wa=" . urlencode($wa_link));
            exit();
        } else {
            header("Location: admin.php?msg=Error assigning rider");
            exit();
        }
    } else {
        header("Location: admin.php?msg=Invalid data");
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}