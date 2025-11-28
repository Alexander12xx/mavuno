<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $status = trim($_POST['status']);
    $delivery_date = !empty($_POST['delivery_date']) ? $_POST['delivery_date'] : null;

    // Prepare update query
    $stmt = $conn->prepare("UPDATE orders SET status = ?, delivery_date = ? WHERE id = ?");
    
    // If delivery_date is null, bind_param needs a variable, not direct null
    if ($delivery_date === null) {
        $delivery_date = null; // ensure it's a proper PHP null
    }

    $stmt->bind_param("ssi", $status, $delivery_date, $id);

    if ($stmt->execute()) {
        // Redirect back with success message
        header("Location: admin.php?msg=Order+Updated+Successfully");
        exit();
    } else {
        // Debugging info if something goes wrong
        echo "Error updating order: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: admin.php");
    exit();
}
