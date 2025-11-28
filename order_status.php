<?php
// order_status.php

// Database connection
$servername = "sql103.infinityfree.com";
$username = "if0_39957543";    
$password = "K5J6omBgpx5wCQ9"; 
$dbname = "if0_39957543_mavuno_farm";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form submitted
$orders = [];
$phone_input = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone_input = trim($_POST['phone']);
    if (!empty($phone_input)) {
        $stmt = $conn->prepare("SELECT id, product_name, quantity, status, delivery_date, order_date 
                                FROM orders WHERE phone = ? ORDER BY order_date DESC");
        $stmt->bind_param("s", $phone_input);
        $stmt->execute();
        $result = $stmt->get_result();
        $orders = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Your Order - Mavuno Farm</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; margin:0; padding:20px; }
        h1 { color:#333; }
        form { margin-bottom:20px; }
        input[type=text] { padding:10px; width:250px; }
        button { padding:10px 15px; background:#28a745; color:#fff; border:none; cursor:pointer; }
        button:hover { background:#218838; }
        table { width:100%; border-collapse: collapse; margin-top:20px; background:#fff; }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; }
        th { background:#f4f4f4; }
        .status-pending { color:orange; font-weight:bold; }
        .status-delivered { color:green; font-weight:bold; }
        .status-on { color:blue; font-weight:bold; }
    </style>
</head>
<body>
    <h1>Track Your Order</h1>
    <form method="POST">
        <label for="phone">Enter your phone number:</label>
        <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($phone_input); ?>" required>
        <button type="submit">Check Status</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if (count($orders) > 0): ?>
            <h2>Your Orders</h2>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                </tr>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id']; ?></td>
                        <td><?= htmlspecialchars($order['product_name']); ?></td>
                        <td><?= $order['quantity']; ?></td>
                        <td class="status-<?= strtolower(str_replace(' ', '-', $order['status'])); ?>">
                            <?= $order['status']; ?>
                        </td>
                        <td><?= $order['order_date']; ?></td>
                        <td><?= $order['delivery_date'] ? $order['delivery_date'] : "Not Scheduled"; ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No orders found for this phone number.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
