<?php
include 'db.php';


$product_name = urldecode($_GET['product_name'] ?? '');
if(empty($product_name)){
    die("No product specified.");
}

// Fetch product
$stmt = $conn->prepare("SELECT * FROM products WHERE name = ?");
$stmt->bind_param("s", $product_name);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// If product not found
if(!$product){
    die("Product not found. Please check the product name.");
}
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];
    $image_url = $_POST['image_url'];

    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, unit=?, image_url=? WHERE name=?");
    $stmt->bind_param("sdsss", $name, $price, $unit, $image_url, $product_name);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();

}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>
<body>
<h1>Edit Product: <?= htmlspecialchars($product['name']); ?></h1>
<form method="POST">
<input type="text" name="name" value="<?= htmlspecialchars($product['name']); ?>" required><br>
<input type="number" step="0.01" name="price" value="<?= $product['price']; ?>" required><br>
<input type="text" name="unit" value="<?= htmlspecialchars($product['unit']); ?>" required><br>
<input type="text" name="image_url" value="<?= htmlspecialchars($product['image_url']); ?>" required><br>
<button type="submit">Save Changes</button>
</form>
<a href="admin.php">Cancel</a>
</body>
</html>
