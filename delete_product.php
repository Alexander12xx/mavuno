<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $product_name = $_POST['product_name'] ?? '';
    if(!empty($product_name)){
        $stmt = $conn->prepare("DELETE FROM products WHERE name = ?");
        $stmt->bind_param("s", $product_name);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin.php");
    exit();
}
?>
