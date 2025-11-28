<?php

include 'db.php';

// Check if user is logged in

if (!isLoggedIn()) {

    header("Location: user_login.php");

    exit();

}

$user_id = getCurrentUserId();

$error = '';

$success = '';

// Get products

$products_result = $conn->query("SELECT * FROM products");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $product_id = $_POST['product_id'];

    $quantity = $_POST['quantity'];

    $delivery_address = trim($_POST['delivery_address']);

    $delivery_date = $_POST['delivery_date'];

    $special_instructions = trim($_POST['special_instructions']);

    

    // Validation

    if (empty($product_id) || empty($quantity) || empty($delivery_address) || empty($delivery_date)) {

        $error = 'Please fill in all required fields.';

    } else {

        // Get product details

        $product_stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");

        $product_stmt->bind_param("i", $product_id);

        $product_stmt->execute();

        $product_result = $product_stmt->get_result();

        $product = $product_result->fetch_assoc();

        

        if ($product) {

            $total_price = $product['price'] * $quantity;

            $tracking_code = generateTrackingCode();

            

            // Get user details for backward compatibility

            $user_stmt = $conn->prepare("SELECT fullname, phone FROM users WHERE id = ?");

            $user_stmt->bind_param("i", $user_id);

            $user_stmt->execute();

            $user_result = $user_stmt->get_result();

            $user = $user_result->fetch_assoc();

            

            // Insert order with both new and old structure for compatibility

            $stmt = $conn->prepare("INSERT INTO orders (user_id, tracking_code, customer_name, product_name, price, quantity, total_amount, delivery_date, phone, location, special_instructions, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");

            

            $customer_name = $user['fullname'];

            $product_name = $product['name'];

            $phone = $user['phone'];

            

            $stmt->bind_param("isssdiidsss", $user_id, $tracking_code, $customer_name, $product_name, $product['price'], $quantity, $total_price, $delivery_date, $phone, $delivery_address, $special_instructions);

            

            if ($stmt->execute()) {

                $order_id = $stmt->insert_id;

                $success = "Order placed successfully! Your tracking code is: <strong>$tracking_code</strong>";

                

                // Redirect to success page after 3 seconds

                header("Refresh: 3; URL=success.php?tracking_code=" . $tracking_code);

            } else {

                $error = 'Failed to place order. Please try again.';

            }

        } else {

            $error = 'Invalid product selected.';

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Place Order - Mavuno Organic Farm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <?php include 'header.php'; ?>

    

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-8">

                <div class="card">

                    <div class="card-header">

                        <h4 class="mb-0">Place Your Order</h4>

                    </div>

                    <div class="card-body">

                        <?php if ($error): ?>

                            <div class="alert alert-danger"><?php echo $error; ?></div>

                        <?php endif; ?>

                        

                        <?php if ($success): ?>

                            <div class="alert alert-success"><?php echo $success; ?></div>

                        <?php else: ?>

                            <form method="POST" action="">

                                <div class="mb-3">

                                    <label for="product_id" class="form-label">Select Product</label>

                                    <select class="form-select" id="product_id" name="product_id" required>

                                        <option value="">Choose a product...</option>

                                        <?php while ($product = $products_result->fetch_assoc()): ?>

                                            <option value="<?php echo $product['id']; ?>" 

                                                    data-price="<?php echo $product['price']; ?>">

                                                <?php echo htmlspecialchars($product['name']); ?> - KSh <?php echo number_format($product['price'], 2); ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>

                                

                                <div class="mb-3">

                                    <label for="quantity" class="form-label">Quantity</label>

                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>

                                </div>

                                

                                <div class="mb-3">

                                    <label for="total_price" class="form-label">Total Price</label>

                                    <input type="text" class="form-control" id="total_price" readonly value="KSh 0.00">

                                </div>

                                

                                <div class="mb-3">

                                    <label for="delivery_address" class="form-label">Delivery Address</label>

                                    <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" required></textarea>

                                </div>

                                

                                <div class="mb-3">

                                    <label for="delivery_date" class="form-label">Preferred Delivery Date</label>

                                    <input type="date" class="form-control" id="delivery_date" name="delivery_date" min="<?php echo date('Y-m-d'); ?>" required>

                                </div>

                                

                                <div class="mb-3">

                                    <label for="special_instructions" class="form-label">Special Instructions (Optional)</label>

                                    <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2"></textarea>

                                </div>

                                

                                <button type="submit" class="btn btn-success w-100">Place Order</button>

                            </form>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        // Calculate total price

        document.getElementById('product_id').addEventListener('change', updateTotalPrice);

        document.getElementById('quantity').addEventListener('input', updateTotalPrice);

        

        function updateTotalPrice() {

            const productSelect = document.getElementById('product_id');

            const quantity = document.getElementById('quantity').value;

            const totalPriceField = document.getElementById('total_price');

            

            if (productSelect.value && quantity > 0) {

                const price = productSelect.options[productSelect.selectedIndex].getAttribute('data-price');

                const total = price * quantity;

                totalPriceField.value = 'KSh ' + total.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

            } else {

                totalPriceField.value = 'KSh 0.00';

            }

        }

        

        // Initialize total price

        updateTotalPrice();

    </script>

</body>

</html>