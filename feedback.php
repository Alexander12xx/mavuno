<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $message = $conn->real_escape_string($_POST['message']);
    $stmt = $conn->prepare("INSERT INTO feedback (name, message) VALUES (?, ?)") or die($conn->error);
    $stmt->bind_param('ss', $name, $message);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        echo 'Error: ' . $stmt->error;
    }
}
?>