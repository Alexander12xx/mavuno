<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];

    $image_url = null;

    // Case 1:  URL
    if (!empty($_POST['image_url'])) {
        $image_url = $_POST['image_url'];
    }

    // Case 2:file
    if (!empty($_FILES['image_file']['name'])) {
        $target_dir = "images/"; // <-- save in images folder
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["image_file"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
            $image_url = $target_file; // save path in DB
        }
    }

    // Insert product
    $stmt = $conn->prepare("INSERT INTO products (name, price, unit, image_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $name, $price, $unit, $image_url);
    $stmt->execute();
    $stmt->close();

    header("Location: admin.php");
    exit();
}
?>
